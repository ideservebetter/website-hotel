@extends('layouts.app')

@section('title', 'Buat Reservasi Kamar - Hotel C Family')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Form Reservasi Kamar</h2>
                <p class="text-muted mb-0">Pilih kamar tersedia dan tentukan tanggal menginap Anda.</p>
            </div>
            <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-secondary">
                Kembali
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Terjadi kesalahan pada input Anda:</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($kamars->isEmpty())
            <div class="alert alert-warning">
                Maaf, saat ini belum ada kamar yang berstatus <strong>tersedia</strong>. Silakan cek kembali nanti.
            </div>
        @else
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('customer.reservasi.store') }}" method="POST" id="form-reservasi">
                        @csrf

                        <div class="mb-3">
                            <label for="kamar_id" class="form-label fw-semibold">Pilih Kamar Tersedia</label>
                            <select name="kamar_id"
                                    id="kamar_id"
                                    class="form-select @error('kamar_id') is-invalid @enderror"
                                    required>
                                <option value="">-- Pilih Kamar --</option>
                                @foreach ($kamars as $kamar)
                                    <option value="{{ $kamar->id }}"
                                            data-harga="{{ $kamar->harga }}"
                                            data-fasilitas="{{ $kamar->fasilitas }}"
                                            {{ (string) old('kamar_id', $selectedKamarId) === (string) $kamar->id ? 'selected' : '' }}>
                                        Kamar {{ $kamar->no_kamar }} - {{ $kamar->tipe_kamar }} (Rp {{ number_format($kamar->harga, 0, ',', '.') }} / malam)
                                    </option>
                                @endforeach
                            </select>
                            @error('kamar_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text" id="info-fasilitas"></div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="tanggal_checkin" class="form-label fw-semibold">Tanggal Check-in</label>
                                <input type="date"
                                       name="tanggal_checkin"
                                       id="tanggal_checkin"
                                       value="{{ old('tanggal_checkin', date('Y-m-d')) }}"
                                       min="{{ date('Y-m-d') }}"
                                       class="form-control @error('tanggal_checkin') is-invalid @enderror"
                                       required>
                                @error('tanggal_checkin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="tanggal_checkout" class="form-label fw-semibold">Tanggal Check-out</label>
                                <input type="date"
                                       name="tanggal_checkout"
                                       id="tanggal_checkout"
                                       value="{{ old('tanggal_checkout', date('Y-m-d', strtotime('+1 day'))) }}"
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                       class="form-control @error('tanggal_checkout') is-invalid @enderror"
                                       required>
                                @error('tanggal_checkout')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="card bg-light border-0 mb-4">
                            <div class="card-body">
                                <h6 class="fw-bold mb-2">Estimasi Biaya Menginap</h6>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Durasi Menginap</span>
                                    <span class="fw-semibold" id="estimasi-malam">- malam</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Harga per Malam</span>
                                    <span class="fw-semibold" id="estimasi-harga">Rp 0</span>
                                </div>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between">
                                    <span class="fw-bold">Total Tagihan</span>
                                    <span class="fw-bold text-primary fs-5" id="estimasi-total">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('customer.reservasi.index') }}" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary px-4">
                                Lanjut ke Pembayaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const kamarSelect = document.getElementById('kamar_id');
    const checkinInput = document.getElementById('tanggal_checkin');
    const checkoutInput = document.getElementById('tanggal_checkout');
    const infoFasilitas = document.getElementById('info-fasilitas');
    const estimasiMalam = document.getElementById('estimasi-malam');
    const estimasiHarga = document.getElementById('estimasi-harga');
    const estimasiTotal = document.getElementById('estimasi-total');

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
    }

    function updateEstimasi() {
        const selectedOption = kamarSelect.options[kamarSelect.selectedIndex];
        const harga = selectedOption ? parseFloat(selectedOption.dataset.harga || 0) : 0;
        const fasilitas = selectedOption ? (selectedOption.dataset.fasilitas || '') : '';

        infoFasilitas.textContent = fasilitas ? 'Fasilitas: ' + fasilitas : '';
        estimasiHarga.textContent = formatRupiah(harga);

        if (checkinInput.value && checkoutInput.value) {
            const start = new Date(checkinInput.value);
            const end = new Date(checkoutInput.value);
            const diffDays = Math.round((end - start) / (1000 * 60 * 60 * 24));

            if (diffDays > 0) {
                estimasiMalam.textContent = diffDays + ' malam';
                estimasiTotal.textContent = formatRupiah(diffDays * harga);
                return;
            }
        }

        estimasiMalam.textContent = '- malam';
        estimasiTotal.textContent = 'Rp 0';
    }

    kamarSelect?.addEventListener('change', updateEstimasi);
    checkinInput?.addEventListener('change', updateEstimasi);
    checkoutInput?.addEventListener('change', updateEstimasi);
    updateEstimasi();
});
</script>
@endsection
