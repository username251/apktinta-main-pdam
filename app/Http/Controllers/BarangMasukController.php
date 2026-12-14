<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

class BarangMasukController extends Controller
{
    public function index(Request $request)
    {
        $query = BarangMasuk::with('barang');

        // Pencarian berdasarkan nama barang
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->whereHas('barang', function ($q) use ($cari) {
                $q->where('nama_barang', 'like', "%{$cari}%")
                  ->orWhere('kode_barang', 'like', "%{$cari}%");
            });
        }

        // Filter tanggal
        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tanggal', '>=', $request->dari_tanggal);
        }

        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tanggal', '<=', $request->sampai_tanggal);
        }

        $barangMasuks = $query
            ->latest('tanggal')
            ->paginate(10)
            ->withQueryString();

        $barangs = Barang::orderBy('nama_barang')->get();

        // Statistik bulan ini
        $totalTransaksiBulanIni = BarangMasuk::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->count();

        $totalUnitMasukBulanIni = BarangMasuk::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->sum('jumlah');

        // Jumlah jenis barang yang masuk bulan ini
        $barangAktif = BarangMasuk::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->distinct('barang_id')
            ->count('barang_id');

        return view('barangmasuk', compact(
            'barangMasuks',
            'barangs',
            'totalTransaksiBulanIni',
            'totalUnitMasukBulanIni',
            'barangAktif'
        ));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal'            => 'required|date',
            'barang_id'          => 'required|array|min:1',
            'barang_id.*'        => 'required|exists:barang,id',
            'jumlah'             => 'required|array|min:1',
            'jumlah.*'           => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['barang_id'] as $i => $barangId) {
                $jumlah = $validated['jumlah'][$i];
                $barang = Barang::findOrFail($barangId);

                BarangMasuk::create([
                    'tanggal'   => $validated['tanggal'],
                    'barang_id' => $barangId,
                    'jumlah'    => $jumlah,
                ]);

                $barang->increment('stok', $jumlah);

                Notifikasi::kirim(
                    'barang_masuk',
                    'Barang Masuk Baru',
                    "{$jumlah} {$barang->satuan} \"{$barang->nama_barang}\" telah ditambahkan ke inventaris."
                );
            }
        });

        return back()->with('success', 'Barang masuk berhasil dicatat.');
    }


    public function update(Request $request, BarangMasuk $barangMasuk)
    {
        $validated = $request->validate([
            'tanggal'   => 'required|date',
            'barang_id' => 'required|exists:barang,id',
            'jumlah'    => 'required|integer|min:1',
        ]);

        /*
         * Kurangi stok dari data lama terlebih dahulu
         */
        Barang::where('id', $barangMasuk->barang_id)
            ->decrement('stok', $barangMasuk->jumlah);

        /*
         * Update data barang masuk
         */
        $barangMasuk->update([
            'tanggal'   => $validated['tanggal'],
            'barang_id' => $validated['barang_id'],
            'jumlah'    => $validated['jumlah'],
        ]);

        /*
         * Tambahkan stok berdasarkan data baru
         */
        Barang::where('id', $validated['barang_id'])
            ->increment('stok', $validated['jumlah']);

        return back()->with('success', 'Data barang masuk berhasil diperbarui.');
    }


    public function destroy(BarangMasuk $barangMasuk)
    {
        // Kurangi stok ketika data barang masuk dihapus
        Barang::where('id', $barangMasuk->barang_id)
            ->decrement('stok', $barangMasuk->jumlah);

        $barangMasuk->delete();

        return back()->with('success', 'Data barang masuk berhasil dihapus.');
    }
}