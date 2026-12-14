<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReservasiController extends Controller
{
    /**
     * Menampilkan dashboard ringkasan untuk customer yang sedang login.
     */
    public function dashboard(): View
    {
        $userId = Auth::id();

        $reservasis = Reservasi::with(['kamar', 'pembayaran'])
            ->where('user_id', $userId)
            ->latest('id')
            ->get();

        $totalReservasi = $reservasis->count();
        $reservasiPending = $reservasis->where('status', 'pending')->count();
        $reservasiDikonfirmasi = $reservasis->where('status', 'dikonfirmasi')->count();
        $kamarTersediaCount = Kamar::where('status', 'tersedia')->count();

        return view('customer.dashboard', compact(
            'reservasis',
            'totalReservasi',
            'reservasiPending',
            'reservasiDikonfirmasi',
            'kamarTersediaCount'
        ));
    }

    /**
     * Menampilkan daftar reservasi milik customer yang sedang login.
     */
    public function index(): View
    {
        $reservasis = Reservasi::with(['kamar', 'pembayaran'])
            ->where('user_id', Auth::id())
            ->latest('id')
            ->paginate(10);

        return view('customer.reservasi.index', compact('reservasis'));
    }

    /**
     * Menampilkan form pembuatan reservasi kamar baru.
     */
    public function create(Request $request): View
    {
        $kamars = Kamar::where('status', 'tersedia')
            ->orderBy('no_kamar')
            ->get();

        $selectedKamarId = $request->query('kamar_id');

        return view('customer.reservasi.create', compact('kamars', 'selectedKamarId'));
    }

    /**
     * Menyimpan data reservasi baru, mengubah status kamar, dan membuat tagihan pembayaran.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'kamar_id' => ['required', 'integer', 'exists:kamars,id'],
                'tanggal_checkin' => ['required', 'date', 'after_or_equal:today'],
                'tanggal_checkout' => ['required', 'date', 'after:tanggal_checkin'],
            ],
            [
                'kamar_id.required' => 'Silakan pilih kamar yang ingin dipesan.',
                'kamar_id.exists' => 'Kamar yang dipilih tidak ditemukan.',
                'tanggal_checkin.required' => 'Tanggal check-in wajib diisi.',
                'tanggal_checkin.date' => 'Format tanggal check-in tidak valid.',
                'tanggal_checkin.after_or_equal' => 'Tanggal check-in minimal hari ini.',
                'tanggal_checkout.required' => 'Tanggal check-out wajib diisi.',
                'tanggal_checkout.date' => 'Format tanggal check-out tidak valid.',
                'tanggal_checkout.after' => 'Tanggal check-out harus setelah tanggal check-in.',
            ]
        );

        $kamar = Kamar::findOrFail($validated['kamar_id']);

        if ($kamar->status !== 'tersedia') {
            return back()
                ->withInput()
                ->withErrors(['kamar_id' => 'Maaf, kamar yang dipilih sedang tidak tersedia.']);
        }

        $bentrok = Reservasi::where('kamar_id', $kamar->id)
            ->whereIn('status', ['pending', 'dikonfirmasi'])
            ->where('tanggal_checkin', '<', $validated['tanggal_checkout'])
            ->where('tanggal_checkout', '>', $validated['tanggal_checkin'])
            ->exists();

        if ($bentrok) {
            return back()
                ->withInput()
                ->withErrors(['tanggal_checkin' => 'Kamar sudah dipesan pada rentang tanggal tersebut. Silakan pilih tanggal atau kamar lain.']);
        }

        $durasiMalam = Carbon::parse($validated['tanggal_checkin'])
            ->diffInDays(Carbon::parse($validated['tanggal_checkout']));
        $totalTagihan = $durasiMalam * (float) $kamar->harga;

        $pembayaran = DB::transaction(function () use ($kamar, $validated, $totalTagihan): Pembayaran {
            $reservasi = Reservasi::create([
                'user_id' => Auth::id(),
                'kamar_id' => $kamar->id,
                'tanggal_checkin' => $validated['tanggal_checkin'],
                'tanggal_checkout' => $validated['tanggal_checkout'],
                'status' => 'pending',
            ]);

            $kamar->update([
                'status' => 'terisi',
            ]);

            return Pembayaran::create([
                'reservasi_id' => $reservasi->id,
                'status_pembayaran' => 'belum_bayar',
                'tanggal_bayar' => null,
                'metode' => 'Belum Dipilih',
                'total_tagihan' => $totalTagihan,
            ]);
        });

        return redirect()
            ->route('customer.pembayaran.show', $pembayaran->id)
            ->with('success', 'Reservasi berhasil dibuat. Silakan pilih metode dan konfirmasi pembayaran Anda.');
    }
}
