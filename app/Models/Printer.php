<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Printer extends Model
{
    protected $table = 'printer';

    protected $fillable = [
        'divisi_id',
        'sub_divisi_id',
        'nama_printer',
        'status',
    ];

    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class, 'divisi_id');
    }

    public function subDivisi(): BelongsTo
    {
        return $this->belongsTo(SubDivisi::class, 'sub_divisi_id');
    }

    public function penggunaanTinta(): HasMany
    {
        return $this->hasMany(PenggunaanTinta::class, 'printer_id');
    }
}
