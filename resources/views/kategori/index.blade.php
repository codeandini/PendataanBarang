@extends('layouts.app')

@section('content')
<div class="container">
    <h2>🏷️ Data Kategori</h2>

    <form method="GET" class="mb-3">
        <input type="text" name="search" placeholder="Cari judul">
        <button class="btn btn-primary btn-sm">Cari</button>
    </form>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('kategori.create') }}" class="btn btn-primary mb-3">
        + Tambah Kategori
    </a>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kategoris as $kategori)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $kategori->NamaKategori }}</td>
                <td>{{ $kategori->Deskripsi }}</td>
                <td>
                    <a href="{{ route('kategori.edit', $kategori->KategoriID) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('kategori.destroy', $kategori->KategoriID) }}"
                          method="POST"
                          class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin mau hapus kategori ini?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">
                    Data kategori belum tersedia
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
