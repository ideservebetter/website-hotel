@extends('layouts.app')

@section('title', 'Dashboard Customer - Hotel C Family')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="fw-bold mb-1">Dashboard Customer</h2>
        <p class="text-muted mb-0">Selamat datang, {{ auth()->user()->name }}. Kelola reservasi dan pembayaran kamar Anda di sini.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('customer.reservasi.index') }}" class="btn btn-outline-primary">
            Daftar Reservasi
        </a>
        <a href="{{ route('customer.reservasi.create') }}" class="btn btn-primary">
            + Buat Reservasi Baru
        </a>
    </div>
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

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Total Reservasi</div>
                <div class="fs-3 fw-bold text-primary">{{ $totalReservasi }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Menunggu Pembayaran</div>
                <div class="fs-3 fw-bold text-warning">{{ $reservasiPending }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Dikonfirmasi</div>
                <div class="fs-3 fw-bold text-success">{{ $reservasiDikonfirmasi }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Kamar Tersedia</div>
                <div class="fs-3 fw-bold text-info">{{ $kamarTersediaCount }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-semibold">Reservasi Terbaru Anda</h5>
        <a href="{{ route('customer.reservasi.index') }}" class="text-decoration-none small">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        @if ($reservasis->isEmpty())
            <div class="text-center py-5 px-3">
                <p class="text-muted mb-3">Anda belum memiliki reservasi kamar.</p>
                <a href="{{ route('customer.reservasi.create') }}" class="btn btn-primary">Pesan Kamar Sekarang</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kamar</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Total Tagihan</th>
                            <th>Status Reservasi</th>
                            <th>Pembayaran</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reservasis->take(5) as $reservasi)
                            <tr>
                                <td>
                                    <div class="fw-semibold">Kamar {{ $reservasi->kamar->no_kamar ?? '-' }}</div>
                                    <small class="text-muted">{{ $reservasi->kamar->tipe_kamar ?? '-' }}</small>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($reservasi->tanggal_checkin)->format('d M Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($reservasi->tanggal_checkout)->format('d M Y') }}</td>
                                <td class="fw-semibold">
                                    Rp {{ number_format($reservasi->pembayaran->total_tagihan ?? 0, 0, ',', '.') }}
                                </td>
                                <td>
                                    @php
                                        $badgeReservasi = match ($reservasi->status) {
                                            'pending' => 'bg-warning text-dark',
                                            'dikonfirmasi' => 'bg-success',
                                            'selesai' => 'bg-secondary',
                                            'dibatalkan' => 'bg-danger',
                                            default => 'bg-light text-dark',
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeReservasi }}">{{ ucfirst($reservasi->status) }}</span>
                                </td>
                                <td>
                                    @if ($reservasi->pembayaran)
                                        @php
                                            $badgeBayar = match ($reservasi->pembayaran->status_pembayaran) {
                                                'belum_bayar' => 'bg-warning text-dark',
                                                'berhasil' => 'bg-success',
                                                'gagal' => 'bg-danger',
                                                default => 'bg-secondary',
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeBayar }}">
                                            {{ str_replace('_', ' ', ucfirst($reservasi->pembayaran->status_pembayaran)) }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @if ($reservasi->pembayaran)
                                        <a href="{{ route('customer.pembayaran.show', $reservasi->pembayaran->id) }}"
                                           class="btn btn-sm {{ $reservasi->pembayaran->status_pembayaran === 'belum_bayar' ? 'btn-primary' : 'btn-outline-secondary' }}">
                                            {{ $reservasi->pembayaran->status_pembayaran === 'belum_bayar' ? 'Bayar Sekarang' : 'Detail Pembayaran' }}
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
