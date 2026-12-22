<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $fillable = [
        'no_kamar',
        'tipe_kamar',
        'harga',
        'fasilitas',
        'status',
    ];

    public function reservasis()
    {
        return $this->hasMany(Reservasi::class);
    }
}
