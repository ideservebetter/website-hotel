<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\RiwayatTransaksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RiwayatController extends Controller
{

    public function index()
    {
        $reservasis = Reservasi::with(['kamar', 'pembayaran.riwayatTransaksi'])
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('customer.riwayat.index', compact('reservasis'));
    }

    public function show($id)
    {
        $reservasi = Reservasi::with(['user', 'kamar', 'pembayaran.riwayatTransaksi'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        if ($reservasi->pembayaran) {
            RiwayatTransaksi::updateOrCreate(
                ['pembayaran_id' => $reservasi->pembayaran->id],
                [
                    'total_tagihan' => $reservasi->pembayaran->total_tagihan,
                    'tanggal_cetak' => now()->toDateString(),
                    'status_trans'  => $reservasi->status !== 'dibatalkan',
                ]
            );
        }

        return view('customer.riwayat.show', compact('reservasi'));
    }

    public function cancel($id)
    {
        $reservasi = Reservasi::with(['kamar', 'pembayaran.riwayatTransaksi'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        if ($reservasi->status !== 'pending') {
            return redirect()
                ->route('customer.riwayat.index')
                ->with('error', 'Reservasi tidak dapat dibatalkan karena statusnya sudah ' . $reservasi->status . '.');
        }

        DB::transaction(function () use ($reservasi) {

            $reservasi->update([
                'status' => 'dibatalkan',
            ]);

            if ($reservasi->kamar) {
                $reservasi->kamar->update([
                    'status' => 'tersedia',
                ]);
            }

            if ($reservasi->pembayaran) {
                if ($reservasi->pembayaran->status_pembayaran === 'belum_bayar') {
                    $reservasi->pembayaran->update([
                        'status_pembayaran' => 'gagal',
                    ]);
                }

                if ($reservasi->pembayaran->riwayatTransaksi) {
                    $reservasi->pembayaran->riwayatTransaksi->update([
                        'status_trans' => false,
                    ]);
                }
            }
        });

        return redirect()
            ->route('customer.riwayat.index')
            ->with('success', 'Reservasi berhasil dibatalkan dan kamar telah dikembalikan menjadi tersedia.');
    }
}
