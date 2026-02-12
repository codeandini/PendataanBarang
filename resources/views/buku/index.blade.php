@extends('layouts.app')

@section('content')
<div class="container">
    <h4>📚 Data Buku Novel</h4>

    <a href="{{ route('buku.pdf') }}" class="btn btn-danger">Export PDF</a>
    <a href="{{ route('buku.excel') }}" class="btn btn-success">Export Excel</a>


    <a href="{{ route('buku.create') }}" class="btn btn-primary mb-3">+ Tambah Buku</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Rak</th> {{-- 🔥 TAMBAHAN --}}
                <th>Genre</th>
                <th>Deskripsi</th>
                <th>Tahun</th>
                <th>Penulis</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($barang as $b)
            <tr>
                <td>
                    @if($b->foto)
                        <img src="{{ asset('storage/'.$b->foto) }}" width="70">
                    @else
                        -
                    @endif
                </td>

                <td>{{ $b->judul }}</td>
                <td>{{ $b->kategori->NamaKategori ?? '-' }}</td>

                {{-- 🔥 DATA RAK --}}
                <td>
                    {{ $b->rak->NamaRak ?? '-' }} <br>
                    <small>{{ $b->rak->Lokasi ?? '' }}</small>
                </td>

                <td>
                    <span class="badge bg-info">{{ $b->genre->nama_genre ?? '-' }}</span>
                </td>
                <td>{{ \Illuminate\Support\Str::limit($b->deskripsi, 50, '...') }}</td>
                <td>{{ $b->tahun_terbit }}</td>
                <td>{{ $b->penulis }}</td>
                <td>{{ $b->stok }}</td>

                <td>
                    <a href="{{ route('buku.edit', $b->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('buku.destroy', $b->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus buku ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="10" class="text-center">Data buku belum tersedia</td> {{-- diubah jadi 10 --}}
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
