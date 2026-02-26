<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\KategoriLaporan;
use App\Models\Pelapor;
use App\Http\Requests\LaporanRequest;
use App\Http\Resources\LaporanResource;
use App\Http\Resources\LaporanDetailResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Laporan::with(['kategori', 'pelapor'])
            ->orderBy('created_at', 'desc');

        if ($request->has('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $laporans = $query->paginate(15);

        if ($request->wantsJson()) {
            return LaporanResource::collection($laporans);
        }

        $kategoris = KategoriLaporan::all();
        return view('laporans.index', compact('laporans', 'kategoris'));
    }

    public function show(Laporan $laporan)
    {
        $laporan->load(['kategori', 'pelapor', 'tanggapans.user']);

        if (request()->wantsJson()) {
            return new LaporanDetailResource($laporan);
        }

        return view('laporans.show', compact('laporan'));
    }

    public function create()
    {
        $this->authorize('create', Laporan::class);

        $kategoris = KategoriLaporan::all();
        $pelapors = Pelapor::all();

        return view('laporans.create', compact('kategoris', 'pelapors'));
    }

    public function store(LaporanRequest $request)
    {
        $this->authorize('create', Laporan::class);

        Laporan::create($request->validated());

        return redirect()->route('laporans.index')
            ->with('success', 'Laporan berhasil ditambahkan.');
    }

    public function edit(Laporan $laporan)
    {
        $this->authorize('update', $laporan);

        $kategoris = KategoriLaporan::all();
        $pelapors = Pelapor::all();

        return view('laporans.edit', compact('laporan', 'kategoris', 'pelapors'));
    }

    public function update(LaporanRequest $request, Laporan $laporan)
    {
        $this->authorize('update', $laporan);

        $laporan->update($request->validated());

        return redirect()->route('laporans.index')
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(Laporan $laporan)
    {
        $this->authorize('delete', $laporan);

        $laporan->delete();

        return redirect()->route('laporans.index')
            ->with('success', 'Laporan berhasil dihapus.');
    }
}
