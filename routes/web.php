<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// Redirect /home ke /dashboard setelah login
Route::get('/home', function () {
    return redirect('/dashboard');
})->middleware('auth');

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index']);

    // Data Warga
    Route::get('/warga', [App\Http\Controllers\WargaController::class, 'index']);
    Route::get('/warga/create', [App\Http\Controllers\WargaController::class, 'create']);
    Route::post('/warga', [App\Http\Controllers\WargaController::class, 'store']);
    Route::get('/warga/{id}/edit', [App\Http\Controllers\WargaController::class, 'edit']);
    Route::put('/warga/{id}', [App\Http\Controllers\WargaController::class, 'update']);
    Route::delete('/warga/{id}', [App\Http\Controllers\WargaController::class, 'destroy']);

    // Jenis Iuran
    Route::get('/jenis-iuran', [App\Http\Controllers\JenisIuranController::class, 'index']);
    Route::get('/jenis-iuran/create', [App\Http\Controllers\JenisIuranController::class, 'create']);
    Route::post('/jenis-iuran', [App\Http\Controllers\JenisIuranController::class, 'store']);
    Route::get('/jenis-iuran/{id}/edit', [App\Http\Controllers\JenisIuranController::class, 'edit']);
    Route::put('/jenis-iuran/{id}', [App\Http\Controllers\JenisIuranController::class, 'update']);
    Route::delete('/jenis-iuran/{id}', [App\Http\Controllers\JenisIuranController::class, 'destroy']);

    // Pembayaran
    Route::get('/pembayaran', [App\Http\Controllers\PembayaranController::class, 'index']);
    Route::get('/pembayaran/create', [App\Http\Controllers\PembayaranController::class, 'create']);
    Route::post('/pembayaran', [App\Http\Controllers\PembayaranController::class, 'store']);
    Route::get('/pembayaran/{id}/edit', [App\Http\Controllers\PembayaranController::class, 'edit']);
    Route::put('/pembayaran/{id}', [App\Http\Controllers\PembayaranController::class, 'update']);
    Route::delete('/pembayaran/{id}', [App\Http\Controllers\PembayaranController::class, 'destroy']);

    // Laporan
    Route::get('/laporan', [App\Http\Controllers\LaporanController::class, 'index']);
});