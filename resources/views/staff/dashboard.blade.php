@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold">
            Dashboard {{ ucfirst(Auth::user()->role) }}
        </h2>
        <p class="text-muted">
            Selamat datang di halaman pengelolaan kamar Hotel C Family.
        </p>
    </div>

    <div class="row g-4 mb-4">

        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">
                    <h6 class="text-muted">Kamar Tersedia</h6>
                    <h2 class="fw-bold text-success">
                        {{ $totalTersedia }}
                    </h2>
                    <p class="mb-0 text-muted">
                        Jumlah kamar yang siap digunakan.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">
                    <h6 class="text-muted">Kamar Terisi</h6>
                    <h2 class="fw-bold text-danger">
                        {{ $totalTerisi }}
                    </h2>
                    <p class="mb-0 text-muted">
                        Jumlah kamar yang sedang digunakan.
                    </p>
                </div>
            </div>
        </div>

    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h5 class="fw-bold">Manajemen Kamar</h5>
            <p class="text-muted">
                Kelola data kamar mulai dari menambah,
                mengubah, melihat, hingga menghapus data kamar.
            </p>

            <a href="{{ route('staff.kamar.index') }}"
               class="btn btn-primary">
                Kelola Data Kamar
            </a>
        </div>
    </div>

</div>
@endsection
