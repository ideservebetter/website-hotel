@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-3 d-print-none">
                <a href="{{ route('customer.riwayat.index') }}" class="btn btn-outline-secondary btn-sm">
                    &larr; Kembali ke Riwayat
                </a>
                <button onclick="window.print()" class="btn btn-primary btn-sm">
                    Cetak Bukti Transaksi
                </button>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Bukti Reservasi & Transaksi</h5>
                    <span>#RSV-{{ str_pad($reservasi->id, 5, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-6">
                            <h6 class="text-muted mb-1">Data Pemesan</h6>
                            <p class="mb-0 fw-bold">{{ $reservasi->user->name ?? Auth::user()->name }}</p>
                            <small class="text-muted">{{ $reservasi->user->email ?? Auth::user()->email }}</small>
                        </div>
                        <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                            <h6 class="text-muted mb-1">Tanggal Pemesanan</h6>
                            <p class="mb-0">{{ $reservasi->created_at->format('d M Y, H:i') }} WIB</p>
                            <span class="badge bg-info text-dark">Status: {{ ucfirst($reservasi->status) }}</span>
                        </div>
                    </div>

                    <hr>

                    <h6 class="text-muted mb-2">Rincian Kamar & Menginap</h6>
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th width="35%" class="bg-light">Nomor & Tipe Kamar</th>
                                <td>Kamar {{ $reservasi->kamar->no_kamar ?? '-' }} ({{ $reservasi->kamar->tipe_kamar ?? '-' }})</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Harga per Malam</th>
                                <td>Rp {{ number_format($reservasi->kamar->harga ?? 0, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tanggal Check-in</th>
                                <td>{{ \Carbon\Carbon::parse($reservasi->tanggal_checkin)->format('d F Y') }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tanggal Check-out</th>
                                <td>{{ \Carbon\Carbon::parse($reservasi->tanggal_checkout)->format('d F Y') }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Fasilitas Kamar</th>
                                <td>{{ $reservasi->kamar->fasilitas ?? '-' }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <h6 class="text-muted mb-2 mt-4">Rincian Pembayaran</h6>
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th width="35%" class="bg-light">Metode Pembayaran</th>
                                <td>{{ strtoupper($reservasi->pembayaran->metode ?? '-') }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Status Pembayaran</th>
                                <td>{{ str_replace('_', ' ', ucfirst($reservasi->pembayaran->status_pembayaran ?? 'Belum Bayar')) }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tanggal Bayar</th>
                                <td>
                                    {{ $reservasi->pembayaran && $reservasi->pembayaran->tanggal_bayar
                                        ? \Carbon\Carbon::parse($reservasi->pembayaran->tanggal_bayar)->format('d F Y H:i')
                                        : '-' }}
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Total Tagihan</th>
                                <td class="fw-bold fs-5 text-success">
                                    Rp {{ number_format($reservasi->pembayaran->total_tagihan ?? 0, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer text-muted text-center small">
                    Terima kasih telah melakukan reservasi di Hotel C Family. Simpan bukti ini untuk ditunjukkan saat check-in.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
