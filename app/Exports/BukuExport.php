<?php

namespace App\Exports;

use App\Models\Buku;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BukuExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Buku::select('judul', 'KategoriID', 'genre_id', 'tahun_terbit', 'penulis', 'stok')->get();
    }

    public function headings(): array
    {
        return [
            'Judul',
            'Kategori ID',
            'Genre ID',
            'Tahun Terbit',
            'Penulis',
            'Stok',
        ];
    }
}