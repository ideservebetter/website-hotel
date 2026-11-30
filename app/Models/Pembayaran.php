<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
        'reservasi_id',
        'status_pembayaran',
        'tanggal_bayar',
        'metode',
        'total_tagihan',
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class);
    }

    public function riwayatTransaksi()
    {
        return $this->hasOne(RiwayatTransaksi::class);
    }
}
