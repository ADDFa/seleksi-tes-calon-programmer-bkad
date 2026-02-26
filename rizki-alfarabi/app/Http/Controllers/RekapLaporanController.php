<?php

namespace App\Http\Controllers;

use App\Models\KategoriLaporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RekapLaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('view_rekap_laporan_bulanan');

        if ($request->filled('bulan')) {
            $query->where('bulan', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        $rekap = $query->paginate(12);

        $kategoris = KategoriLaporan::withCount(['laporans' => function ($query) use ($request) {
            if ($request->filled('bulan') && $request->filled('tahun')) {
                $query->whereMonth('created_at', $request->bulan)
                    ->whereYear('created_at', $request->tahun);
            }
        }])->get();

        $tahunTersedia = DB::table('laporans')
            ->select(DB::raw('YEAR(created_at) as tahun'))
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->get();

        return view('rekap.index', compact('rekap', 'kategoris', 'tahunTersedia'));
    }
}
