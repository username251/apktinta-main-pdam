<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    /**
     * Tampilkan daftar notifikasi.
     * Filter tab: ?filter=semua|belum|sudah (default: semua)
     */
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'semua');

        $query = Notifikasi::query()->latest('created_at');

        if ($filter === 'belum') {
            $query->where('is_read', false);
        } elseif ($filter === 'sudah') {
            $query->where('is_read', true);
        }

        $notifikasi = $query->paginate(15)->withQueryString();

        $totalSemua = Notifikasi::count();
        $totalBelum = Notifikasi::belumDibaca()->count();
        $totalSudah = $totalSemua - $totalBelum;

        return view('notifikasi', compact(
            'notifikasi', 'filter', 'totalSemua', 'totalBelum', 'totalSudah'
        ));
    }

    /**
     * Tandai satu notifikasi sebagai sudah dibaca (diklik dari list).
     */
    public function baca(Notifikasi $notifikasi): RedirectResponse
    {
        if (! $notifikasi->is_read) {
            $notifikasi->update(['is_read' => true]);
        }

        return back();
    }

    /**
     * Tandai semua notifikasi sebagai sudah dibaca.
     */
    public function bacaSemua(): RedirectResponse
    {
        Notifikasi::belumDibaca()->update(['is_read' => true]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    /**
     * Hapus satu notifikasi.
     */
    public function destroy(Notifikasi $notifikasi): RedirectResponse
    {
        $notifikasi->delete();

        return back()->with('success', 'Notifikasi dihapus.');
    }
}
