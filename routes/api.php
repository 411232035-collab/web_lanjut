<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AnggotaController;
use App\Http\Controllers\Api\LaporanDriverController;
use App\Http\Controllers\Api\JadwalShiftController;
use App\Http\Controllers\Api\ForumDiskusiController;
use App\Http\Controllers\Api\KomentarForumController;
use App\Http\Controllers\Api\BeritaUpdateController;
use App\Http\Controllers\Api\TransaksiController;
use App\Http\Controllers\Api\SalesMarketingController;

/*
|--------------------------------------------------------------------------
| Driver Gojek Community Project - API Routes
|--------------------------------------------------------------------------
*/

// Public Routes
Route::prefix('v1')->name('api.')->group(function () {
    // Berita & Update (Public)
    Route::get('/berita-update', [BeritaUpdateController::class, 'index']);
    Route::get('/berita-update/{id}', [BeritaUpdateController::class, 'show']);
    Route::get('/berita-update/kategori/{kategori}', [BeritaUpdateController::class, 'byKategori']);

    // Forum Diskusi (Public)
    Route::get('/forum-diskusi', [ForumDiskusiController::class, 'index']);
    Route::get('/forum-diskusi/{id}', [ForumDiskusiController::class, 'show']);
    Route::get('/forum-diskusi/kategori/{kategori}', [ForumDiskusiController::class, 'byKategori']);
    Route::get('/forum-diskusi/{id}/komentar', [KomentarForumController::class, 'byForum']);

    // Protected Routes
    Route::middleware('auth:sanctum')->group(function () {
        // Anggota
        Route::apiResource('anggota', AnggotaController::class);

        // Laporan Driver
        Route::apiResource('laporan-driver', LaporanDriverController::class);
        Route::get('laporan-driver/anggota/{anggota_id}', [LaporanDriverController::class, 'byAnggota']);

        // Jadwal Shift
        Route::apiResource('jadwal-shift', JadwalShiftController::class);
        Route::get('jadwal-shift/anggota/{anggota_id}', [JadwalShiftController::class, 'byAnggota']);

        // Forum Diskusi
        Route::post('/forum-diskusi', [ForumDiskusiController::class, 'store']);
        Route::put('/forum-diskusi/{id}', [ForumDiskusiController::class, 'update']);
        Route::delete('/forum-diskusi/{id}', [ForumDiskusiController::class, 'destroy']);
        Route::post('/forum-diskusi/{id}/like', [ForumDiskusiController::class, 'like']);

        // Komentar Forum
        Route::apiResource('komentar-forum', KomentarForumController::class);
        Route::post('/komentar-forum/{id}/like', [KomentarForumController::class, 'like']);

        // Berita & Update (Admin)
        Route::post('/berita-update', [BeritaUpdateController::class, 'store']);
        Route::put('/berita-update/{id}', [BeritaUpdateController::class, 'update']);
        Route::delete('/berita-update/{id}', [BeritaUpdateController::class, 'destroy']);

        // Transaksi (gabungan semua jenis transaksi)
        Route::apiResource('transaksi', TransaksiController::class);
        Route::get('transaksi/jenis/{jenis}', [TransaksiController::class, 'byJenis']);

        // Sales + Marketing CRUD
        Route::apiResource('sales-marketing', SalesMarketingController::class);
        Route::get('sales-marketing/tipe/{tipe}', [SalesMarketingController::class, 'byTipe']);
    });
});

// Legacy route
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
