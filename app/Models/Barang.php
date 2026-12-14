<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    protected $table = 'barang';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori_id',
        'merk',
        'stok',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriBarang::class, 'kategori_id');
    }

    public function barangMasuk(): HasMany
    {
        return $this->hasMany(BarangMasuk::class, 'barang_id');
    }

    public function penggunaanTinta(): HasMany
    {
        return $this->hasMany(PenggunaanTinta::class, 'barang_id');
    }

    public function stockOpnameDetail(): HasMany
    {
        return $this->hasMany(StockOpnameDetail::class, 'barang_id');
    }
}