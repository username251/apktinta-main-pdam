<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Divisi;
use App\Models\Notifikasi;
use App\Models\Pengaturan;
use App\Models\Printer;
use App\Models\PenggunaanTinta;
use App\Models\SubDivisi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PenggunaanTintaController extends Controller
{
    public function index(Request $request)
    {
        $query = PenggunaanTinta::with(['printer', 'barang', 'divisi', 'subDivisi']);

        if ($request->filled('divisi_id')) {
            $query->where('divisi_id', $request->divisi_id);
        }

        if ($request->filled('printer_id')) {
            $query->where('printer_id', $request->printer_id);
        }

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('divisi', fn ($q2) => $q2->where('nama_divisi', 'like', "%{$search}%"))
                  ->orWhereHas('subDivisi', fn ($q2) => $q2->where('nama_sub_divisi', 'like', "%{$search}%"))
                  ->orWhereHas('printer', fn ($q2) => $q2->where('nama_printer', 'like', "%{$search}%"))
                  ->orWhereHas('barang', fn ($q2) => $q2->where('nama_barang', 'like', "%{$search}%"))
                  ->orWhere('pemakai', 'like', "%{$search}%");
            });
        }

        $penggunaan = $query->orderByDesc('tanggal')
            ->paginate(10)
            ->appends($request->query());

        $barang    = Barang::orderBy('nama_barang')->get();
        $divisi    = Divisi::orderBy('nama_divisi')->get();
        $printer   = Printer::orderBy('nama_printer')->get();
        $subDivisi = SubDivisi::orderBy('nama_sub_divisi')->get();

        return view('penggunaantinta', compact('penggunaan', 'barang', 'divisi', 'printer', 'subDivisi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal'                    => 'required|date',
            'items'                      => 'required|array|min:1',
            'items.*.divisi_id'          => 'required|exists:divisi,id',
            'items.*.sub_divisi_id'      => 'nullable|exists:sub_divisi,id',
            'items.*.printer_id'         => 'required|exists:printer,id',
            'items.*.pemakai'            => 'nullable|string|max:100',
            'items.*.tintas'             => 'required|array|min:1',
            'items.*.tintas.*.barang_id' => 'required|exists:barang,id',
            'items.*.tintas.*.jumlah'    => 'required|numeric|min:0.01',
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['items'] as $item) {
                foreach ($item['tintas'] as $tinta) {
                    $barang = Barang::where('id', $tinta['barang_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($barang->stok < $tinta['jumlah']) {
                        throw ValidationException::withMessages([
                            'items' => "Stok {$barang->nama_barang} tidak cukup. Sisa stok: {$barang->stok}.",
                        ]);
                    }

                    $stokSebelum = $barang->stok;
                    $barang->decrement('stok', $tinta['jumlah']);

                    PenggunaanTinta::create([
                        'tanggal'       => $validated['tanggal'],
                        'divisi_id'     => $item['divisi_id'],
                        'sub_divisi_id' => $item['sub_divisi_id'] ?? null,
                        'printer_id'    => $item['printer_id'],
                        'pemakai'       => $item['pemakai'] ?? null,
                        'barang_id'     => $tinta['barang_id'],
                        'jumlah'        => $tinta['jumlah'],
                    ]);

                    $this->cekStokMinim($barang->fresh(), $stokSebelum);
                }
            }
        });

        return redirect()
            ->route('penggunaan-tinta.index')
            ->with('success', 'Penggunaan tinta berhasil dicatat, stok telah diperbarui.');
    }

    /**
     * Kirim notifikasi kalau stok baru saja "melewati" batas minim/habis
     * akibat transaksi ini (bukan tiap kali dicek, biar gak spam berulang).
     */
    private function cekStokMinim(Barang $barang, int $stokSebelum): void
    {
        $pengaturan = Pengaturan::first();
        $batasMinim = $pengaturan->batas_stok_minim ?? 5;
        $batasHabis = $pengaturan->batas_stok_habis ?? 0;

        // Cuma kirim notif kalau stok baru aja turun ke bawah batas minim
        // (sebelumnya masih aman), biar tidak berulang tiap transaksi.
        if ($stokSebelum > $batasMinim && $barang->stok <= $batasMinim) {
            if ($barang->stok <= $batasHabis) {
                Notifikasi::kirim(
                    'stok_minim',
                    'Stok Habis',
                    "Stok \"{$barang->nama_barang}\" telah habis."
                );
            } else {
                Notifikasi::kirim(
                    'stok_minim',
                    'Stok Tinta Menipis',
                    "Stok \"{$barang->nama_barang}\" tersisa {$barang->stok} {$barang->satuan}, di bawah batas minimum."
                );
            }
        }
    }

    public function update(Request $request, PenggunaanTinta $penggunaanTinta)
    {
        $validated = $request->validate([
            'tanggal'       => 'required|date',
            'printer_id'    => 'required|exists:printer,id',
            'barang_id'     => 'required|exists:barang,id',
            'divisi_id'     => 'required|exists:divisi,id',
            'sub_divisi_id' => 'nullable|exists:sub_divisi,id',
            'pemakai'       => 'nullable|string|max:100',
            'jumlah'        => 'required|numeric|min:0.01',
        ]);

        DB::transaction(function () use ($validated, $penggunaanTinta) {
            $barangLama = Barang::where('id', $penggunaanTinta->barang_id)
                ->lockForUpdate()
                ->firstOrFail();
            $barangLama->increment('stok', $penggunaanTinta->jumlah);

            $barangBaru = Barang::where('id', $validated['barang_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($barangBaru->stok < $validated['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok {$barangBaru->nama_barang} tidak cukup. Sisa stok: {$barangBaru->stok}.",
                ]);
            }

            $stokSebelum = $barangBaru->stok;
            $barangBaru->decrement('stok', $validated['jumlah']);

            $penggunaanTinta->update($validated);

            $this->cekStokMinim($barangBaru->fresh(), $stokSebelum);
        });

        return redirect()
            ->route('penggunaan-tinta.index')
            ->with('success', 'Data penggunaan tinta berhasil diperbarui.');
    }

    public function destroy(PenggunaanTinta $penggunaanTinta)
    {
        DB::transaction(function () use ($penggunaanTinta) {
            Barang::where('id', $penggunaanTinta->barang_id)
                ->lockForUpdate()
                ->increment('stok', $penggunaanTinta->jumlah);

            $penggunaanTinta->delete();
        });

        return redirect()
            ->route('penggunaan-tinta.index')
            ->with('success', 'Data penggunaan tinta dihapus dan stok dikembalikan.');
    }
}
