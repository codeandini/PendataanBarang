@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html>
<head>
    <title>Edit Kategori</title>
</head>
<body>
    <h2>Edit Data Kategori</h2>
    <form action="{{ route('kategori.update', $kategori->KategoriID) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label>Nama Kategori</label><br> 
            <input type="text" name="NamaKategori"
                   value="{{ $kategori->NamaKategori }}">
        </div>
        <div>
            <label>Deskripsi</label><br>
            <textarea name="Deskripsi">{{ $kategori->Deskripsi }}</textarea>
        </div>
        <button type="submit">Update</button>
        <a href="{{ route('kategori.index') }}">Kembali</a>
    </form>
</body>
</html>
@endsection