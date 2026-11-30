<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatTransaksi extends Model
{
    protected $fillable = [
        'pembayaran_id',
        'total_tagihan',
        'tanggal_cetak',
        'status_trans',
    ];

    public function pembayaran()
    {
        return $this->belongsTo(Pembayaran::class);
    }
}
