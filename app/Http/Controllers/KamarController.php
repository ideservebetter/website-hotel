<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KamarController extends Controller
{
    // Menampilkan dashboard staff
    public function dashboard()
    {
    $totalTersedia = Kamar::where('status', 'tersedia')->count();
    $totalTerisi = Kamar::where('status', 'terisi')->count();

    return view('staff.dashboard', compact(
        'totalTersedia',
        'totalTerisi'
    ));
    }
    
    // Menampilkan daftar kamar
    public function index()
    {
        $kamars = Kamar::orderBy('no_kamar')->paginate(10);

        return view('staff.kamar.index', compact('kamars'));
    }

    // Menampilkan form tambah kamar
    public function create()
    {
        return view('staff.kamar.create');
    }

    // Menyimpan kamar baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_kamar' => 'required|integer|unique:kamars,no_kamar',
            'tipe_kamar' => 'required|string|max:30',
            'harga' => 'required|numeric|min:0',
            'fasilitas' => 'nullable|string',
            'status' => ['required', Rule::in(['tersedia', 'terisi'])],
        ]);

        $kamar = new Kamar();
        $kamar->no_kamar = $validated['no_kamar'];
        $kamar->tipe_kamar = $validated['tipe_kamar'];
        $kamar->harga = $validated['harga'];
        $kamar->fasilitas = $validated['fasilitas'] ?? null;
        $kamar->status = $validated['status'];
        $kamar->save();

        return redirect()
            ->route('staff.kamar.index')
            ->with('success', 'Data kamar berhasil ditambahkan.');
    }

    // Menampilkan form edit kamar
    public function edit(Kamar $kamar)
    {
        return view('staff.kamar.edit', compact('kamar'));
    }

    // Memperbarui data kamar
    public function update(Request $request, Kamar $kamar)
    {
        $validated = $request->validate([
            'no_kamar' => [
                'required',
                'integer',
                Rule::unique('kamars', 'no_kamar')->ignore($kamar->id),
            ],
            'tipe_kamar' => 'required|string|max:30',
            'harga' => 'required|numeric|min:0',
            'fasilitas' => 'nullable|string',
            'status' => ['required', Rule::in(['tersedia', 'terisi'])],
        ]);

        $kamar->no_kamar = $validated['no_kamar'];
        $kamar->tipe_kamar = $validated['tipe_kamar'];
        $kamar->harga = $validated['harga'];
        $kamar->fasilitas = $validated['fasilitas'] ?? null;
        $kamar->status = $validated['status'];
        $kamar->save();

        return redirect()
            ->route('staff.kamar.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    // Menghapus kamar
    public function destroy(Kamar $kamar)
    {
        $kamar->delete();

        return redirect()
            ->route('staff.kamar.index')
            ->with('success', 'Data kamar berhasil dihapus.');
    }
}
