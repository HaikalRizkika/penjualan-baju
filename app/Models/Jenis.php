<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jenis extends Model
{
    use HasFactory;

    protected $table = 'jenis_models';

    protected $fillable = [
        'nama',
        'foto',
    ];

    public function produks()
    {
        return $this->hasMany(Produk::class, 'jenis_id');
    }
}
