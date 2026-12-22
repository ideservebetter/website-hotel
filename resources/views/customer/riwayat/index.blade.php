@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1">Riwayat Transaksi & Reservasi</h4>
            <p class="text-muted mb-0">Daftar pemesanan kamar dan status pembayaran Anda.</p>
        </div>
        <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            &larr; Kembali ke Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kamar</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Total Tagihan</th>
                            <th>Status Reservasi</th>
                            <th>Status Bayar</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservasis as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>Kamar {{ $item->kamar->no_kamar ?? '-' }}</strong><br>
                                    <small class="text-muted">{{ $item->kamar->tipe_kamar ?? '-' }}</small>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_checkin)->format('d M Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_checkout)->format('d M Y') }}</td>
                                <td>
                                    @if($item->pembayaran)
                                        Rp {{ number_format($item->pembayaran->total_tagihan, 0, ',', '.') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $badgeReservasi = match($item->status) {
                                            'pending' => 'bg-warning text-dark',
                                            'dikonfirmasi', 'disetujui' => 'bg-success',
                                            'selesai' => 'bg-primary',
                                            'dibatalkan', 'ditolak' => 'bg-danger',
                                            default => 'bg-secondary',
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeReservasi }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $statusBayar = $item->pembayaran->status_pembayaran ?? 'belum_ada';
                                        $badgeBayar = match($statusBayar) {
                                            'lunas', 'berhasil' => 'bg-success',
                                            'belum_bayar' => 'bg-warning text-dark',
                                            'gagal' => 'bg-danger',
                                            default => 'bg-secondary',
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeBayar }}">
                                        {{ str_replace('_', ' ', ucfirst($statusBayar)) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('customer.riwayat.show', $item->id) }}" class="btn btn-sm btn-info text-white">
                                            Detail / Bukti
                                        </a>

                                        @if($item->status === 'pending')
                                            <form action="{{ route('customer.riwayat.cancel', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan reservasi kamar ini?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    Batalkan
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    Belum ada riwayat transaksi atau pemesanan kamar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
