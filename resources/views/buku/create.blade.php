@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-4">Tambah Buku Novel</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Foto Buku</label>
            <input type="file" name="foto" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Judul Buku</label>
            <input type="text" name="judul" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="KategoriID" class="form-select" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $k)
                    <option value="{{ $k->KategoriID }}">{{ $k->NamaKategori }}</option>
                @endforeach
            </select>
        </div>

        {{-- 🔥 RAK PENYIMPANAN --}}
        <div class="mb-3">
            <label class="form-label">Rak Penyimpanan</label>
            <select name="BarangID" class="form-select" required>
                <option value="">-- Pilih Rak --</option>
                @foreach($raks as $r)
                    <option value="{{ $r->BarangID }}">
                        {{ $r->NamaRak }} - {{ $r->Lokasi }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Genre</label>
            <select name="genre_id" class="form-select" required>
                <option value="">-- Pilih Genre --</option>
                @foreach($genres as $g)
                    <option value="{{ $g->id }}">{{ $g->nama_genre }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Tahun Terbit</label>
            <input type="number" name="tahun_terbit" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Penulis</label>
            <input type="text" name="penulis" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stok</label>
            <input type="number" name="stok" class="form-control" required>
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
