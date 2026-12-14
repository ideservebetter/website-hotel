@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold">Tambah Data Kamar</h2>
        <p class="text-muted">Masukkan informasi kamar baru.</p>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <form action="{{ route('staff.kamar.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="no_kamar" class="form-label">Nomor Kamar</label>
                    <input type="number"
                           name="no_kamar"
                           id="no_kamar"
                           class="form-control @error('no_kamar') is-invalid @enderror"
                           value="{{ old('no_kamar') }}"
                           required>
                    @error('no_kamar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="tipe_kamar" class="form-label">Tipe Kamar</label>
                    <input type="text"
                           name="tipe_kamar"
                           id="tipe_kamar"
                           class="form-control @error('tipe_kamar') is-invalid @enderror"
                           value="{{ old('tipe_kamar') }}"
                           placeholder="Contoh: Standard, Deluxe, Suite"
                           required>
                    @error('tipe_kamar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="harga" class="form-label">Harga per Malam (Rp)</label>
                    <input type="number"
                           name="harga"
                           id="harga"
                           class="form-control @error('harga') is-invalid @enderror"
                           value="{{ old('harga') }}"
                           min="0"
                           step="0.01"
                           required>
                    @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="fasilitas" class="form-label">Fasilitas</label>
                    <textarea name="fasilitas"
                              id="fasilitas"
                              rows="3"
                              class="form-control @error('fasilitas') is-invalid @enderror"
                              placeholder="Contoh: AC, WiFi, TV, kamar mandi dalam">{{ old('fasilitas') }}</textarea>
                    @error('fasilitas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="status" class="form-label">Status Kamar</label>
                    <select name="status"
                            id="status"
                            class="form-select @error('status') is-invalid @enderror"
                            required>
                        <option value="">-- Pilih Status --</option>
                        <option value="tersedia" {{ old('status') == 'tersedia' ? 'selected' : '' }}>
                            Tersedia
                        </option>
                        <option value="terisi" {{ old('status') == 'terisi' ? 'selected' : '' }}>
                            Terisi
                        </option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Simpan Kamar
                    </button>

                    <a href="{{ route('staff.kamar.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection
