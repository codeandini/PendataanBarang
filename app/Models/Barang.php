<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $primaryKey = 'BarangID';

    protected $fillable = [
        'NamaRak',
        'Lokasi',
        'Kapasitas',
        'Keterangan'
    ];

    public function buku()
    {
        return $this->hasMany(Buku::class, 'BarangID', 'BarangID');
    }

}