<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk_models';

    protected $fillable = [
        'nama',
        'harga',
        'stok',
        'jenis_id',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
    ];

    public function jenis()
    {
        return $this->belongsTo(Jenis::class, 'jenis_id');
    }

    public function detailPenjualans()
    {
        return $this->hasMany(DetailPenjualan::class, 'produk_id');
    }
}
