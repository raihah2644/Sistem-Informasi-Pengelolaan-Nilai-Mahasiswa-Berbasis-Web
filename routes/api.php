<?php

use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\KrsController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('api.login');

Route::middleware('auth:sanctum')->group(function () {
    Route::delete('logout', [AuthController::class, 'logout'])->name('api.logout');
    Route::get('me', [DashboardController::class, 'me'])->name('api.me');
    Route::get('admin/dashboard', [DashboardController::class, 'admin'])->middleware('peran:admin')->name('api.admin.dashboard');
    Route::get('dosen/dashboard', [DashboardController::class, 'dosen'])->middleware('peran:dosen')->name('api.dosen.dashboard');
    Route::get('mahasiswa/dashboard', [DashboardController::class, 'mahasiswa'])->middleware('peran:mahasiswa')->name('api.mahasiswa.dashboard');
    Route::post('mahasiswa/krs', [KrsController::class, 'store'])->middleware('peran:mahasiswa')->name('api.mahasiswa.krs.store');
    Route::delete('mahasiswa/krs/{krs}', [KrsController::class, 'destroy'])->middleware('peran:mahasiswa')->name('api.mahasiswa.krs.destroy');
    Route::post('mahasiswa/pertemuan/{pertemuan}/absensi', [KrsController::class, 'checkIn'])->middleware('peran:mahasiswa')->name('api.mahasiswa.absensi.check-in');
});
