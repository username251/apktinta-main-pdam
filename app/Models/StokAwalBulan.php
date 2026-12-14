<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokAwalBulan extends Model
{
    protected $table = 'stok_awal_bulan';

    protected $fillable = ['barang_id', 'bulan', 'tahun', 'stok_awal'];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
