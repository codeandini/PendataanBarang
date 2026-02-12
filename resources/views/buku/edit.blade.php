@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-4">Edit Barang</h4>

    @php
        $selectedGenres = $barang->genre_id ? explode(',', $barang->genre_id) : [];
    @endphp

    <form action="{{ route('barang.update', $barang->BarangID) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control"
                   value="{{ $barang->judul }}">
        </div>

        <div class="mb-3">
            <label>Genre</label>
            <select name="genre_id[]" class="form-select" multiple>
                @foreach($genres as $g)
                    <option value="{{ $g->id }}"
                        {{ in_array($g->id, $selectedGenres) ? 'selected' : '' }}>
                        {{ $g->nama_genre }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
