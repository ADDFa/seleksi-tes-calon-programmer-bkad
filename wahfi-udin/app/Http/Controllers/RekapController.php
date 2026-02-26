<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RekapController extends Controller
{
    public function index(): View
{
    $rekap = DB::table('view_rekap_laporan_bulanan')->get();

    return view('rekap.index', compact('rekap'));
}
}