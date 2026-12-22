@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Manajemen Data Kamar</h2>
            <p class="text-muted mb-0">Kelola data kamar Hotel C Family</p>
        </div>

        <a href="{{ route('staff.kamar.create') }}"
           class="btn btn-primary">
            + Tambah Kamar
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>No. Kamar</th>
                            <th>Tipe Kamar</th>
                            <th>Harga / Malam</th>
                            <th>Fasilitas</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($kamars as $index => $kamar)
                            <tr>
                                <td>{{ $kamars->firstItem() + $index }}</td>
                                <td>{{ $kamar->no_kamar }}</td>
                                <td>{{ $kamar->tipe_kamar }}</td>
                                <td>
                                    Rp {{ number_format($kamar->harga, 0, ',', '.') }}
                                </td>
                                <td>{{ $kamar->fasilitas ?? '-' }}</td>
                                <td>
                                    @if ($kamar->status === 'tersedia')
                                        <span class="badge bg-success">Tersedia</span>
                                    @else
                                        <span class="badge bg-danger">Terisi</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('staff.kamar.edit', $kamar->id) }}"
                                           class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('staff.kamar.destroy', $kamar->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Belum ada data kamar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $kamars->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
