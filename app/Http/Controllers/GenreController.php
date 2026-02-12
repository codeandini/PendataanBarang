<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    public function index(Request $request)
    {
        $query = Genre::withCount('buku');

        if ($request->filled('search')) {
            $query->where('nama_genre', 'like', '%' . $request->search . '%');
        }

        $genres = $query->latest()->get();

        return view('genre.index', compact('genres'));
    }

    public function create()
    {
        return view('genre.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_genre' => 'required|unique:genres,nama_genre'
        ]);

        Genre::create([
            'nama_genre' => $request->nama_genre
        ]);

        return redirect()->route('genre.index')
            ->with('success', 'Genre berhasil ditambahkan');
    }

    public function edit($id)
    {
        $genre = Genre::findOrFail($id);
        return view('genre.edit', compact('genre'));
    }

    public function update(Request $request, $id)
    {
        $genre = Genre::findOrFail($id);

        $request->validate([
            'nama_genre' => 'required|unique:genres,nama_genre,' . $id
        ]);

        $genre->update([
            'nama_genre' => $request->nama_genre
        ]);

        return redirect()->route('genre.index')
            ->with('success', 'Genre berhasil diperbarui');
    }

    public function destroy($id)
    {
        $genre = Genre::findOrFail($id);
        $genre->delete();

        return redirect()->route('genre.index')
            ->with('success', 'Genre berhasil dihapus');
    }
}
