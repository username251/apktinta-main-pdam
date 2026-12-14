<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockOpnameSesi extends Model
{
    protected $table = 'stock_opname_sesi';

    protected $fillable = [
        'tanggal',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function detail(): HasMany
    {
        return $this->hasMany(StockOpnameDetail::class, 'sesi_id');
    }
}
