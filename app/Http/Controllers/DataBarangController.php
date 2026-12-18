<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;


class DataBarangController extends Controller
{
    public function index(Request $request)
    {
        $pengaturan = Pengaturan::first();
        $batasMinim = $pengaturan->batas_stok_minim ?? 5;
        $batasHabis = $pengaturan->batas_stok_habis ?? 0;

        $query = Barang::with('kategori');

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('kode_barang', 'like', "%{$cari}%")
                ->orWhere('nama_barang', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('status')) {
            if ($request->status === 'aman') {
                $query->where('stok', '>', $batasMinim);
            } elseif ($request->status === 'minim') {
                $query->whereBetween('stok', [$batasHabis + 1, $batasMinim]);
            } elseif ($request->status === 'habis') {
                $query->where('stok', '<=', $batasHabis);
            }
        }

        $allowedPerPage = [10, 25, 50, 100];
        $perPage = (int) $request->input('per_page', 10);
        
        if (!in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }
        
        $barangs = $query->latest()->paginate($perPage)->appends(request()->query());
        $kategoris = KategoriBarang::all();

        $totalItem = Barang::count();
        $stokAman  = Barang::where('stok', '>', $batasMinim)->count();
        $stokMinim = Barang::whereBetween('stok', [$batasHabis + 1, $batasMinim])->count();
        $stokHabis = Barang::where('stok', '<=', $batasHabis)->count();

        return view('databarang', compact(
            'barangs', 'kategoris', 'totalItem', 'stokAman', 'stokMinim', 'stokHabis', 'batasMinim', 'batasHabis'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang' => 'required|string|unique:barang,kode_barang',
            'nama_barang' => 'required|string|max:255|unique:barang,nama_barang',
            'kategori_id' => 'required|exists:kategori_barang,id',
            'merk'        => 'nullable|string|max:100',
            'stok'        => 'required|integer|min:0',
        ], [
            'nama_barang.unique' => 'Nama barang sudah digunakan, silakan gunakan nama lain.',
            'kode_barang.unique' => 'Kode barang sudah digunakan.',
        ]);

        Barang::create($validated);

        return back()->with('success', 'Barang berhasil ditambahkan.');
    }

    public function show(Barang $barang)
    {
        return response()->json($barang->load('kategori'));
    }

    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'kode_barang' => [
                'required',
                'string',
                Rule::unique('barang', 'kode_barang')->ignore($barang->id),
            ],
            'nama_barang' => [
                'required',
                'string',
                'max:255',
                Rule::unique('barang', 'nama_barang')->ignore($barang->id),
            ],
            'kategori_id' => 'required|exists:kategori_barang,id',
            'merk'        => 'nullable|string|max:100',
            'stok'        => 'required|integer|min:0', // DITAMBAH
        ], [
            'nama_barang.unique' => 'Nama barang sudah digunakan, silakan gunakan nama lain.',
            'kode_barang.unique' => 'Kode barang sudah digunakan.',
            'stok.required'      => 'Stok barang wajib diisi.',
            'stok.integer'       => 'Stok harus berupa angka bulat.',
            'stok.min'           => 'Stok tidak boleh kurang dari 0.',
        ]);
        $barang->update($validated);

        return back()->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        DB::transaction(function () use ($barang) {
            $barang->barangMasuk()->delete();
            $barang->penggunaanTinta()->delete();
            $barang->stockOpnameDetail()->delete();

            $barang->delete();
        });

        return back()->with('success', 'Barang beserta seluruh data terkait berhasil dihapus.');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'integer|exists:barang,id',
        ], [
            'ids.required' => 'Pilih minimal satu barang untuk dihapus.',
            'ids.min'      => 'Pilih minimal satu barang untuk dihapus.',
        ]);

        DB::transaction(function () use ($validated) {
            $barangs = Barang::whereIn('id', $validated['ids'])->get();

            foreach ($barangs as $barang) {
                $barang->barangMasuk()->delete();
                $barang->penggunaanTinta()->delete();
                $barang->stockOpnameDetail()->delete();
                $barang->delete();
            }
        });

        return back()->with('success', 'Barang beserta seluruh data terkait berhasil dihapus.');
    }

    public function storeKategori(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategori_barang,nama_kategori',
        ]);

        KategoriBarang::create($request->only('nama_kategori'));

        return redirect()->route('Data-Barang')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function updateKategori(Request $request, $id)
    {
        $kategori = KategoriBarang::findOrFail($id);

        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:255',
                Rule::unique('kategori_barang', 'nama_kategori')->ignore($kategori->id),
            ],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique'   => 'Nama kategori sudah digunakan.',
        ]);

        $kategori->update($validated);

        return redirect()->route('Data-Barang')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroyKategori($id)
    {
        $kategori = KategoriBarang::findOrFail($id);

        // opsional: cegah hapus kategori yang masih dipakai barang
        if ($kategori->barang()->exists()) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih dipakai barang.');
        }

        $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}