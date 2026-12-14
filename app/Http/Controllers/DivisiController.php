<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use App\Models\Printer;
use App\Models\SubDivisi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DivisiController extends Controller
{
    public function index(Request $request)
    {
        $bulanIni = now();

        $divisi = Divisi::withSum(['penggunaanTinta as pemakaian_bulan_ini' => function ($query) use ($bulanIni) {
            $query->whereMonth('tanggal', $bulanIni->month)
                ->whereYear('tanggal', $bulanIni->year);
        }], 'jumlah')
            ->when($request->filled('cari'), function ($query) use ($request) {
                $query->where('nama_divisi', 'like', '%' . $request->cari . '%');
            })
            ->orderBy('nama_divisi')
            ->get();

        return view('divisi', compact('divisi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_divisi' => 'required|string|max:50|unique:divisi,nama_divisi',
        ], [
            'nama_divisi.required' => 'Nama divisi wajib diisi.',
            'nama_divisi.unique'   => 'Nama divisi sudah terdaftar.',
        ]);

        Divisi::create($validated);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Divisi berhasil ditambahkan.']);
        }

        return back()->with('success', 'Divisi berhasil ditambahkan.');
    }

    public function update(Request $request, Divisi $divisi)
    {
        $validated = $request->validate([
            'nama_divisi' => [
                'required', 'string', 'max:50',
                Rule::unique('divisi', 'nama_divisi')->ignore($divisi->id),
            ],
        ], [
            'nama_divisi.required' => 'Nama divisi wajib diisi.',
            'nama_divisi.unique'   => 'Nama divisi sudah terdaftar.',
        ]);

        $divisi->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Divisi berhasil diperbarui.']);
        }

        return back()->with('success', 'Divisi berhasil diperbarui.');
    }

    /**
     * Hapus divisi. Ditolak jika masih ada akun pengguna (login) yang terdaftar di divisi ini.
     */
    public function destroy(Divisi $divisi)
    {
        if ($divisi->pengguna()->exists()) {
            return back()->with('error', 'Divisi tidak dapat dihapus karena masih memiliki akun pengguna terdaftar.');
        }

        $divisi->delete();

        return back()->with('success', 'Divisi berhasil dihapus.');
    }

    /**
     * Detail satu divisi: sub divisi, printer, dan rincian pemakaian tinta bulan ini per jenis barang.
     * Dipakai oleh panel "Detail Divisi" di halaman index.
     */
    public function detail(Divisi $divisi)
    {
        $bulanIni = now();

        $subDivisi = $divisi->subDivisi()
            ->orderBy('nama_sub_divisi')
            ->get(['id', 'nama_sub_divisi']);

        $printer = $divisi->printer()
            ->orderBy('nama_printer')
            ->get(['id', 'nama_printer', 'status', 'sub_divisi_id']);

        $rincianBarang = $divisi->penggunaanTinta()
            ->whereMonth('tanggal', $bulanIni->month)
            ->whereYear('tanggal', $bulanIni->year)
            ->selectRaw('barang_id, SUM(jumlah) as total')
            ->groupBy('barang_id')
            ->with('barang:id,nama_barang,satuan')
            ->get()
            ->map(fn ($row) => [
                'barang_id'   => $row->barang_id,
                'nama_barang' => $row->barang->nama_barang ?? '-',
                'satuan'      => $row->barang->satuan ?? '',
                'total'       => (float) $row->total,
            ])
            ->sortByDesc('total')
            ->values();

        return response()->json([
            'id'                  => $divisi->id,
            'nama_divisi'         => $divisi->nama_divisi,
            'sub_divisi'          => $subDivisi,
            'printer'             => $printer,
            'pemakaian_bulan_ini' => $rincianBarang->sum('total'),
            'rincian_barang'      => $rincianBarang,
        ]);
    }

    protected function printerRules(Divisi $divisi): array
    {
        return [
            'nama_printer'  => 'required|string|max:100',
            'status'        => 'required|in:Aktif,Perawatan,Siaga',
            'sub_divisi_id' => ['nullable', Rule::exists('sub_divisi', 'id')->where('divisi_id', $divisi->id)],
        ];
    }

    public function printerIndex(Divisi $divisi)
    {
        $printers = $divisi->printer()
            ->orderBy('nama_printer')
            ->get(['id', 'nama_printer', 'status', 'sub_divisi_id']);

        return response()->json($printers);
    }

    public function printerStore(Request $request, Divisi $divisi)
    {
        $validated = $request->validate($this->printerRules($divisi));

        $printer = $divisi->printer()->create($validated);

        return response()->json(['message' => 'Printer berhasil ditambahkan.'] + $printer->toArray(), 201);
    }

    public function printerUpdate(Request $request, Divisi $divisi, Printer $printer)
    {
        abort_if($printer->divisi_id !== $divisi->id, 404);

        $validated = $request->validate($this->printerRules($divisi));

        $printer->update($validated);

        return response()->json(['message' => 'Printer berhasil diperbarui.'] + $printer->toArray());
    }

    public function printerDestroy(Divisi $divisi, Printer $printer)
    {
        abort_if($printer->divisi_id !== $divisi->id, 404);

        $printer->delete();

        return response()->json(['message' => 'Printer berhasil dihapus.']);
    }

    public function subDivisiIndex(Divisi $divisi)
    {
        return response()->json(
            $divisi->subDivisi()->orderBy('nama_sub_divisi')->get(['id', 'nama_sub_divisi'])
        );
    }

    public function subDivisiStore(Request $request, Divisi $divisi)
    {
        $validated = $request->validate([
            'nama_sub_divisi' => [
                'required', 'string', 'max:50',
                Rule::unique('sub_divisi', 'nama_sub_divisi')->where('divisi_id', $divisi->id),
            ],
        ], [
            'nama_sub_divisi.required' => 'Nama sub divisi wajib diisi.',
            'nama_sub_divisi.unique'   => 'Sub divisi dengan nama ini sudah ada di divisi tersebut.',
        ]);

        $subDivisi = $divisi->subDivisi()->create($validated);

        return response()->json(['message' => 'Sub divisi berhasil ditambahkan.'] + $subDivisi->toArray(), 201);
    }

    public function subDivisiUpdate(Request $request, Divisi $divisi, SubDivisi $subDivisi)
    {
        abort_if($subDivisi->divisi_id !== $divisi->id, 404);

        $validated = $request->validate([
            'nama_sub_divisi' => [
                'required', 'string', 'max:50',
                Rule::unique('sub_divisi', 'nama_sub_divisi')
                    ->where('divisi_id', $divisi->id)
                    ->ignore($subDivisi->id),
            ],
        ], [
            'nama_sub_divisi.required' => 'Nama sub divisi wajib diisi.',
            'nama_sub_divisi.unique'   => 'Sub divisi dengan nama ini sudah ada di divisi tersebut.',
        ]);

        $subDivisi->update($validated);

        return response()->json(['message' => 'Sub divisi berhasil diperbarui.'] + $subDivisi->toArray());
    }

    public function subDivisiDestroy(Divisi $divisi, SubDivisi $subDivisi)
    {
        abort_if($subDivisi->divisi_id !== $divisi->id, 404);

        if ($subDivisi->printer()->exists()) {
            return response()->json(['message' => 'Sub divisi tidak dapat dihapus karena masih dipakai printer.'], 422);
        }

        $subDivisi->delete();

        return response()->json(['message' => 'Sub divisi berhasil dihapus.']);
    }
}
