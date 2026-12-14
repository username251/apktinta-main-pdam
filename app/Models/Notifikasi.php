<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'judul',
        'pesan',
        'jenis',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    /**
     * Mapping jenis notifikasi -> kolom toggle di tabel pengaturan.
     * Jenis yang tidak ada di sini (mis. 'stock_opname', 'sistem')
     * dianggap selalu aktif/tidak bisa dimatikan dari halaman Pengaturan.
     */
    private const TOGGLE_PENGATURAN = [
        'stok_minim'   => 'notif_stok_minim',
        'barang_masuk' => 'notif_barang_masuk',
    ];

    /**
     * Buat notifikasi baru, tapi cek dulu toggle di halaman Pengaturan.
     * Kalau toggle untuk jenis ini dimatikan admin, notifikasi tidak dibuat.
     */
    public static function kirim(string $jenis, string $judul, string $pesan): ?self
    {
        $kolomToggle = self::TOGGLE_PENGATURAN[$jenis] ?? null;

        if ($kolomToggle) {
            $pengaturan = Pengaturan::first();
            if ($pengaturan && ! $pengaturan->{$kolomToggle}) {
                return null;
            }
        }

        return self::create([
            'judul'   => $judul,
            'pesan'   => $pesan,
            'jenis'   => $jenis,
            'is_read' => false,
        ]);
    }

    public function scopeBelumDibaca(Builder $query): Builder
    {
        return $query->where('is_read', false);
    }
}
