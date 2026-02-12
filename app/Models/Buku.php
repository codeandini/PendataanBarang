<?php

namespace App\Models;
use App\Models\Barang;


use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';

    protected $fillable = [
        'judul',
        'KategoriID',
        'genre_id',
        'deskripsi',
        'tahun_terbit',
        'penulis',
        'stok',
        'foto'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'KategoriID');
    }

    public function rak()
    {
        return $this->belongsTo(Barang::class, 'BarangID', 'BarangID');
    }


    public function genre()
    {
        return $this->belongsTo(Genre::class, 'genre_id');
    }

}
