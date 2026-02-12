@extends('layouts.app')

@section('content')
<div class="container">
    <h4>📦 Data Rak</h4>

    <form method="GET" class="mb-3">
        <input type="text" name="search" placeholder="Cari rak..." class="form-control w-25 d-inline">
        <button class="btn btn-primary btn-sm">Cari</button>
    </form>

    <a href="{{ route('barang.create') }}" class="btn btn-success mb-3">
        + Tambah Rak
    </a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Rak</th>
                <th>Lokasi</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($barangs as $barang)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $barang->NamaRak }}</td>
                <td>{{ $barang->Lokasi }}</td>
                <td>
                    <a href="{{ route('barang.edit', $barang->BarangID) }}" 
                       class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('barang.destroy', $barang->BarangID) }}" 
                          method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus rak ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center">
                    Data rak belum tersedia
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
