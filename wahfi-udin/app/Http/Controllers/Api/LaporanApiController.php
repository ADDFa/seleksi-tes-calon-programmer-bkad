<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LaporanDetailResource;
use App\Models\Laporan;

class LaporanApiController extends Controller
{
    // index method kamu (kalau ada, biarkan)

    public function show($id)
    {
        $laporan = Laporan::with([
            'kategori',
            'pelapor',
            'tanggapan.petugas'   // pastikan relasi ini sudah benar di model Tanggapan
        ])->findOrFail($id);

        return new LaporanDetailResource($laporan);
    }
}