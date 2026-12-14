<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    const UPDATED_AT = 'updated_at';
    const CREATED_AT = null;

    protected $fillable = [
        'nama_instansi',
        'kode_instansi',
        'alamat',
        'batas_stok_minim',
        'batas_stok_habis',
        'notif_stok_minim',
        'notif_barang_masuk',
        'notif_laporan_mingguan',
    ];

    protected $casts = [
        'notif_stok_minim' => 'boolean',
        'notif_barang_masuk' => 'boolean',
        'notif_laporan_mingguan' => 'boolean',
    ];
}
