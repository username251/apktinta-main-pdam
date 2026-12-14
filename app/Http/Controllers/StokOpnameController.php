<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Notifikasi;
use App\Models\StockOpnameDetail;
use App\Models\StockOpnameSesi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StokOpnameController extends Controller
{
    public function index()
    {
        $sesiAktif = StockOpnameSesi::with(['detail.barang', 'detail.petugas'])
            ->where('status', 'Berlangsung')
            ->latest('tanggal')
            ->first();

        $totalItem   = $sesiAktif?->detail->count() ?? 0;
        $sudahDicek  = $sesiAktif?->detail->where('status', '!=', 'Belum Dicek')->count() ?? 0;
        $totalSesuai = $sesiAktif?->detail->where('status', 'Sesuai')->count() ?? 0;
        $totalSelisih = $sesiAktif?->detail->where('status', 'Selisih')->count() ?? 0;

        // Eager load detail.barang & detail.petugas juga di sini supaya modal
        // "Detail" pada Riwayat Sesi Opname bisa menampilkan nama barang & petugas
        // tanpa query N+1.
        $riwayatSesi = StockOpnameSesi::with(['detail.barang', 'detail.petugas'])
            ->where('status', 'Selesai')
            ->latest('id')
            ->paginate(10);

        return view('stokopname', compact(
            'sesiAktif',
            'totalItem',
            'sudahDicek',
            'totalSesuai',
            'totalSelisih',
            'riwayatSesi'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $sesiBerlangsung = StockOpnameSesi::where('status', 'Berlangsung')->exists();

        if ($sesiBerlangsung) {
            return back()->with('error', 'Masih ada sesi opname yang berlangsung. Selesaikan sesi tersebut terlebih dahulu sebelum memulai sesi baru.');
        }

        $barangs = Barang::all();

        if ($barangs->isEmpty()) {
            return back()->with('error', 'Belum ada data barang untuk dijadikan sesi opname.');
        }

        DB::transaction(function () use ($barangs) {
            $sesi = StockOpnameSesi::create([
                'tanggal' => now()->toDateString(),
                'status'  => 'Berlangsung',
            ]);

            $detailBaru = $barangs->map(function (Barang $barang) use ($sesi) {
                return [
                    'sesi_id'     => $sesi->id,
                    'barang_id'   => $barang->id,
                    'stok_sistem' => $barang->stok,
                    'stok_fisik'  => null,
                    'petugas_id'  => null,
                    'status'      => 'Belum Dicek',
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ];
            })->all();

            StockOpnameDetail::insert($detailBaru);
        });

        return back()->with('success', 'Sesi opname baru berhasil dimulai.');
    }

    public function updateDetail(Request $request, StockOpnameDetail $stockOpnameDetail): RedirectResponse
    {
        if ($stockOpnameDetail->sesi->status !== 'Berlangsung') {
            return back()->with('error', 'Sesi opname ini sudah selesai, hasil pengecekan tidak bisa diubah.');
        }

        $validated = $request->validate([
            'stok_fisik' => 'required|integer|min:0',
        ]);

        $stockOpnameDetail->update([
            'stok_fisik' => $validated['stok_fisik'],
            'petugas_id' => Auth::id(),
            'status'     => $validated['stok_fisik'] == $stockOpnameDetail->stok_sistem ? 'Sesuai' : 'Selisih',
        ]);

        $stockOpnameDetail->refresh();

        return back()->with('success', 'Hasil pengecekan barang berhasil disimpan.');
    }

    public function updateDetailBulk(Request $request, StockOpnameSesi $stockOpnameSesi): RedirectResponse
    {
        if ($stockOpnameSesi->status !== 'Berlangsung') {
            return back()->with('error', 'Sesi opname ini sudah selesai, hasil pengecekan tidak bisa diubah.');
        }

        $validated = $request->validate([
            'stok_fisik'   => 'required|array',
            'stok_fisik.*' => 'nullable|integer|min:0',
        ]);

        $isian = array_filter($validated['stok_fisik'], fn ($v) => $v !== null && $v !== '');

        if (empty($isian)) {
            return back()->with('error', 'Tidak ada stok fisik yang diisi.');
        }

        DB::transaction(function () use ($isian, $stockOpnameSesi) {
            $details = $stockOpnameSesi->detail()->whereIn('id', array_keys($isian))->get();

            foreach ($details as $detail) {
                $stokFisik = (int) $isian[$detail->id];

                $detail->update([
                    'stok_fisik' => $stokFisik,
                    'petugas_id' => Auth::id(),
                    'status'     => $stokFisik == $detail->stok_sistem ? 'Sesuai' : 'Selisih',
                ]);
            }
        });

        return back()->with('success', 'Hasil pengecekan barang berhasil disimpan.');
    }

    public function selesai(Request $request, StockOpnameSesi $stockOpnameSesi): RedirectResponse
    {
        if ($stockOpnameSesi->status !== 'Berlangsung') {
            return back()->with('error', 'Sesi opname ini sudah selesai sebelumnya.');
        }

        $belumDicek = $stockOpnameSesi->detail()->where('status', 'Belum Dicek')->count();

        if ($belumDicek > 0) {
            return back()->with('error', "Masih ada {$belumDicek} item yang belum dicek. Selesaikan pengecekan semua item terlebih dahulu.");
        }

        $stockOpnameSesi->update(['status' => 'Selesai']);

        $jumlahSelisih = $stockOpnameSesi->detail()->where('status', 'Selisih')->count();

        if ($jumlahSelisih > 0) {
            $tanggalLabel = $stockOpnameSesi->tanggal->translatedFormat('F Y');

            Notifikasi::kirim(
                'stock_opname',
                'Ada Selisih Stock Opname',
                "Ditemukan selisih pada {$jumlahSelisih} item di opname periode {$tanggalLabel}."
            );
        }

        return back()->with('success', 'Sesi opname berhasil diselesaikan.');
    }
}