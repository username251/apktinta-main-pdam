<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\PenggunaanTinta;
use App\Models\Pengaturan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $pengaturan  = Pengaturan::first();
        $batasMinim  = $pengaturan->batas_stok_minim ?? 5;
        $batasHabis  = $pengaturan->batas_stok_habis ?? 0;

        $totalItem = Barang::count();
        $stokHabis = Barang::where('stok', '<=', $batasHabis)->count();
        $stokMinim = Barang::where('stok', '>', $batasHabis)->where('stok', '<=', $batasMinim)->count();
        $stokAman  = $totalItem - $stokHabis - $stokMinim;

        // Grafik pemakaian 7 hari terakhir (tampilan utama, tetap)
        [$labelMingguan, $dataMingguan] = $this->buildDataPemakaian(7);

        // Grafik pemakaian 1 bulan terakhir (dipakai di modal detail)
        [$labelBulanan, $dataBulanan] = $this->buildDataPemakaian(30);

        // Pemakaian per divisi
        $pemakaianDivisi = PenggunaanTinta::selectRaw('divisi_id, SUM(jumlah) as total')
            ->groupBy('divisi_id')
            ->with('divisi:id,nama_divisi')
            ->orderByDesc('total')
            ->get();
        $totalPemakaianDivisi = $pemakaianDivisi->sum('total');

        // Ranking SEMUA barang (bukan cuma yang pernah dipakai), urut dari paling banyak.
        // LEFT JOIN dari tabel barang supaya item yang belum pernah dipakai tetap muncul (total = 0).
       $semuaTinta = Barang::select('barang.*')
        ->selectSub(function ($query) {
        $query->from('penggunaan_tinta')
        ->selectRaw('COALESCE(SUM(jumlah), 0)')
        ->whereColumn('penggunaan_tinta.barang_id', 'barang.id');
        }, 'total')
        ->orderByDesc('total')
        ->get();
        $maxSemuaTinta = $semuaTinta->max('total') ?: 1;

        // Top 5 tinta paling banyak dipakai (untuk card ringkas di dashboard)
        // Hanya barang yang benar-benar pernah dipakai (total > 0) yang tampil di sini.
        $topTinta    = $semuaTinta->where('total', '>', 0)->take(5)->values();
        $maxTopTinta = $topTinta->max('total') ?: 1;

        // Barang perlu restock
        $perluRestock = Barang::where('stok', '<=', $batasMinim)
            ->orderBy('stok')
            ->limit(5)
            ->get()
            ->map(function ($b) use ($batasHabis) {
                $b->status_label = $b->stok <= $batasHabis ? 'Habis' : 'Minim';
                return $b;
            });

        // Aktivitas terakhir (gabungan penggunaan + barang masuk)
        $penggunaanTerbaru = PenggunaanTinta::with(['barang:id,nama_barang'])
            ->latest('tanggal')->limit(5)->get()
            ->map(fn ($p) => (object) [
                'tanggal' => $p->tanggal,
                'jenis'   => 'Penggunaan',
                'barang'  => $p->barang->nama_barang ?? '-',
                'jumlah'  => $p->jumlah,
                'pihak'   => $p->pemakai ?? '-',
            ]);

        $masukTerbaru = BarangMasuk::with('barang:id,nama_barang')
            ->latest('tanggal')->limit(5)->get()
            ->map(fn ($m) => (object) [
                'tanggal' => $m->tanggal,
                'jenis'   => 'Barang Masuk',
                'barang'  => $m->barang->nama_barang ?? '-',
                'jumlah'  => $m->jumlah,
                'pihak'   => 'Gudang',
            ]);

        $aktivitasTerbaru = $penggunaanTerbaru->concat($masukTerbaru)
            ->sortByDesc('tanggal')->take(5)->values();

        return view('dashboard', compact(
            'totalItem', 'stokAman', 'stokMinim', 'stokHabis',
            'labelMingguan', 'dataMingguan',
            'labelBulanan', 'dataBulanan',
            'pemakaianDivisi', 'totalPemakaianDivisi',
            'topTinta', 'maxTopTinta',
            'semuaTinta', 'maxSemuaTinta',
            'perluRestock', 'aktivitasTerbaru', 'batasMinim'
        ));
    }

    /**
     * Bangun label + data pemakaian harian untuk $jumlahHari terakhir (termasuk hari ini).
     */
    private function buildDataPemakaian(int $jumlahHari): array
    {
        $mulai = now()->subDays($jumlahHari - 1)->startOfDay();

        $mentah = PenggunaanTinta::where('tanggal', '>=', $mulai)
            ->selectRaw('tanggal, SUM(jumlah) as total')
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        $label = [];
        $data  = [];
        for ($i = $jumlahHari - 1; $i >= 0; $i--) {
            $tgl = now()->subDays($i)->format('Y-m-d');
            $label[] = Carbon::parse($tgl)->translatedFormat('d M');
            $data[]  = (int) ($mentah[$tgl] ?? 0);
        }

        return [$label, $data];
    }
}