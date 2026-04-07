<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminLaporanController;
use App\Http\Controllers\SiswaAspirasiController;
use App\Http\Controllers\SiswaAuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('siswa.login');
});

Route::get('/login', function () {
    return redirect()->route('siswa.login');
})->name('login');

Route::get('/siswa/login', function () {
    return redirect()->route('siswa.login');
});

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.attempt');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
Route::get('/admin', [AdminLaporanController::class, 'index'])->name('admin.home');
Route::get('/admin/status', [AdminLaporanController::class, 'statusPenyelesaian'])->name('admin.status');
Route::get('/admin/umpan-balik', [AdminLaporanController::class, 'umpanBalik'])->name('admin.umpanbalik');
Route::get('/admin/histori', [AdminLaporanController::class, 'historiAspirasi'])->name('admin.histori');
Route::get('/admin/siswa', [AdminLaporanController::class, 'manajemenSiswa'])->name('admin.siswa');
Route::delete('/admin/siswa/{nis}', [AdminLaporanController::class, 'destroySiswa'])->name('admin.siswa.destroy');
Route::get('/admin/laporan/{id}/edit', [AdminLaporanController::class, 'edit'])->name('admin.laporan.edit');
Route::put('/admin/laporan/{id}', [AdminLaporanController::class, 'update'])->name('admin.laporan.update');

Route::get('/siswa/verifikasi', [SiswaAuthController::class, 'showLogin'])->name('siswa.login');
Route::post('/siswa/verifikasi', [SiswaAuthController::class, 'login'])->name('siswa.login.attempt');
Route::get('/siswa/register', [SiswaAuthController::class, 'showRegister'])->name('siswa.register');
Route::post('/siswa/register', [SiswaAuthController::class, 'register'])->name('siswa.register.store');
Route::post('/siswa/logout', [SiswaAuthController::class, 'logout'])->name('siswa.logout');
Route::get('/siswa/form-aspirasi', [SiswaAspirasiController::class, 'formAspirasi'])->name('siswa.form');
Route::get('/siswa/status', [SiswaAspirasiController::class, 'statusPenyelesaian'])->name('siswa.status');
Route::get('/siswa/histori', [SiswaAspirasiController::class, 'histori'])->name('siswa.histori');
Route::get('/siswa/umpan-balik', [SiswaAspirasiController::class, 'umpanBalik'])->name('siswa.umpanbalik');
Route::get('/siswa/progres', [SiswaAspirasiController::class, 'progresPerbaikan'])->name('siswa.progres');
Route::get('/siswa/aspirasi', [SiswaAspirasiController::class, 'formAspirasi'])->name('aspirasi.index');
Route::post('/siswa/aspirasi', [SiswaAspirasiController::class, 'store'])->name('aspirasi.store');

Route::get('/siswa', [SiswaAspirasiController::class, 'formAspirasi'])->name('siswa.home');
