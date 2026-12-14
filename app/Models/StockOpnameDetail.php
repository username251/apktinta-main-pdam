<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockOpnameDetail extends Model
{
    protected $table = 'stock_opname_detail';

    protected $fillable = [
        'sesi_id',
        'barang_id',
        'stok_sistem',
        'stok_fisik',
        'selisih',
        'petugas_id',
        'status',
    ];

    public function sesi(): BelongsTo
    {
        return $this->belongsTo(StockOpnameSesi::class, 'sesi_id');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'petugas_id');
    }
}
