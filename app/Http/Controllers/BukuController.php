<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Genre;
use App\Models\Buku;
use Illuminate\Support\Facades\Storage;
use PDF;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BukuExport;

class BukuController extends Controller
{
    public function index()
    {
        $barang = Buku::with(['kategori','rak','genre'])->latest()->get();

        return view('buku.index', compact('barang'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        $genres    = Genre::all();
        $raks      = Barang::all(); // 🔥 ini yang kurang

        return view('buku.create', compact(
            'kategoris',
            'genres',
            'raks'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'KategoriID' => 'required',
            'genre_id' => 'required',
            'tahun_terbit' => 'required',
            'penulis' => 'required',
            'stok' => 'required'
        ]);

        $data = $request->all();

        // ubah array genre jadi string
        $data['genre_id'] = implode(',', $request->genre_id);

        // upload foto
        if($request->hasFile('foto')){
            $data['foto'] = $request->file('foto')->store('buku', 'public');
        }

        Buku::create($data);

        return redirect()->route('buku.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $genres = Genre::all();

        return view('Barang.edit', compact('barang','genres'));
    }       

    public function update(Request $request, $id)
    {
        $barang = Buku::findOrFail($id);

        $request->validate([
            'judul' => 'required',
            'KategoriID' => 'required',
            'genre_id' => 'required',
            'tahun_terbit' => 'required',
            'penulis' => 'required',
            'stok' => 'required'
        ]);

        $data = $request->all();

        // ubah array genre jadi string
        $data['genre_id'] = implode(',', $request->genre_id);

        // upload foto baru
        if($request->hasFile('foto')){
            $data['foto'] = $request->file('foto')->store('buku', 'public');
        }

        $barang->update($data);

        return redirect()->route('buku.index')
            ->with('success', 'Data berhasil diupdate');
    }


    public function destroy($id)
    {
        $barang = Buku::findOrFail($id);

        if ($barang->foto) {
            Storage::disk('public')->delete($barang->foto);
        }

        $barang->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil dihapus');
    }

public function exportPdf()
{
    $buku = Buku::all();

    $pdf = Pdf::loadView('buku.export_pdf', compact('buku'));
    return $pdf->download('data-buku.pdf');
}

    public function exportExcel()
    {
        return Excel::download(new BukuExport, 'laporan_buku.xlsx');
    }

}