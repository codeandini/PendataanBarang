@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4"> Tambah Kategori</h2>

    <form action="{{ route('kategori.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Kategori</label>
            <input type="text"
                   name="NamaKategori"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="Deskripsi"
                      class="form-control"
                      rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
             Simpan
        </button>

        <a href="{{ route('kategori.index') }}"
           class="btn btn-secondary ms-2">
             Kembali
        </a>
    </form>
</div>
@endsection
