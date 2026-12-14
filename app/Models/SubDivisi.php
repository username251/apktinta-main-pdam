<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubDivisi extends Model
{
    protected $table = 'sub_divisi';

    protected $fillable = [
        'divisi_id',
        'nama_sub_divisi',
    ];

    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class, 'divisi_id');
    }

    public function printer(): HasMany
    {
        return $this->hasMany(Printer::class, 'sub_divisi_id');
    }

    public function penggunaanTinta(): HasMany
    {
        return $this->hasMany(PenggunaanTinta::class, 'sub_divisi_id');
    }
}
