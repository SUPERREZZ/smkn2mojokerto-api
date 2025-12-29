<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\StrukSppPdfController;
use App\Http\Controllers\Api\Admin\UserController as AdminUserController;
use App\Http\Controllers\Api\Guru\JadwalController as GuruJadwalController;
use App\Http\Controllers\Api\Staff\JadwalController as StaffJadwalController;
use App\Http\Controllers\Api\Staff\TagihanController as StaffTagihanController;
use App\Http\Controllers\LaporanSppPdfController;

Route::get('/api/documentation', function () {
    return view('l5-swagger::index');
});

Route::prefix('v1')->group(function () {
    // AUTH
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/logout-all', [AuthController::class, 'logoutAll']);

        // STAFF KEUANGAN
        Route::middleware(['role:staff', 'staff.keuangan'])
            ->prefix('staff')
            ->group(function () {
                Route::get('/tagihan-ringkasan', [StaffTagihanController::class, 'ringkasan']);

                Route::get('/tagihan-per-siswa', [StaffTagihanController::class, 'ringkasanPerSiswa']);

                Route::get('/keuangan/laporan-spp.pdf', [LaporanSppPdfController::class, 'download']);

                Route::post('/siswa/{siswa}/bayar-spp', [StaffTagihanController::class, 'bayarUntukSiswa']);

                Route::get('/pembayaran-spp', [StaffTagihanController::class, 'index']);
                Route::get('/pembayaran-spp/{pembayaran}/struk.pdf', [StaffTagihanController::class, 'strukPdf']); // optional
            });


        Route::middleware(['role:staff', 'staff.akademik'])
            ->prefix('staff/akademik')
            ->group(function () {
                Route::get('/jadwal', [StaffJadwalController::class, 'index']);
                Route::post('/jadwal', [StaffJadwalController::class, 'store']);
                Route::match(['put', 'patch'], '/jadwal/{jadwal}', [StaffJadwalController::class, 'update']);
                Route::delete('/jadwal/{jadwal}', [StaffJadwalController::class, 'destroy']);
            });

        Route::middleware(['role:guru'])
            ->prefix('guru')
            ->group(function () {
                Route::get('/jadwal', [GuruJadwalController::class, 'index']);
                Route::get('/jadwal/hari-ini', [GuruJadwalController::class, 'hariIni']);
            });

        Route::middleware(['role:admin'])
            ->prefix('admin')
            ->group(function () {
                Route::get('/users', [AdminUserController::class, 'index']);
                Route::post('/users', [AdminUserController::class, 'store']);
                Route::match(['put', 'patch'], '/users/{user}', [AdminUserController::class, 'update']);
                Route::post('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus']);
                Route::post('/users/{user}/reset-password', [AdminUserController::class, 'resetPassword']);
            });

        Route::middleware(['role:orang_tua'])
            ->prefix('orang-tua')
            ->group(function () {
                Route::get('/orang-tua/pembayaran-spp/{pembayaran}/struk.pdf', [StrukSppPdfController::class, 'download']);
            });
    });
});
