@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h2 class="fw-bold text-dark mb-1">Katalog Kamar Hotel</h2>
            <p class="text-muted mb-0">Filter kamar berdasarkan tipe, harga, fasilitas, dan jadwal menginap Anda.</p>
        </div>
        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">
            &larr; Kembali ke Beranda
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-3">
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">
            <form action="{{ route('katalog.index') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="tipe_kamar" class="form-label text-muted small fw-semibold">Tipe Kamar</label>
                        <select name="tipe_kamar" id="tipe_kamar" class="form-select">
                            <option value="">Semua Tipe</option>
                            @foreach ($tipeKamars as $tipe)
                                <option value="{{ $tipe }}" {{ request('tipe_kamar') == $tipe ? 'selected' : '' }}>
                                    {{ $tipe }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="harga_min" class="form-label text-muted small fw-semibold">Harga Minimum (Rp)</label>
                        <input type="number" name="harga_min" id="harga_min" class="form-control"
                               placeholder="Contoh: 200000" value="{{ request('harga_min') }}" min="0">
                    </div>

                    <div class="col-md-3">
                        <label for="harga_max" class="form-label text-muted small fw-semibold">Harga Maksimum (Rp)</label>
                        <input type="number" name="harga_max" id="harga_max" class="form-control"
                               placeholder="Contoh: 1000000" value="{{ request('harga_max') }}" min="0">
                    </div>

                    <div class="col-md-3">
                        <label for="sort" class="form-label text-muted small fw-semibold">Urutkan Berdasarkan</label>
                        <select name="sort" id="sort" class="form-select">
                            <option value="no_asc" {{ request('sort') == 'no_asc' ? 'selected' : '' }}>Nomor Kamar (Default)</option>
                            <option value="harga_asc" {{ request('sort') == 'harga_asc' ? 'selected' : '' }}>Harga: Termurah</option>
                            <option value="harga_desc" {{ request('sort') == 'harga_desc' ? 'selected' : '' }}>Harga: Termahal</option>
                            <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Kamar Terbaru</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="fasilitas" class="form-label text-muted small fw-semibold">Kata Kunci Fasilitas</label>
                        <input type="text" name="fasilitas" id="fasilitas" class="form-control"
                               placeholder="Contoh: Smart TV, View" value="{{ request('fasilitas') }}">
                    </div>

                    <div class="col-md-4">
                        <label for="tanggal_checkin" class="form-label text-muted small fw-semibold">Tanggal Check-In</label>
                        <input type="date" name="tanggal_checkin" id="tanggal_checkin" class="form-control"
                               value="{{ request('tanggal_checkin') }}" min="{{ date('Y-m-d') }}">
                    </div>

                    <div class="col-md-4">
                        <label for="tanggal_checkout" class="form-label text-muted small fw-semibold">Tanggal Check-Out</label>
                        <input type="date" name="tanggal_checkout" id="tanggal_checkout" class="form-control"
                               value="{{ request('tanggal_checkout') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                    </div>

                    <div class="col-12">
                        <label class="form-label text-muted small fw-semibold d-block mb-2">Pilih Fasilitas Wajib:</label>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach ($opsiFasilitas as $item)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fasilitas_list[]"
                                           value="{{ $item }}" id="fas_{{ $item }}"
                                           {{ in_array($item, request('fasilitas_list', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="fas_{{ $item }}">
                                        {{ $item }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-12 d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                        <span class="text-muted small">
                            Menampilkan <strong>{{ $kamars->total() }}</strong> kamar tersedia
                            @if ($durasiMalam)
                                untuk durasi <strong>{{ $durasiMalam }} malam</strong>
                            @endif
                        </span>
                        <div class="d-flex gap-2">
                            <a href="{{ route('katalog.index') }}" class="btn btn-light border px-4">Reset</a>
                            <button type="submit" class="btn btn-primary px-4 fw-semibold">Terapkan Filter</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-4">
        @forelse ($kamars as $kamar)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm rounded-3 h-100">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-primary">{{ $kamar->tipe_kamar }}</span>
                            <span class="badge bg-success bg-opacity-10 text-success">No. Kamar: {{ $kamar->no_kamar }}</span>
                        </div>

                        <h4 class="fw-bold text-dark mt-2 mb-1">
                            Rp {{ number_format($kamar->harga, 0, ',', '.') }}
                            <span class="fs-6 fw-normal text-muted">/ malam</span>
                        </h4>

                        @if ($durasiMalam)
                            <div class="alert alert-info py-1 px-2 small mb-2">
                                Estimasi {{ $durasiMalam }} malam: <strong>Rp {{ number_format($kamar->harga * $durasiMalam, 0, ',', '.') }}</strong>
                            </div>
                        @endif

                        <p class="text-muted small mt-2 mb-4 flex-grow-1">
                            <strong>Fasilitas:</strong><br>
                            {{ $kamar->fasilitas }}
                        </p>

                        <div class="d-flex gap-2 mt-auto">
                            <a href="{{ route('katalog.show', $kamar->id) }}" class="btn btn-outline-secondary btn-sm flex-fill">
                                Detail & Cek Jadwal
                            </a>
                            @auth
                                @if (auth()->user()->role === 'customer')
                                    @php
                                        $params = ['kamar_id' => $kamar->id];
                                        if (request('tanggal_checkin')) $params['tanggal_checkin'] = request('tanggal_checkin');
                                        if (request('tanggal_checkout')) $params['tanggal_checkout'] = request('tanggal_checkout');

                                        $urlPesan = Route::has('customer.reservasi.create')
                                            ? route('customer.reservasi.create', $params)
                                            : url('/customer/reservasi/create?' . http_build_query($params));
                                    @endphp
                                    <a href="{{ $urlPesan }}" class="btn btn-primary btn-sm flex-fill fw-semibold">
                                        Pesan Sekarang
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary btn-sm flex-fill fw-semibold">
                                    Pesan Sekarang
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body text-center py-5">
                        <h6 class="fw-bold text-dark">Kamar Tidak Ditemukan</h6>
                        <p class="text-muted small mb-3">Tidak ada kamar tersedia yang sesuai dengan kriteria atau tanggal yang Anda pilih.</p>
                        <a href="{{ route('katalog.index') }}" class="btn btn-primary btn-sm">Reset Pencarian</a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $kamars->links() }}
    </div>
</div>
@endsection