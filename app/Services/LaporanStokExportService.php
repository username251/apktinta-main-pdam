<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\Pengaturan;
use App\Models\PenggunaanTinta;
use App\Models\StockOpnameDetail;
use App\Models\StockOpnameSesi;
use App\Models\StokAwalBulan;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Worksheet\SheetView;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanStokExportService
{
    /** Sheet template asli (31 hari, kasus terlebar) — di-load ulang dari disk tiap bulan */
    protected const TEMPLATE_SHEET_NAME = 'Template';
    protected const TEMPLATE_DAYS = 31;

    protected string $templatePath;
    protected Spreadsheet $spreadsheet;
    protected ?Pengaturan $pengaturan;

    public function __construct()
    {
        $this->pengaturan = Pengaturan::first();
        $this->templatePath = resource_path('templates/laporan_stok_tinta_template.xlsx');
    }

    public function generate(Carbon $tanggalMulai, Carbon $tanggalSelesai, ?int $divisiId = null): Spreadsheet
    {
        $this->spreadsheet = new Spreadsheet();
        $this->spreadsheet->removeSheetByIndex(0);

        $bulan = $tanggalMulai->copy()->startOfMonth();
        while ($bulan->lte($tanggalSelesai)) {
            $this->buatSheetBulan($bulan->copy(), $divisiId);
            $bulan->addMonth();
        }

        $this->spreadsheet->setActiveSheetIndex(0);

        return $this->spreadsheet;
    }

    // ===== helper koordinat =====

    protected function colLetter(int $col): string
    {
        return Coordinate::stringFromColumnIndex($col);
    }

    protected function coord(int $col, int $row): string
    {
        return $this->colLetter($col) . $row;
    }

    protected function range(int $col1, int $row1, int $col2, int $row2): string
    {
        return $this->coord($col1, $row1) . ':' . $this->coord($col2, $row2);
    }

    protected function buatSheetBulan(Carbon $bulan, ?int $divisiId): void
    {
        $namaBulan = mb_strtoupper($bulan->translatedFormat('F'));
        $tahun = $bulan->year;
        $daysInMonth = $bulan->daysInMonth;
        $awalBulan = $bulan->copy()->startOfMonth();
        $akhirBulan = $bulan->copy()->endOfMonth();

        // ===== load ulang template dari disk (bukan clone) — parent sheet-nya valid, addExternalSheet aman =====
        $templateWorkbook = IOFactory::load($this->templatePath);
        $sheet = $templateWorkbook->getSheetByName(self::TEMPLATE_SHEET_NAME);
        $this->spreadsheet->addExternalSheet($sheet);
        $sheet->setTitle('Stock ' . mb_substr(ucfirst(mb_strtolower($namaBulan)), 0, 15) . ' ' . $tahun);

        // ===== fix: template punya merge cells manual (Tanggal, Type Printer, Divisi/Sub Divisi, dst)
        // di area data — kalau dibiarin, baris ke-2/3/dst cuma bakal nampilin nilai dari
        // baris pertama (master cell). Semua merge yang nyentuh row data harus dilepas
        // dulu sebelum kita mulai nulis, biar tiap baris independen. =====
        $this->bersihkanMergeAreaData($sheet);

        $colDayStart = 8; // H
        $colDayEndTemplate = $colDayStart + self::TEMPLATE_DAYS - 1; // AL (template = 31 hari)
        $colDayEnd = $colDayStart + $daysInMonth - 1;
        $colKananStartTemplate = $colDayEndTemplate + 2; // AN
        $colKananStart = $colDayEnd + 2;

        // kalau bulan ini harinya < 31, hapus kolom hari sisa (otomatis nggeser blok kanan ke kiri, style ikut)
        $selisihHari = self::TEMPLATE_DAYS - $daysInMonth;
        if ($selisihHari > 0) {
            $sheet->removeColumn($this->colLetter($colDayEnd + 1), $selisihHari);
        }

        // ===== isi judul (placeholder di template diganti nilai asli) =====
        $judulKiri = str_replace(['{BULAN}', '{TAHUN}'], [$namaBulan, $tahun], (string) $sheet->getCell($this->coord(2, 1))->getValue());
        $sheet->setCellValue($this->coord(2, 1), $judulKiri);

        $judulKanan = str_replace(['{BULAN}', '{TAHUN}'], [$namaBulan, $tahun], (string) $sheet->getCell($this->coord($colKananStart, 1))->getValue());
        $sheet->setCellValue($this->coord($colKananStart, 1), $judulKanan);

        // subtitle tanggal Stock Opname (row 5, kolom G) — dinamis sesuai sesi opname terakhir bulan itu
        $tanggalOpname = $this->cariTanggalOpnameSesi($awalBulan, $akhirBulan);
        if ($tanggalOpname) {
            $sheet->setCellValue($this->coord(7, 5), $tanggalOpname->format('d-M-y'));
        }

        $rowKiriTerakhir = $this->isiBlokKiri($sheet, $awalBulan, $akhirBulan, $colDayStart, $daysInMonth);
        $rowKananTerakhir = $this->isiBlokKanan($sheet, $awalBulan, $akhirBulan, $colKananStart, $divisiId);

        $baris5 = 5;
        $barisTerakhir = max($rowKiriTerakhir, $rowKananTerakhir, $baris5 + 1);
        $this->duplikasiStyleBaris($sheet, 6, $barisTerakhir, 1, $colKananStart + 6);

        $this->tulisFooter($sheet, 2, $colDayEnd, $barisTerakhir + 2, $akhirBulan);
        $this->tulisFooter($sheet, $colKananStart, $colKananStart + 6, $barisTerakhir + 2, $akhirBulan);

        // ===== fix: print area di-set eksplisit ke area yang beneran ada isinya (bukan auto-detect Excel) =====
        // biar kolom hari yang udah dihapus gak keitung sebagai "halaman kosong" tambahan
        $barisFooterTerakhir = $barisTerakhir + 2 + 6;
        $sheet->getPageSetup()->setPrintArea($this->range(1, 1, $colKananStart + 6, $barisFooterTerakhir));

        // ===== fix: reset mode tampilan ke Normal (template kesimpen dalam mode Page Break Preview) =====
        $sheet->getSheetView()->setView(SheetView::SHEETVIEW_NORMAL);
    }

    /**
     * Template punya merge cells manual di beberapa kolom (Tanggal, Type Printer,
     * Divisi/Sub Divisi) mulai row data ($rowMulai) ke bawah — biasanya sisa desain
     * manual pas nyusun template, buat "grouping" visual kalau nilainya sama beberapa
     * baris berturut-turut. Karena kita nulis data per baris pakai setCellValue(),
     * baris yang jadi "slave" dari merge itu gak bakal nampilin value barunya — yang
     * kelihatan cuma value dari master cell (baris pertama merge). Makanya semua merge
     * yang nyentuh area data harus dilepas dulu sebelum isiBlokKiri/isiBlokKanan jalan.
     */
    protected function bersihkanMergeAreaData(Worksheet $sheet, int $rowMulai = 6): void
    {
        foreach (array_keys($sheet->getMergeCells()) as $range) {
            [$start, $end] = Coordinate::rangeBoundaries($range);
            if ($start[1] >= $rowMulai || $end[1] >= $rowMulai) {
                $sheet->unmergeCells($range);
            }
        }
    }

    /**
     * Template cuma punya 1 baris berformat (row 6). Duplicate style row itu
     * ke semua baris data tambahan, biar border/font/alignment-nya identik
     * tanpa perlu di-generate ulang dari kode.
     */
    protected function duplikasiStyleBaris(Worksheet $sheet, int $rowTemplate, int $rowTerakhir, int $colAwal, int $colAkhir): void
    {
        if ($rowTerakhir <= $rowTemplate) {
            return;
        }

        $tinggiBaris = $sheet->getRowDimension($rowTemplate)->getRowHeight();

        // duplicateStyle() kalau sumbernya range multi-kolom cuma bakal ambil style
        // kolom pertama terus di-rata-in ke semua kolom tujuan (border internal antar
        // kolom jadi ilang/salah). Makanya di-loop per kolom biar border kiri/kanan/atas/
        // bawah masing-masing kolom kebawa persis sesuai template.
        for ($col = $colAwal; $col <= $colAkhir; $col++) {
            $styleTemplate = $sheet->getStyle($this->coord($col, $rowTemplate));
            $sheet->duplicateStyle($styleTemplate, $this->range($col, $rowTemplate + 1, $col, $rowTerakhir));
        }

        if ($tinggiBaris > 0) {
            for ($row = $rowTemplate + 1; $row <= $rowTerakhir; $row++) {
                $sheet->getRowDimension($row)->setRowHeight($tinggiBaris);
            }
        }
    }

    protected function isiBlokKiri(Worksheet $sheet, Carbon $awalBulan, Carbon $akhirBulan, int $colDayStart, int $daysInMonth): int
    {
        $barangList = Barang::orderBy('nama_barang')->get();
        $row = 6;

        foreach ($barangList as $i => $barang) {
            $stokAwal = $this->hitungStokAwal($barang->id, $awalBulan);

            $masuk = BarangMasuk::where('barang_id', $barang->id)
                ->whereBetween('tanggal', [$awalBulan, $akhirBulan])
                ->sum('jumlah');

            $keluar = PenggunaanTinta::where('barang_id', $barang->id)
                ->whereBetween('tanggal', [$awalBulan, $akhirBulan])
                ->sum('jumlah');

            $sisa = $stokAwal + $masuk - $keluar;
            $stockOpname = $this->cariStockOpname($barang->id, $awalBulan, $akhirBulan) ?? $sisa;

            $sheet->setCellValue($this->coord(1, $row), $i + 1);
            $sheet->setCellValue($this->coord(2, $row), $barang->nama_barang);
            $sheet->setCellValue($this->coord(3, $row), $stokAwal);
            if ($masuk > 0) {
                $sheet->setCellValue($this->coord(4, $row), $masuk);
            }
            $sheet->setCellValue($this->coord(5, $row), $keluar);
            $sheet->setCellValue($this->coord(6, $row), $sisa);
            $sheet->setCellValue($this->coord(7, $row), $stockOpname);

            $pemakaianHarian = PenggunaanTinta::where('barang_id', $barang->id)
                ->whereBetween('tanggal', [$awalBulan, $akhirBulan])
                ->selectRaw('DAY(tanggal) as hari, SUM(jumlah) as total')
                ->groupBy('hari')
                ->pluck('total', 'hari');

            foreach ($pemakaianHarian as $hari => $total) {
                if ($hari <= $daysInMonth) {
                    $sheet->setCellValue($this->coord($colDayStart + $hari - 1, $row), $total);
                }
            }

            $row++;
        }

        return $row - 1;
    }

    protected function isiBlokKanan(Worksheet $sheet, Carbon $awalBulan, Carbon $akhirBulan, int $colStart, ?int $divisiId): int
    {
        $transaksi = PenggunaanTinta::with(['printer', 'barang', 'divisi', 'subDivisi'])
            ->whereBetween('tanggal', [$awalBulan, $akhirBulan])
            ->when($divisiId, fn ($q) => $q->where('divisi_id', $divisiId))
            ->orderBy('tanggal')
            ->get();

        $row = 6;
        foreach ($transaksi as $i => $t) {
            $sheet->setCellValue($this->coord($colStart, $row), $i + 1);
            $sheet->setCellValue($this->coord($colStart + 1, $row), $t->tanggal->format('d/m/Y'));
            $sheet->setCellValue($this->coord($colStart + 2, $row), $t->printer->nama_printer ?? '-');
            $sheet->setCellValue($this->coord($colStart + 3, $row), $t->barang->nama_barang ?? '-');
            $sheet->setCellValue($this->coord($colStart + 4, $row), $t->jumlah);
            // sub divisi diutamakan (opsional), fallback ke divisi induk kalau kosong
            $sheet->setCellValue($this->coord($colStart + 5, $row), $t->subDivisi->nama_sub_divisi ?? $t->divisi->nama_divisi ?? '-');
            $sheet->setCellValue($this->coord($colStart + 6, $row), $t->pemakai ?? '-');
            $row++;
        }

        return $row - 1;
    }

    protected function hitungStokAwal(int $barangId, Carbon $awalBulan): int
    {
        $override = StokAwalBulan::where('barang_id', $barangId)
            ->where('bulan', $awalBulan->month)
            ->where('tahun', $awalBulan->year)
            ->value('stok_awal');

        if ($override !== null) {
            return (int) $override;
        }

        $masukSebelum = BarangMasuk::where('barang_id', $barangId)
            ->where('tanggal', '<', $awalBulan)
            ->sum('jumlah');

        $keluarSebelum = PenggunaanTinta::where('barang_id', $barangId)
            ->where('tanggal', '<', $awalBulan)
            ->sum('jumlah');

        return $masukSebelum - $keluarSebelum;
    }

    protected function cariStockOpname(int $barangId, Carbon $awalBulan, Carbon $akhirBulan): ?int
    {
        // Cari sesi opname Selesai yang tanggalnya jatuh di DALAM bulan ini,
        // atau maksimal 10 hari setelah bulan ini berakhir (masa tenggang closing).
        $sesi = StockOpnameSesi::where('status', 'Selesai')
            ->whereBetween('tanggal', [$awalBulan, $akhirBulan->copy()->addDays(10)])
            ->orderByDesc('tanggal')
            ->first();

        if (! $sesi) {
            return null;
        }

        return StockOpnameDetail::where('sesi_id', $sesi->id)
            ->where('barang_id', $barangId)
            ->value('stok_fisik');
    }

    protected function cariTanggalOpnameSesi(Carbon $awalBulan, Carbon $akhirBulan): ?Carbon
    {
        $tanggal = StockOpnameSesi::where('status', 'Selesai')
            ->whereBetween('tanggal', [$awalBulan, $akhirBulan->copy()->addDays(10)])
            ->orderByDesc('tanggal')
            ->value('tanggal');

        return $tanggal ? Carbon::parse($tanggal) : null;
    }

    protected function tulisFooter(Worksheet $sheet, int $colStart, int $colAkhir, int $row, Carbon $akhirBulan): void
    {
        $p = $this->pengaturan;

        if ($colAkhir - $colStart <= 10) {
            // blok kanan (tabel transaksi, sempit) — 3 kolom tunggal: awal, tengah, akhir
            $colMengetahuiAwal = $colStart;
            $colMengetahuiAkhir = $colStart;
            $colDiperiksaAwal = $colStart + intdiv($colAkhir - $colStart, 2);
            $colDiperiksaAkhir = $colDiperiksaAwal;
            $colDibuatAwal = $colAkhir;
            $colDibuatAkhir = $colAkhir;
        } else {
            // blok kiri (tabel item, lebar, ada kolom harian)
            // Mengetahui: cuma 1 kolom (B), ga usah lebar.
            $colMengetahuiAwal = $colStart;
            $colMengetahuiAkhir = $colStart;

            // Diperiksa Oleh: mulai dari kolom hari pertama (H = colStart+6), lebar 12 kolom (H-S).
            $colDiperiksaAwal = min($colStart + 6, $colAkhir);
            $colDiperiksaAkhir = min($colDiperiksaAwal + 11, $colAkhir);

            // Dibuat Oleh + tanggal: 11 kolom terakhir (AA-AK), nempel di ujung kanan tabel.
            $colDibuatAkhir = $colAkhir;
            $colDibuatAwal = max($colDibuatAkhir - 10, $colDiperiksaAkhir + 1);
        }

        // merge tiap blok (label, jabatan, nama) biar teks ga overflow ke kolom kosong
        // sebelah — tanpa merge, alignment kanan/tengah jadi ga konsisten tergantung
        // kolom sekitarnya kosong apa nggak.
        foreach ([$row, $row + 1, $row + 2, $row + 6] as $r) {
            $sheet->mergeCells($this->range($colMengetahuiAwal, $r, $colMengetahuiAkhir, $r));
            $sheet->mergeCells($this->range($colDiperiksaAwal, $r, $colDiperiksaAkhir, $r));
            $sheet->mergeCells($this->range($colDibuatAwal, $r, $colDibuatAkhir, $r));
        }

        // tanggal di blok "Dibuat Oleh", yang sekarang ngerentang sampai kolom paling
        // kanan tabel ($colAkhir) — jadi otomatis jatuh di paling kanan.
        $sheet->setCellValue($this->coord($colDibuatAwal, $row), 'Balikpapan, ' . $akhirBulan->copy()->addDays(4)->translatedFormat('d F Y'));

        $sheet->setCellValue($this->coord($colMengetahuiAwal, $row + 1), 'Mengetahui :');
        $sheet->setCellValue($this->coord($colDiperiksaAwal, $row + 1), 'Diperiksa Oleh :');
        $sheet->setCellValue($this->coord($colDibuatAwal, $row + 1), 'Dibuat Oleh :');

        $sheet->setCellValue($this->coord($colMengetahuiAwal, $row + 2), $p->jabatan_pengetahui ?? '');
        $sheet->setCellValue($this->coord($colDiperiksaAwal, $row + 2), $p->jabatan_pemeriksa ?? '');
        $sheet->setCellValue($this->coord($colDibuatAwal, $row + 2), $p->jabatan_pembuat ?? '');

        $sheet->setCellValue($this->coord($colMengetahuiAwal, $row + 6), $p->nama_pengetahui ?? '');
        $sheet->setCellValue($this->coord($colDiperiksaAwal, $row + 6), $p->nama_pemeriksa ?? '');
        $sheet->setCellValue($this->coord($colDibuatAwal, $row + 6), $p->nama_pembuat ?? '');

        // Ketiga blok (Mengetahui, Diperiksa Oleh, Dibuat Oleh/tanggal) semuanya center.
        foreach ([[$colMengetahuiAwal, $colMengetahuiAkhir], [$colDiperiksaAwal, $colDiperiksaAkhir], [$colDibuatAwal, $colDibuatAkhir]] as [$awal, $akhir]) {
            $sheet->getStyle($this->range($awal, $row, $akhir, $row + 2))
                ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        // nama: center + bold + underline di ketiga blok
        foreach ([$colMengetahuiAwal, $colDiperiksaAwal, $colDibuatAwal] as $col) {
            $styleNama = $sheet->getStyle($this->coord($col, $row + 6));
            $styleNama->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $styleNama->getFont()->setBold(true)->setUnderline(Font::UNDERLINE_SINGLE);
        }
    }
}