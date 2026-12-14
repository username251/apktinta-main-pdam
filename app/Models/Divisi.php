<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Divisi extends Model
{
    protected $table = 'divisi';

    protected $fillable = [
        'nama_divisi',
    ];

    public function pengguna(): HasMany
    {
        return $this->hasMany(Pengguna::class, 'divisi_id');
    }

    public function printer(): HasMany
    {
        return $this->hasMany(Printer::class, 'divisi_id');
    }

    public function penggunaanTinta(): HasMany
    {
        return $this->hasMany(PenggunaanTinta::class, 'divisi_id');
    }

    public function subDivisi(): HasMany
    {
        return $this->hasMany(SubDivisi::class, 'divisi_id');
    }
}
