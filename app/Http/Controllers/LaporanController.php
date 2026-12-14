<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\Divisi;
use App\Models\KategoriBarang;
use App\Models\Pengaturan;
use App\Models\PenggunaanTinta;
use App\Services\LaporanStokExportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // =====================================================
        // 1. RENTANG TANGGAL (default: bulan berjalan)
        // =====================================================
        $tanggalMulai = $request->filled('tanggal_mulai')
            ? Carbon::parse($request->tanggal_mulai)->startOfDay()
            : Carbon::now()->startOfMonth();

        $tanggalSelesai = $request->filled('tanggal_selesai')
            ? Carbon::parse($request->tanggal_selesai)->endOfDay()
            : Carbon::now()->endOfMonth();

        // Jaga-jaga biar filter gak "mundur" (tanggal akhir < tanggal mulai)
        if ($tanggalMulai->gt($tanggalSelesai)) {
            $tmp = $tanggalMulai->copy();
            $tanggalMulai = $tanggalSelesai->copy()->startOfDay();
            $tanggalSelesai = $tmp->endOfDay();
        }

        // =====================================================
        // 2. FILTER DIVISI
        // =====================================================
        $divisiId = ($request->filled('divisi_id') && $request->divisi_id !== 'all')
            ? $request->divisi_id
            : null;

        // =====================================================
        // 3. SUMMARY CARDS
        // =====================================================
        $totalPenggunaan = PenggunaanTinta::whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])
            ->when($divisiId, fn ($q) => $q->where('divisi_id', $divisiId))
            ->sum('jumlah');

        $totalBarangMasuk = BarangMasuk::whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])
            ->sum('jumlah');

        $divisiPalingBanyak = PenggunaanTinta::whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])
            ->select('divisi_id', DB::raw('SUM(jumlah) as total'))
            ->groupBy('divisi_id')
            ->orderByDesc('total')
            ->with('divisi')
            ->first();

        // =====================================================
        // 4. REKAP PENGGUNAAN PER DIVISI
        // =====================================================
        $rekapPenggunaan = Divisi::query()
            ->withSum(['penggunaanTinta as total_pemakaian' => function ($q) use ($tanggalMulai, $tanggalSelesai) {
                $q->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai]);
            }], 'jumlah')
            ->when($divisiId, fn ($q) => $q->where('id', $divisiId))
            ->orderBy('nama_divisi')
            ->get();

        // =====================================================
        // 5. REKAP STATUS STOK (per kategori, threshold dari Pengaturan)
        // =====================================================
        $pengaturan = Pengaturan::first();
        $batasMinim = $pengaturan->batas_stok_minim ?? 5;
        $batasHabis = $pengaturan->batas_stok_habis ?? 0;

        $rekapStok = KategoriBarang::query()
            ->withCount([
                'barang as jumlah_item',
                'barang as stok_aman' => fn ($q) => $q->where('stok', '>', $batasMinim),
                'barang as stok_minim' => fn ($q) => $q->where('stok', '<=', $batasMinim)->where('stok', '>', $batasHabis),
                'barang as stok_habis' => fn ($q) => $q->where('stok', '<=', $batasHabis),
            ])
            ->get();

        // =====================================================
        // 6. DROPDOWN FILTER DIVISI
        // =====================================================
        $divisiList = Divisi::orderBy('nama_divisi')->get();

        return view('laporan', compact(
            'tanggalMulai',
            'tanggalSelesai',
            'divisiId',
            'divisiList',
            'totalPenggunaan',
            'totalBarangMasuk',
            'divisiPalingBanyak',
            'rekapPenggunaan',
            'rekapStok'
        ));
    }

    public function export(Request $request)
    {
        $tanggalMulai = $request->filled('tanggal_mulai')
            ? Carbon::parse($request->tanggal_mulai)->startOfDay()
            : Carbon::now()->startOfMonth();

        $tanggalSelesai = $request->filled('tanggal_selesai')
            ? Carbon::parse($request->tanggal_selesai)->endOfDay()
            : Carbon::now()->endOfMonth();

        if ($tanggalMulai->gt($tanggalSelesai)) {
            $tmp = $tanggalMulai->copy();
            $tanggalMulai = $tanggalSelesai->copy()->startOfDay();
            $tanggalSelesai = $tmp->endOfDay();
        }

        $divisiId = ($request->filled('divisi_id') && $request->divisi_id !== 'all')
            ? (int) $request->divisi_id
            : null;

        $service = new LaporanStokExportService();
        $spreadsheet = $service->generate($tanggalMulai, $tanggalSelesai, $divisiId);

        $namaFile = 'Laporan_Stok_Tinta_' . $tanggalMulai->format('M_Y') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $namaFile, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}