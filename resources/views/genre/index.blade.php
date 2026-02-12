@extends('layouts.app')

@section('content')
<div class="container">
    <h4> 🗂️Data Genre Buku Novel</h4>

    <form method="GET" class="mb-3">
        <input type="text" name="search" placeholder="Cari judul">
        <button class="btn btn-primary btn-sm">Cari</button>
    </form>

    <a href="{{ route('genre.create') }}" class="btn btn-primary mb-3">
        + Tambah Genre
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th width="60">No</th>
                <th>Nama Genre</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($genres as $g)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $g->nama_genre }}</td>
                <td>
                    <a href="{{ route('genre.edit', $g->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('genre.destroy', $g->id) }}"
                          method="POST"
                          class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Hapus genre ini?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center">
                    Data genre belum tersedia
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
