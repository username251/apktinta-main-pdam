<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenggunaanTinta extends Model
{
    protected $table = 'penggunaan_tinta';

    protected $fillable = [
        'tanggal',
        'printer_id',
        'barang_id',
        'divisi_id',
        'sub_divisi_id',
        'jumlah',
        'pemakai',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function printer(): BelongsTo
    {
        return $this->belongsTo(Printer::class, 'printer_id');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class, 'divisi_id');
    }

    public function subDivisi(): BelongsTo
    {
        return $this->belongsTo(SubDivisi::class, 'sub_divisi_id');
    }
}
