<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Pengaturan;
use App\Models\StokAwalBulan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::first();

        if (!$pengaturan) {
            $pengaturan = Pengaturan::create([
                'nama_instansi'          => '',
                'kode_instansi'          => '',
                'alamat'                 => '',
                'batas_stok_minim'       => 5,
                'batas_stok_habis'       => 0,
                'notif_stok_minim'       => true,
                'notif_barang_masuk'     => true,
                'notif_laporan_mingguan' => false,
            ]);
        }

        return view('pengaturan', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_instansi'    => 'required|string|max:150',
            'kode_instansi'    => 'required|string|max:50',
            'alamat'           => 'required|string|max:255',
            'batas_stok_minim' => 'required|integer|min:0',
            'batas_stok_habis' => 'required|integer|min:0',
        ]);

        // checkbox/hidden toggle: kalau field gak dikirim, anggap false
        $validated['notif_stok_minim']       = $request->boolean('notif_stok_minim');
        $validated['notif_barang_masuk']     = $request->boolean('notif_barang_masuk');
        $validated['notif_laporan_mingguan'] = $request->boolean('notif_laporan_mingguan');

        Pengaturan::first()->update($validated);

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!\Illuminate\Support\Facades\Hash::check($request->password_lama, $user->password)) {
            return back()->withErrors(['password_lama' => 'Password lama tidak sesuai.']);
        }

        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->password_baru),
        ]);

        return back()->with('success', 'Password berhasil diubah.');
    }

    /**
     * Catat stok saat ini (kolom stok di tabel barang) sebagai stok awal
     * untuk bulan berjalan. Dipakai lewat tombol di halaman Pengaturan,
     * jadi admin bisa jalanin ini manual tiap awal bulan tanpa buka terminal.
     * Logikanya sama persis dengan Artisan command stok:rollover.
     */
    public function rolloverStok(Request $request)
    {
        $bulan = Carbon::now()->month;
        $tahun = Carbon::now()->year;

        $barangs = Barang::all();

        foreach ($barangs as $barang) {
            StokAwalBulan::updateOrCreate(
                [
                    'barang_id' => $barang->id,
                    'bulan'     => $bulan,
                    'tahun'     => $tahun,
                ],
                [
                    'stok_awal' => $barang->stok,
                ]
            );
        }

        return back()->with('success', "Stok awal bulan {$bulan}-{$tahun} berhasil dicatat untuk {$barangs->count()} barang.");
    }
}