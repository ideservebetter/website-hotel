@extends('layouts.app')

@section('content')
<div class="container py-4">
    {{-- Pesan Notifikasi jika ada --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Hero Banner Selamat Datang --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4 overflow-hidden">
        <div class="card-body p-4 p-md-5 bg-white">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 fw-semibold">
                        Selamat Datang di Hotel C Family
                    </span>
                    <h1 class="fw-bold text-dark mb-3">Kenyamanan Keluarga Anda adalah Prioritas Utama Kami</h1>
                    <p class="text-muted mb-4 fs-6">
                        Temukan pilihan kamar terbaik dengan fasilitas lengkap, pelayanan ramah, dan proses reservasi yang cepat serta mudah.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('katalog.index') }}" class="btn btn-primary px-4 py-2 fw-semibold">
                            Lihat Semua Kamar
                        </a>
                        @guest
                            <a href="{{ route('login') }}" class="btn btn-outline-primary px-4 py-2">
                                Login Customer
                            </a>
                        @endguest
                    </div>
                </div>
                <div class="col-lg-4 d-none d-lg-block text-end">
                    <div class="p-4 bg-primary bg-opacity-10 rounded-3 text-center">
                        <h2 class="fw-bold text-primary mb-1">{{ $kamarUnggulan->count() }}+</h2>
                        <p class="text-muted mb-0 small">Pilihan Kamar Siap Huni Hari Ini</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Form Pencarian & Cek Ketersediaan Cepat --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold text-dark mb-3">Cek Ketersediaan Kamar</h5>
            <form action="{{ route('katalog.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label for="tipe_kamar" class="form-label text-muted small fw-semibold">Tipe Kamar</label>
                        <select name="tipe_kamar" id="tipe_kamar" class="form-select">
                            <option value="">Semua Tipe Kamar</option>
                            @foreach ($tipeKamars as $tipe)
                                <option value="{{ $tipe }}">{{ $tipe }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="tanggal_checkin" class="form-label text-muted small fw-semibold">Tanggal Check-In</label>
                        <input type="date" name="tanggal_checkin" id="tanggal_checkin" class="form-control" min="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="tanggal_checkout" class="form-label text-muted small fw-semibold">Tanggal Check-Out</label>
                        <input type="date" name="tanggal_checkout" id="tanggal_checkout" class="form-control" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100 fw-semibold">
                            Cari Kamar Tersedia
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Daftar Kamar Unggulan --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold text-dark mb-0">Kamar Tersedia</h4>
            <p class="text-muted small mb-0">Pilihan kamar yang siap dipesan untuk menginap Anda.</p>
        </div>
        <a href="{{ route('katalog.index') }}" class="text-decoration-none fw-semibold">
            Lihat Semua &rarr;
        </a>
    </div>

    <div class="row g-4">
        @forelse ($kamarUnggulan as $kamar)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm rounded-3 h-100">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-primary">{{ $kamar->tipe_kamar }}</span>
                            <span class="badge bg-success bg-opacity-10 text-success">
                                Kamar No. {{ $kamar->no_kamar }}
                            </span>
                        </div>

                        <h4 class="fw-bold text-dark mt-2 mb-1">
                            Rp {{ number_format($kamar->harga, 0, ',', '.') }}
                            <span class="fs-6 fw-normal text-muted">/ malam</span>
                        </h4>

                        <p class="text-muted small mt-2 mb-4 flex-grow-1">
                            <strong>Fasilitas:</strong> {{ Str::limit($kamar->fasilitas, 90) }}
                        </p>

                        <div class="d-flex gap-2 mt-auto">
                            <a href="{{ route('katalog.show', $kamar->id) }}" class="btn btn-outline-secondary btn-sm flex-fill">
                                Detail
                            </a>
                            @auth
                                @php
                                    $urlPesan = Route::has('customer.reservasi.create')
                                        ? route('customer.reservasi.create', ['kamar_id' => $kamar->id])
                                        : url('/customer/reservasi/create?kamar_id=' . $kamar->id);
                                @endphp
                                <a href="{{ $urlPesan }}" class="btn btn-primary btn-sm flex-fill fw-semibold">
                                    Pesan Sekarang
                                </a>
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
                        <p class="text-muted mb-0">Belum ada kamar yang tersedia saat ini.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection