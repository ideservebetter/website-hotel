<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $kamarUnggulan = Kamar::where('status', 'tersedia')
            ->orderBy('harga', 'asc')
            ->take(6)
            ->get();

        $tipeKamars = Kamar::select('tipe_kamar')->distinct()->pluck('tipe_kamar');

        $statistik = [
            'total_tersedia' => Kamar::where('status', 'tersedia')->count(),
            'total_tipe'     => $tipeKamars->count(),
            'harga_mulai'    => Kamar::where('status', 'tersedia')->min('harga') ?? 0,
        ];

        return view('welcome', compact('kamarUnggulan', 'tipeKamars', 'statistik'));
    }

    public function katalog(Request $request)
    {
        $request->validate([
            'tipe_kamar'       => 'nullable|string|max:30',
            'harga_min'        => 'nullable|numeric|min:0',
            'harga_max'        => 'nullable|numeric|min:0|gte:harga_min',
            'fasilitas'        => 'nullable|string|max:100',
            'fasilitas_list'   => 'nullable|array',
            'fasilitas_list.*' => 'string|max:50',
            'tanggal_checkin'  => 'nullable|date|after_or_equal:today',
            'tanggal_checkout' => 'nullable|date|after:tanggal_checkin',
            'sort'             => 'nullable|in:no_asc,harga_asc,harga_desc,terbaru',
        ], [
            'harga_max.gte'                  => 'Harga maksimal harus lebih besar atau sama dengan harga minimal.',
            'tanggal_checkin.after_or_equal' => 'Tanggal check-in minimal hari ini.',
            'tanggal_checkout.after'         => 'Tanggal check-out harus setelah tanggal check-in.',
        ]);

        $query = Kamar::where('status', 'tersedia');

        if ($request->filled('tipe_kamar')) {
            $query->where('tipe_kamar', $request->tipe_kamar);
        }

        if ($request->filled('harga_min')) {
            $query->where('harga', '>=', $request->harga_min);
        }

        if ($request->filled('harga_max')) {
            $query->where('harga', '<=', $request->harga_max);
        }

        if ($request->filled('fasilitas')) {
            $query->where('fasilitas', 'like', '%' . $request->fasilitas . '%');
        }

        if ($request->filled('fasilitas_list')) {
            foreach ($request->fasilitas_list as $itemFasilitas) {
                $query->where('fasilitas', 'like', '%' . $itemFasilitas . '%');
            }
        }

        $durasiMalam = null;
        if ($request->filled('tanggal_checkin') && $request->filled('tanggal_checkout')) {
            $checkin  = $request->tanggal_checkin;
            $checkout = $request->tanggal_checkout;

            $durasiMalam = Carbon::parse($checkin)->diffInDays(Carbon::parse($checkout));

            $query->whereDoesntHave('reservasis', function ($q) use ($checkin, $checkout) {
                $q->whereIn('status', ['pending', 'dikonfirmasi'])
                  ->where('tanggal_checkin', '<', $checkout)
                  ->where('tanggal_checkout', '>', $checkin);
            });
        }

        switch ($request->input('sort')) {
            case 'harga_asc':
                $query->orderBy('harga', 'asc');
                break;
            case 'harga_desc':
                $query->orderBy('harga', 'desc');
                break;
            case 'terbaru':
                $query->latest();
                break;
            default:
                $query->orderBy('no_kamar', 'asc');
                break;
        }

        $kamars = $query->paginate(9)->withQueryString();
        $tipeKamars = Kamar::select('tipe_kamar')->distinct()->pluck('tipe_kamar');
        $opsiFasilitas = ['AC', 'WiFi', 'TV', 'Sarapan', 'Balkon', 'Bathub'];

        return view('katalog.index', compact(
            'kamars',
            'tipeKamars',
            'opsiFasilitas',
            'durasiMalam'
        ));
    }

    public function show(Request $request, Kamar $kamar)
    {
        $kamarSerupa = Kamar::where('status', 'tersedia')
            ->where('id', '!=', $kamar->id)
            ->where('tipe_kamar', $kamar->tipe_kamar)
            ->take(3)
            ->get();

        if ($kamarSerupa->count() < 3) {
            $tambahan = Kamar::where('status', 'tersedia')
                ->where('id', '!=', $kamar->id)
                ->whereNotIn('id', $kamarSerupa->pluck('id'))
                ->orderBy('harga', 'asc')
                ->take(3 - $kamarSerupa->count())
                ->get();

            $kamarSerupa = $kamarSerupa->merge($tambahan);
        }

        return view('katalog.show', compact('kamar', 'kamarSerupa'));
    }

    public function cekKetersediaan(Request $request, Kamar $kamar)
    {
        $validated = $request->validate([
            'tanggal_checkin'  => 'required|date|after_or_equal:today',
            'tanggal_checkout' => 'required|date|after:tanggal_checkin',
        ], [
            'tanggal_checkin.required'       => 'Tanggal check-in wajib diisi.',
            'tanggal_checkin.after_or_equal' => 'Tanggal check-in minimal hari ini.',
            'tanggal_checkout.required'      => 'Tanggal check-out wajib diisi.',
            'tanggal_checkout.after'         => 'Tanggal check-out harus setelah tanggal check-in.',
        ]);

        if ($kamar->status !== 'tersedia') {
            return back()->withInput()->with('cek_error', 'Maaf, kamar ini sedang tidak aktif/terisi.');
        }

        $bentrok = $kamar->reservasis()
            ->whereIn('status', ['pending', 'dikonfirmasi'])
            ->where('tanggal_checkin', '<', $validated['tanggal_checkout'])
            ->where('tanggal_checkout', '>', $validated['tanggal_checkin'])
            ->exists();

        if ($bentrok) {
            return back()
                ->withInput()
                ->with('cek_error', 'Kamar No. ' . $kamar->no_kamar . ' sudah dipesan pada rentang tanggal tersebut. Silakan pilih tanggal lain.');
        }

        $jumlahMalam = Carbon::parse($validated['tanggal_checkin'])
            ->diffInDays(Carbon::parse($validated['tanggal_checkout']));
        $estimasiTotal = $jumlahMalam * $kamar->harga;

        return back()
            ->withInput()
            ->with('cek_sukses', [
                'tanggal_checkin'  => $validated['tanggal_checkin'],
                'tanggal_checkout' => $validated['tanggal_checkout'],
                'jumlah_malam'     => $jumlahMalam,
                'estimasi_total'   => $estimasiTotal,
            ]);
    }
}