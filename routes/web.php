<?php

use App\Http\Controllers\Admin\DosenController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\MataKuliahController;
use App\Http\Controllers\Admin\SemesterController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Mahasiswa\KrsController;
use App\Http\Controllers\Mahasiswa\AbsensiController as MahasiswaAbsensiController;
use App\Http\Controllers\Dosen\KelasController as DosenKelasController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\ApiDocsController;
use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Pengumuman;
use App\Models\Semester;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check()
    ? redirect()->route('dashboard')
    : redirect()->route('login'));

Route::get('/dokumentasi-api', [ApiDocsController::class, 'index'])->name('api.docs');
Route::get('/api/openapi.json', [ApiDocsController::class, 'openapi'])->name('api.openapi');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Mengarahkan pengguna ke dashboard sesuai perannya
    Route::get('/dashboard', fn () => redirect()->route(auth()->user()->peran . '.dashboard'))
        ->name('dashboard');
});

Route::middleware(['auth', 'peran:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => view('admin.dashboard', [
        'jumlah' => [
            'Mahasiswa'   => Mahasiswa::count(),
            'Dosen'       => Dosen::count(),
            'Mata Kuliah' => MataKuliah::count(),
            'Kelas'       => Kelas::count(),
            'Semester'    => Semester::count(),
            'Pengumuman'  => Pengumuman::umum()->count(),
        ],
    ]))->name('dashboard');

    // CRUD Data Mahasiswa
    Route::post('mahasiswa/{mahasiswa}/reset-password', [MahasiswaController::class, 'resetPassword'])
        ->name('mahasiswa.reset-password');
    Route::resource('mahasiswa', MahasiswaController::class)
        ->except('show')
        ->parameters(['mahasiswa' => 'mahasiswa']);

    // CRUD Data Dosen
    Route::post('dosen/{dosen}/reset-password', [DosenController::class, 'resetPassword'])
        ->name('dosen.reset-password');
    Route::resource('dosen', DosenController::class)
        ->except('show')
        ->parameters(['dosen' => 'dosen']);

    // CRUD Mata Kuliah
    Route::resource('mata-kuliah', MataKuliahController::class)
        ->except('show')
        ->parameters(['mata-kuliah' => 'mata_kuliah']);

    Route::post('semester/{semester}/aktifkan', [SemesterController::class, 'aktifkan'])->name('semester.aktifkan');
    Route::resource('semester', SemesterController::class)->except('show');
    Route::resource('kelas', KelasController::class)->except('show')->parameters(['kelas' => 'kelas']);
    Route::resource('pengumuman', PengumumanController::class)->except('show');
});

Route::middleware(['auth', 'peran:dosen'])->prefix('dosen')->name('dosen.')->group(function () {
    Route::get('/', [App\Http\Controllers\Dosen\DashboardController::class, 'index'])->name('dashboard');
    Route::get('kelas/{kelas}', [DosenKelasController::class, 'show'])->name('kelas.show');
    Route::put('kelas/{kelas}/nilai', [DosenKelasController::class, 'nilai'])->name('kelas.nilai');
    Route::get('kelas/{kelas}/nilai/ekspor', [DosenKelasController::class, 'eksporNilai'])->name('kelas.nilai.ekspor');
    Route::post('kelas/{kelas}/pertemuan', [DosenKelasController::class, 'buatPertemuan'])->name('kelas.pertemuan.store');
    Route::patch('pertemuan/{pertemuan}', [DosenKelasController::class, 'ubahPertemuan'])->name('pertemuan.update');
    Route::put('pertemuan/{pertemuan}/absensi', [DosenKelasController::class, 'statusAbsensi'])->name('pertemuan.absensi.update');
    Route::post('pertemuan/{pertemuan}/tutup', [DosenKelasController::class, 'tutupPertemuan'])->name('pertemuan.tutup');
    Route::post('pertemuan/{pertemuan}/buka', [DosenKelasController::class, 'bukaPertemuan'])->name('pertemuan.buka');
    Route::post('kelas/{kelas}/pengumuman', [DosenKelasController::class, 'pengumuman'])->name('kelas.pengumuman');
});

Route::middleware(['auth', 'peran:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/', [KrsController::class, 'index'])->name('dashboard');
    Route::get('khs/cetak', [KrsController::class, 'cetakKhs'])->name('khs.cetak');
    Route::post('krs', [KrsController::class, 'store'])->name('krs.store');
    Route::delete('krs/{krs}', [KrsController::class, 'destroy'])->name('krs.destroy');
    Route::post('pertemuan/{pertemuan}/absensi', [MahasiswaAbsensiController::class, 'checkIn'])->name('absensi.check-in');
});
