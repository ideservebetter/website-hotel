@extends('layouts.app')

@section('title', 'Pembayaran Reservasi - Hotel C Family')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Pembayaran Reservasi</h2>
                <p class="text-muted mb-0">Tagihan #{{ $pembayaran->id }} &mdash; {{ $pembayaran->reservasi->user->name ?? auth()->user()->name }}</p>
            </div>
            <a href="{{ route('customer.reservasi.index') }}" class="btn btn-outline-secondary">
                Daftar Reservasi
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold">Rincian Tagihan</h5>
                @php
                    $badgeBayar = match ($pembayaran->status_pembayaran) {
                        'belum_bayar' => 'bg-warning text-dark',
                        'berhasil' => 'bg-success',
                        'gagal' => 'bg-danger',
                        default => 'bg-secondary',
                    };
                @endphp
                <span class="badge {{ $badgeBayar }} fs-6">
                    {{ str_replace('_', ' ', ucfirst($pembayaran->status_pembayaran)) }}
                </span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="text-muted small">Kamar</div>
                        <div class="fw-semibold">
                            Kamar {{ $pembayaran->reservasi->kamar->no_kamar ?? '-' }} ({{ $pembayaran->reservasi->kamar->tipe_kamar ?? '-' }})
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Status Reservasi</div>
                        <div class="fw-semibold">{{ ucfirst($pembayaran->reservasi->status) }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Tanggal Check-in</div>
                        <div class="fw-semibold">{{ \Carbon\Carbon::parse($pembayaran->reservasi->tanggal_checkin)->format('d M Y') }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Tanggal Check-out</div>
                        <div class="fw-semibold">{{ \Carbon\Carbon::parse($pembayaran->reservasi->tanggal_checkout)->format('d M Y') }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Durasi Menginap</div>
                        <div class="fw-semibold">{{ $durasiMalam }} malam</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Harga per Malam</div>
                        <div class="fw-semibold">
                            Rp {{ number_format($pembayaran->reservasi->kamar->harga ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center">
                    <span class="fs-5 fw-bold">Total Tagihan</span>
                    <span class="fs-4 fw-bold text-primary">
                        Rp {{ number_format($pembayaran->total_tagihan, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        @if ($pembayaran->status_pembayaran === 'belum_bayar')
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">Pilih Metode Pembayaran (Simulasi)</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('customer.pembayaran.konfirmasi', $pembayaran->id) }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            @foreach ($instruksiPembayaran as $metode => $instruksi)
                                <div class="form-check border rounded p-3 mb-2">
                                    <input class="form-check-input ms-0 me-2"
                                           type="radio"
                                           name="metode"
                                           id="metode_{{ \Illuminate\Support\Str::slug($metode) }}"
                                           value="{{ $metode }}"
                                           {{ old('metode', 'Transfer Bank') === $metode ? 'checked' : '' }}
                                           required>
                                    <label class="form-check-label w-100" for="metode_{{ \Illuminate\Support\Str::slug($metode) }}">
                                        <div class="fw-semibold">{{ $metode }}</div>
                                        <small class="text-muted d-block mt-1">{{ $instruksi }}</small>
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        <div class="alert alert-info mb-4">
                            Pastikan Anda telah memilih metode pembayaran di atas, lalu tekan tombol <strong>Konfirmasi Bayar</strong> untuk memverifikasi pembayaran simulasi Anda.
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-secondary">Bayar Nanti</a>
                            <button type="submit" class="btn btn-success px-4">
                                Konfirmasi Bayar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @else
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-success mb-3">Pembayaran Telah Lunas</h5>
                    <p class="mb-1"><strong>Metode Pembayaran:</strong> {{ $pembayaran->metode }}</p>
                    <p class="mb-1">
                        <strong>Tanggal Bayar:</strong>
                        {{ $pembayaran->tanggal_bayar ? \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d M Y') : '-' }}
                    </p>
                    @if ($pembayaran->riwayatTransaksi)
                        <p class="mb-3 text-muted small">
                            Tercatat di Riwayat Transaksi #{{ $pembayaran->riwayatTransaksi->id }}
                            ({{ \Carbon\Carbon::parse($pembayaran->riwayatTransaksi->tanggal_cetak)->format('d M Y') }}).
                        </p>
                    @endif
                    <a href="{{ route('customer.dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
