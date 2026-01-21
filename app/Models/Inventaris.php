<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventaris extends Model
{
    use HasFactory;

    protected $table = 'inventaris';

    protected $fillable = [
        'item_id',
        'user_id',
        'type',
        'quantity',
        'note',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'item_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
