@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Tambah Genre Buku</h4>

    <form action="{{ route('genre.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Genre</label>
            <input type="text" name="nama_genre"
                   class="form-control"
                   placeholder="Contoh: Romance"
                   required>
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('genre.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection
