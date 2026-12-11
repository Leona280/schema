<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\MataPelajaranController;
use App\Http\Controllers\Admin\NotifikasiController as AdminNotifikasiController;
use App\Http\Controllers\Admin\RiwayatController;
use App\Http\Controllers\Admin\PengumumanController as AdminPengumumanController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PortalController;
use App\Http\Middleware\PastikanAdmin;
use App\Http\Middleware\PastikanStaf;
use Illuminate\Support\Facades\Route;

// Beranda & pilih peran
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/masuk', [BerandaController::class, 'pilihPeran'])->name('masuk');

// Siswa & orang tua: pilih jurusan -> pilih kelas
Route::prefix('pilih/{peran}')->where(['peran' => 'siswa|ortu'])->group(function () {
    Route::get('/jurusan', [PortalController::class, 'jurusan'])->name('pilih.jurusan');
    Route::get('/jurusan/{jurusan}', [PortalController::class, 'kelas'])->name('pilih.kelas');
});

// Siswa & orang tua: jadwal & pengumuman per kelas (mis. /siswa/X-RPL/jadwal)
Route::prefix('{peran}/{kelas}')
    ->where(['peran' => 'siswa|ortu', 'kelas' => '(?:X|XI|XII)-[A-Za-z]+'])
    ->group(function () {
        Route::get('/jadwal', [PortalController::class, 'jadwal'])->name('portal.jadwal');
        Route::get('/pengumuman', [PortalController::class, 'pengumuman'])->name('portal.pengumuman');
        Route::get('/pengumuman/{pengumuman}', [PortalController::class, 'detail'])->name('portal.detail');
    });

Route::post('/notifikasi/baca', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
Route::post('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'baca'])->name('notifikasi.baca');

// Guru & admin
Route::get('/login', [LoginController::class, 'form'])->name('login');
Route::post('/login', [LoginController::class, 'proses'])->middleware('throttle:6,1')->name('login.proses');
Route::post('/keluar', [LoginController::class, 'keluar'])->name('keluar');

Route::prefix('admin')->name('admin.')->middleware(['auth', PastikanStaf::class])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('pengumuman', AdminPengumumanController::class)->parameters(['pengumuman' => 'pengumuman'])->except('show');
    Route::resource('jadwal', JadwalController::class)->parameters(['jadwal' => 'jadwal'])->except('show');
    Route::resource('mapel', MataPelajaranController::class)->parameters(['mapel' => 'mapel'])->except(['show', 'create']);
    Route::resource('notifikasi', AdminNotifikasiController::class)->parameters(['notifikasi' => 'notifikasi'])->except('show');
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::view('/profil', 'admin.profil.index')->name('profil');

    // Kelola akun hanya untuk admin
    Route::middleware(PastikanAdmin::class)->group(function () {
        Route::resource('guru', GuruController::class)->parameters(['guru' => 'guru'])->except('show');
    });
});
