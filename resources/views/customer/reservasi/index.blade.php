@extends('layouts.app')

@section('title', 'Daftar Reservasi Saya - Hotel C Family')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="fw-bold mb-1">Daftar Reservasi Saya</h2>
        <p class="text-muted mb-0">Pantau status pemesanan kamar dan tagihan pembayaran Anda.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-secondary">
            Kembali ke Dashboard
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

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        @if ($reservasis->isEmpty())
            <div class="text-center py-5 px-3">
                <p class="text-muted mb-3">Belum ada data reservasi.</p>
                <a href="{{ route('customer.reservasi.create') }}" class="btn btn-primary">Buat Reservasi Pertama</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Kamar</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Total Tagihan</th>
                            <th>Status Reservasi</th>
                            <th>Status Pembayaran</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reservasis as $index => $reservasi)
                            <tr>
                                <td>{{ $reservasis->firstItem() + $index }}</td>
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
                                            {{ $reservasi->pembayaran->status_pembayaran === 'belum_bayar' ? 'Bayar Sekarang' : 'Lihat Detail' }}
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($reservasis->hasPages())
                <div class="p-3 border-top">
                    {{ $reservasis->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
