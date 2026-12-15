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
    public function index(Request $request)
    {
        $sesiAktif = StockOpnameSesi::with(['detail.barang', 'detail.petugas'])
            ->where('status', 'Berlangsung')
            ->latest('tanggal')
            ->first();

            $allowedSorts = ['kode', 'nama', 'stok_sistem', 'stok_fisik', 'selisih', 'petugas', 'status'];
            $sortBy = in_array($request->query('sort'), $allowedSorts, true)
                ? $request->query('sort')
                : null;
            $sortDir = $request->query('dir') === 'desc' ? 'desc' : 'asc';
        
            if ($sesiAktif && $sortBy) {
                $resolver = match ($sortBy) {
                    'kode'        => fn ($d) => strtolower($d->barang->kode_barang ?? ''),
                    'nama'        => fn ($d) => strtolower($d->barang->nama_barang ?? ''),
                    'stok_sistem' => fn ($d) => (int) ($d->stok_sistem ?? 0),
                    'stok_fisik'  => fn ($d) => $d->stok_fisik === null ? ($sortDir === 'asc' ? PHP_INT_MAX : PHP_INT_MIN) : (int) $d->stok_fisik,
                    'selisih'     => fn ($d) => $d->selisih === null ? ($sortDir === 'asc' ? PHP_INT_MAX : PHP_INT_MIN) : (int) $d->selisih,
                    'petugas'     => fn ($d) => strtolower($d->petugas->nama ?? 'zzz'),
                    'status'      => fn ($d) => strtolower($d->status ?? ''),
                };
        
                $sorted = $sortDir === 'desc'
                    ? $sesiAktif->detail->sortByDesc($resolver)->values()
                    : $sesiAktif->detail->sortBy($resolver)->values();
        
                $sesiAktif->setRelation('detail', $sorted);
            }
        
        $totalItem   = $sesiAktif?->detail->count() ?? 0;
        $sudahDicek  = $sesiAktif?->detail->where('status', '!=', 'Belum Dicek')->count() ?? 0;
        $totalSesuai = $sesiAktif?->detail->where('status', 'Sesuai')->count() ?? 0;
        $totalSelisih = $sesiAktif?->detail->where('status', 'Selisih')->count() ?? 0;

        // Eager load detail.barang & detail.petugas juga di sini supaya modal
        // "Detail" pada Riwayat Sesi Opname bisa menampilkan nama barang & petugas
        // tanpa query N+1.
        $allowedRiwayatSorts = ['tanggal', 'jumlah_item', 'sesuai', 'selisih'];
        $riwayatSort = in_array($request->query('riwayat_sort'), $allowedRiwayatSorts, true)
            ? $request->query('riwayat_sort')
            : null;
        $riwayatDir = $request->query('riwayat_dir') === 'desc' ? 'desc' : 'asc';
        
        $riwayatQuery = StockOpnameSesi::with(['detail.barang', 'detail.petugas'])
            ->withCount([
                'detail as jumlah_item_count',
                'detail as sesuai_count' => fn ($q) => $q->where('status', 'Sesuai'),
                'detail as selisih_count' => fn ($q) => $q->where('status', 'Selisih'),
            ])
            ->where('status', 'Selesai');
        
        if ($riwayatSort) {
            $columnMap = [
                'tanggal'     => 'tanggal',
                'jumlah_item' => 'jumlah_item_count',
                'sesuai'      => 'sesuai_count',
                'selisih'     => 'selisih_count',
            ];
            $riwayatQuery->orderBy($columnMap[$riwayatSort], $riwayatDir)->orderByDesc('id');
        } else {
            $riwayatQuery->latest('id');
        }
        
        $riwayatSesi = $riwayatQuery->paginate(10)->withQueryString();
        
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

    public function batal(StockOpnameSesi $stockOpnameSesi): RedirectResponse
    {
        if ($stockOpnameSesi->status !== 'Berlangsung') {
            return back()->with('error', 'Hanya sesi opname yang sedang berlangsung yang dapat dibatalkan.');
        }

        DB::transaction(function () use ($stockOpnameSesi) {
            $stockOpnameSesi->detail()->delete();
            $stockOpnameSesi->delete();
        });

        return back()->with('success', 'Sesi opname berhasil dibatalkan.');
    }
}