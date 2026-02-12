@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-4">Edit Rak</h4>

    <form action="{{ route('barang.update', $barang->BarangID) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Rak</label>
            <input type="text" 
                   name="NamaRak" 
                   class="form-control"
                   value="{{ old('NamaRak', $barang->NamaRak) }}" 
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Lokasi</label>
            <input type="text" 
                   name="Lokasi" 
                   class="form-control"
                   value="{{ old('Lokasi', $barang->Lokasi) }}" 
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kapasitas</label>
            <input type="number" 
                   name="Kapasitas" 
                   class="form-control"
                   value="{{ old('Kapasitas', $barang->Kapasitas) }}" 
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="Keterangan" 
                      class="form-control">{{ old('Keterangan', $barang->Keterangan) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
