<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategoris';
    protected $primaryKey = 'KategoriID';
    public $timestamps = true; // karena migration pakai timestamps()

    protected $fillable = [
        'NamaKategori',
        'Deskripsi',
    ];

    public function barangs()
    {
        return $this->hasMany(Barang::class, 'KategoriID', 'KategoriID');
    }

    public function buku()
    {
        return $this->hasMany(Buku::class, 'KategoriID', 'KategoriID');
    }
}