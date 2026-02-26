<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriLaporan;
use Illuminate\Http\Request;

class KategoriLaporanController extends Controller
{
    public function index()
    {
        $kategoris = KategoriLaporan::latest()->get();
        return view('admin.kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_laporan,nama_kategori',
            'deskripsi'     => 'nullable|string|max:500',
        ]);

        KategoriLaporan::create($validated);

        return redirect()->route('admin.kategori-laporan.index')
            ->with('success', 'Kategori laporan berhasil ditambahkan!');
    }

    public function edit(KategoriLaporan $kategoriLaporan)
    {
        return view('admin.kategori.edit', compact('kategoriLaporan'));
    }

    public function update(Request $request, KategoriLaporan $kategoriLaporan)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_laporan,nama_kategori,' . $kategoriLaporan->id,
            'deskripsi'     => 'nullable|string|max:500',
        ]);

        $kategoriLaporan->update($validated);

        return redirect()->route('admin.kategori-laporan.index')
            ->with('success', 'Kategori laporan berhasil diperbarui!');
    }

    public function destroy(KategoriLaporan $kategoriLaporan)
    {
        $kategoriLaporan->delete();

        return redirect()->route('admin.kategori-laporan.index')
            ->with('success', 'Kategori laporan berhasil dihapus!');
    }
}