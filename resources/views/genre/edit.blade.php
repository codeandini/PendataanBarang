@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Edit Genre Buku</h4>

    <form action="{{ route('genre.update', $genre->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Genre</label>
            <input type="text" name="nama_genre"
                   class="form-control"
                   value="{{ $genre->nama_genre }}"
                   required>
        </div>

        <button class="btn btn-success">Update</button>
        <a href="{{ route('genre.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection
