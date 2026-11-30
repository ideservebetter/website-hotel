@extends('layouts.app')
@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4>Dashboard {{ ucfirst(Auth::user()->role) }}</h4>
        <p class="text-muted">Kerangka siap. Silakan tambahkan menu dan fitur sesuai pembagian tugas.</p>
    </div>
</div>
@endsection
