<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_barang',
        'kategori',
        'merek',
        'tipe',
        'spesifikasi',
    ];

    public function inventaris()
    {
        return $this->hasMany(Inventaris::class);
    }
}
