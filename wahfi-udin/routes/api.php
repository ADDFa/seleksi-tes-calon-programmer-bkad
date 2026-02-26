<?php

use Illuminate\Support\Facades\Route;

Route::get('/tes-api', function () {
    return response()->json(['message' => 'API TERBACA!']);
});

use App\Http\Controllers\Api\LaporanApiController;

Route::get('/laporan', [LaporanApiController::class, 'index']);
Route::get('/laporan/{id}', [LaporanApiController::class, 'show']);