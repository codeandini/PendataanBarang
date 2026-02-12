<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $query = Kategori::query();

        if ($request->filled('search')) {
            $query->where('NamaKategori', 'like', '%' . $request->search . '%');
        }

        $kategoris = $query->latest()->get();

        return view('kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'NamaKategori' => 'required',
            'Deskripsi'    => 'required',
        ]);

        Kategori::create($request->all());

        return redirect()->route('kategori.index')
            ->with('success', 'Data Kategori berhasil disimpan');
    }

    public function edit($KategoriID)
    {
        $kategori = Kategori::findOrFail($KategoriID);
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $KategoriID)
    {
        $request->validate([
            'NamaKategori' => 'required',
            'Deskripsi'    => 'required',
        ]);

        $kategori = Kategori::findOrFail($KategoriID);
        $kategori->update($request->all());

        return redirect()->route('kategori.index')
            ->with('success', 'Data Kategori berhasil diperbarui');
    }

    public function destroy($KategoriID)
    {
        $kategori = Kategori::findOrFail($KategoriID);
        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Data Kategori berhasil dihapus');
    }
}
