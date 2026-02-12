<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Barang;
use App\Models\Kategori;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();
        $totalRak = Barang::count();
        $totalKategori = Kategori::count();

        $kategoriData = Kategori::withCount('buku')->get();

        return view('dashboard', compact(
            'totalBuku',
            'totalRak',
            'totalKategori',
            'kategoriData'
        ));
    }
}