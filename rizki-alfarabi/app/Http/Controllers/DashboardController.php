<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\KategoriLaporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalLaporan = Laporan::count();

        $totalLaporanBulanIni = Laporan::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        $laporanPerStatus = Laporan::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();

        $laporanTerbaru = Laporan::with(['kategori', 'pelapor'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('dashboard.index', compact(
            'totalLaporan',
            'totalLaporanBulanIni',
            'laporanPerStatus',
            'laporanTerbaru'
        ));
    }
}
