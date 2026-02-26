<?php

namespace App\Http\Controllers;

use App\Models\KategoriLaporan;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = KategoriLaporan::withCount('laporans')
            ->orderBy('nama_kategori')
            ->paginate(10);

        return view('kategoris.index', compact('kategoris'));
    }

    public function create()
    {
        return view('kategoris.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|unique:kategori_laporans|max:100',
            'deskripsi' => 'nullable|string'
        ]);

        KategoriLaporan::create($request->all());

        return redirect()->route('kategoris.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(KategoriLaporan $kategori)
    {
        return view('kategoris.edit', compact('kategori'));
    }

    public function update(Request $request, KategoriLaporan $kategori)
    {
        $request->validate([
            'nama_kategori' => 'required|max:100|unique:kategori_laporans,nama_kategori,' . $kategori->id,
            'deskripsi' => 'nullable|string'
        ]);

        $kategori->update($request->all());

        return redirect()->route('kategoris.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(KategoriLaporan $kategori)
    {
        // Cek apakah kategori masih memiliki laporan
        if ($kategori->laporans()->count() > 0) {
            return redirect()->route('kategoris.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki laporan.');
        }

        $kategori->delete();

        return redirect()->route('kategoris.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
