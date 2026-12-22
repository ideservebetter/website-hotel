<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\RiwayatTransaksi;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    /**
     * Menampilkan halaman detail tagihan dan pilihan metode pembayaran untuk customer.
     */
    public function show(int $id): View
    {
        $pembayaran = Pembayaran::with(['reservasi.kamar', 'reservasi.user', 'riwayatTransaksi'])
            ->findOrFail($id);

        if ($pembayaran->reservasi->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke tagihan ini.');
        }

        $durasiMalam = Carbon::parse($pembayaran->reservasi->tanggal_checkin)
            ->diffInDays(Carbon::parse($pembayaran->reservasi->tanggal_checkout));

        $instruksiPembayaran = [
            'Transfer Bank' => 'Transfer ke rekening BCA 1234567890 a.n. Hotel C Family sesuai total tagihan.',
            'E-Wallet' => 'Kirim saldo melalui GoPay / OVO / DANA ke nomor 081234567890 a.n. Hotel C Family.',
            'Tunai' => 'Lakukan pembayaran tunai langsung di meja resepsionis Hotel C Family.',
        ];

        return view('customer.pembayaran.show', compact(
            'pembayaran',
            'durasiMalam',
            'instruksiPembayaran'
        ));
    }

    /**
     * Memverifikasi dan mengonfirmasi pembayaran simulasi oleh customer.
     */
    public function konfirmasi(Request $request, int $id): RedirectResponse
    {
        $pembayaran = Pembayaran::with('reservasi')->findOrFail($id);

        if ($pembayaran->reservasi->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke tagihan ini.');
        }

        if ($pembayaran->status_pembayaran === 'berhasil') {
            return redirect()
                ->route('customer.pembayaran.show', $pembayaran->id)
                ->with('success', 'Pembayaran untuk reservasi ini sudah lunas.');
        }

        if ($pembayaran->reservasi->status === 'dibatalkan') {
            return back()->withErrors([
                'metode' => 'Reservasi yang sudah dibatalkan tidak dapat dibayar.',
            ]);
        }

        $validated = $request->validate(
            [
                'metode' => ['required', 'string', 'max:30', 'in:Transfer Bank,E-Wallet,Tunai'],
            ],
            [
                'metode.required' => 'Silakan pilih metode pembayaran.',
                'metode.in' => 'Metode pembayaran yang dipilih tidak valid.',
            ]
        );

        DB::transaction(function () use ($pembayaran, $validated): void {
            $tanggalSekarang = now()->toDateString();

            $pembayaran->update([
                'status_pembayaran' => 'berhasil',
                'tanggal_bayar' => $tanggalSekarang,
                'metode' => $validated['metode'],
            ]);

            $pembayaran->reservasi->update([
                'status' => 'dikonfirmasi',
            ]);

            RiwayatTransaksi::create([
                'pembayaran_id' => $pembayaran->id,
                'total_tagihan' => $pembayaran->total_tagihan,
                'tanggal_cetak' => $tanggalSekarang,
                'status_trans' => true,
            ]);
        });

        return redirect()
            ->route('customer.pembayaran.show', $pembayaran->id)
            ->with('success', 'Pembayaran berhasil dikonfirmasi! Status reservasi Anda sekarang Dikonfirmasi.');
    }
}
