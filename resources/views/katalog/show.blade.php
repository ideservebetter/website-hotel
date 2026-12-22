@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-3">
        <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary btn-sm">
            &larr; Kembali ke Katalog Kamar
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4 p-md-5">
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-primary fs-6">{{ $kamar->tipe_kamar }}</span>
                        <span class="badge bg-light text-dark border fs-6">Nomor Kamar: {{ $kamar->no_kamar }}</span>
                        @if ($kamar->status === 'tersedia')
                            <span class="badge bg-success fs-6">Tersedia</span>
                        @else
                            <span class="badge bg-danger fs-6">Terisi</span>
                        @endif
                    </div>

                    <h2 class="fw-bold text-dark mb-2">
                        Kamar {{ $kamar->tipe_kamar }} - No. {{ $kamar->no_kamar }}
                    </h2>
                    <h4 class="fw-bold text-primary mb-4">
                        Rp {{ number_format($kamar->harga, 0, ',', '.') }}
                        <span class="fs-6 fw-normal text-muted">/ malam</span>
                    </h4>

                    <h6 class="fw-bold text-muted text-uppercase small mb-2">Fasilitas Lengkap</h6>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @foreach (explode(',', $kamar->fasilitas) as $fasilitasItem)
                            <span class="badge bg-light text-dark border px-3 py-2 fw-normal">
                                {{ trim($fasilitasItem) }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card bg-light border-0 rounded-3 p-4">
                        <h5 class="fw-bold text-dark mb-3">Cek Ketersediaan & Estimasi Biaya</h5>

                        @if ($errors->any())
                            <div class="alert alert-danger py-2 small">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (session('cek_error'))
                            <div class="alert alert-danger py-2 small">
                                {{ session('cek_error') }}
                            </div>
                        @endif

                        <form action="{{ route('katalog.cek', $kamar->id) }}" method="POST" class="mb-3">
                            @csrf
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label for="tanggal_checkin" class="form-label small text-muted fw-semibold">Check-In</label>
                                    <input type="date" name="tanggal_checkin" id="tanggal_checkin" class="form-control form-control-sm"
                                           value="{{ old('tanggal_checkin') }}" min="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="col-6">
                                    <label for="tanggal_checkout" class="form-label small text-muted fw-semibold">Check-Out</label>
                                    <input type="date" name="tanggal_checkout" id="tanggal_checkout" class="form-control form-control-sm"
                                           value="{{ old('tanggal_checkout') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-outline-primary btn-sm w-100 fw-semibold">
                                Cek Jadwal & Hitung Total
                            </button>
                        </form>

                        @if (session('cek_sukses'))
                            @php $hasil = session('cek_sukses'); @endphp
                            <div class="alert alert-success border-0 bg-success bg-opacity-10 text-dark small mb-3">
                                <div class="fw-bold text-success mb-1">Kamar Tersedia!</div>
                                <div>Durasi: <strong>{{ $hasil['jumlah_malam'] }} Malam</strong></div>
                                <div>Estimasi Total: <strong class="fs-6 text-primary">Rp {{ number_format($hasil['estimasi_total'], 0, ',', '.') }}</strong></div>
                            </div>
                        @endif

                        @if ($kamar->status === 'tersedia')
                            @auth
                                @if (auth()->user()->role === 'customer')
                                    @php
                                        $params = ['kamar_id' => $kamar->id];
                                        if (session('cek_sukses')) {
                                            $params['tanggal_checkin'] = session('cek_sukses')['tanggal_checkin'];
                                            $params['tanggal_checkout'] = session('cek_sukses')['tanggal_checkout'];
                                        }
                                        $urlPesan = Route::has('customer.reservasi.create')
                                            ? route('customer.reservasi.create', $params)
                                            : url('/customer/reservasi/create?' . http_build_query($params));
                                    @endphp
                                    <a href="{{ $urlPesan }}" class="btn btn-primary w-100 py-2 fw-semibold">
                                        Lanjut Pesan Sekarang
                                    </a>
                                @else
                                    <div class="alert alert-warning py-2 small text-center mb-0">
                                        Anda login sebagai <strong>{{ auth()->user()->role }}</strong>. Pemesanan hanya untuk akun Customer.
                                    </div>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary w-100 py-2 fw-semibold">
                                    Login untuk Memesan
                                </a>
                            @endauth
                        @else
                            <button class="btn btn-secondary w-100 py-2" disabled>Kamar Sedang Terisi</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($kamarSerupa->count() > 0)
        <h5 class="fw-bold text-dark mb-3">Pilihan Kamar Tersedia Lainnya</h5>
        <div class="row g-3">
            @foreach ($kamarSerupa as $item)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-3 h-100">
                        <div class="card-body p-3 d-flex flex-column">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="badge bg-primary">{{ $item->tipe_kamar }}</span>
                                <span class="small text-muted">No. {{ $item->no_kamar }}</span>
                            </div>
                            <h6 class="fw-bold mb-1">Rp {{ number_format($item->harga, 0, ',', '.') }} / malam</h6>
                            <p class="text-muted small mb-3 flex-grow-1">{{ Str::limit($item->fasilitas, 60) }}</p>
                            <a href="{{ route('katalog.show', $item->id) }}" class="btn btn-outline-primary btn-sm w-100">
                                Lihat Kamar
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection