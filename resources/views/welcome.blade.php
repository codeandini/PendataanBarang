@extends('layouts.app')

@section('content')
<div class="container text-center mt-5">
    <h1>Sistem Pendataan Barang & Buku Novel</h1>
    <p class="lead">
        Aplikasi untuk mengelola buku, rak penyimpanan,
        kategori, laporan, dan monitoring stok secara digital.
    </p>

    <hr>

    <div class="row mt-4">
        <div class="col-md-4">
            <h4>📚 Manajemen Buku</h4>
            <p>CRUD buku lengkap dengan kategori & rak</p>
        </div>
        <div class="col-md-4">
            <h4>📊 Dashboard Statistik</h4>
            <p>Grafik & monitoring data</p>
        </div>
        <div class="col-md-4">
            <h4>📄 Export Laporan</h4>
            <p>PDF & Excel khusus data buku</p>
        </div>
    </div>

    <div class="d-flex justify-content-center gap-2 mt-3">
        <a href="{{ route('login') }}" class="btn btn-primary">
            Login Admin
        </a>

        <a href="{{ route('admin.register') }}" class="btn btn-outline-secondary">
            Register Admin
        </a>
    </div>
</div>
@endsection
