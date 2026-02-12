<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\BarangCreatedMail;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::query();

        if ($request->filled('search')) {
            $query->where('NamaRak', 'like', '%' . $request->search . '%')
                  ->orWhere('Lokasi', 'like', '%' . $request->search . '%');
        }

        $barangs = $query->latest()->get();

        return view('barang.index', compact('barangs'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'NamaRak'   => 'required',
            'Lokasi'    => 'required',
            'Kapasitas' => 'required|numeric',
        ]);

        $barang = Barang::create($request->all());

        Mail::to(auth()->user()->email)
            ->send(new BarangCreatedMail($barang));

        return redirect()->route('barang.index')
            ->with('success','Rak berhasil ditambahkan & email terkirim');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $kategoris = Kategori::all();
        $genres = Genre::all();

        return view('barang.edit', compact('barang', 'kategoris', 'genres'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'NamaRak'   => 'required',
            'Lokasi'    => 'required',
            'Kapasitas' => 'required|numeric',
        ]);

        $barang = Barang::findOrFail($id);
        $barang->update($request->all());

        return redirect()->route('barang.index')
            ->with('success', 'Data rak berhasil diupdate');
    }

    public function destroy($id)
    {
        Barang::destroy($id);

        return redirect()->route('barang.index')
            ->with('success', 'Data rak berhasil dihapus');
    }
}
