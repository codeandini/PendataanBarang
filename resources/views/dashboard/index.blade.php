@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">

    <!-- JUDUL -->
    <h2 class="fw-bold mb-2">📊 Dashboard</h2>
    <p class="text-muted mb-4">Selamat datang, login berhasil 🎉</p>

    <!-- MASTER DATA -->
    <div class="row g-4">

        <div class="col-md-3">
            <a href="{{ route('kategori.index') }}" class="text-decoration-none">
                <div class="circle-card bg-primary">
                    <i class="bi bi-tags"></i>
                    <span>Kategori</span>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="{{ route('barang.index') }}" class="text-decoration-none">
                <div class="circle-card bg-success">
                    <i class="bi bi-box-seam"></i>
                    <span>Barang</span>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="{{ route('genre.index') }}" class="text-decoration-none">
                <div class="circle-card bg-warning">
                    <i class="bi bi-bookmarks"></i>
                    <span>Genre</span>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="{{ route('buku.index') }}" class="text-decoration-none">
                <div class="circle-card bg-danger">
                    <i class="bi bi-book"></i>
                    <span>Buku</span>
                </div>
            </a>
        </div>

    </div>
</div>
@endsection
