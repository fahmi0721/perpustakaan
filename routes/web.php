<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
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


Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');


/**
  * Route DASHBOARD
*/
use App\Http\Controllers\DashboardController;
Route::group(['middleware' => ['auth']], function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/load', [DashboardController::class, 'load'])->name('dashboard.katalog_buku.load');
    Route::get('/katalog-buku/{id}', [DashboardController::class, 'show'])->name('dashboard.katalog_buku.show');
});

/**
  * Route Pinjaman
*/

use App\Http\Controllers\PinjamanController;
Route::group(['middleware' => ['auth']], function () {
    Route::get('/pinjaman-admin', [PinjamanController::class, 'index'])->name('pinjaman-admin');
    Route::get('/pinjaman-admin/edit', [PinjamanController::class, 'edit'])->name('pinjaman-admin.edit');
    Route::get('/pinjaman-siswa', [PinjamanController::class, 'siswa'])->name('pinjaman-siswa');
    Route::post('/pinjaman-siswa/save', [PinjamanController::class, 'store'])->name('pinjaman.save');
    Route::post('/pinjaman-admin/{id}/pengembalian', [PinjamanController::class, 'pengembalian'])
    ->name('pinjaman-admin.pengembalian');
    Route::put('/pinjaman-admin/update/{id}', [PinjamanController::class, 'update'])->name('pinjaman-admin.update');
    Route::delete('/pinjaman-siswa/delete/{id}', [PinjamanController::class, 'destroy'])->name('pinjaman-siswa.delete');
    Route::delete('/pinjaman-admin/delete/{id}', [PinjamanController::class, 'destroy'])->name('pinjaman-admin.delete');
    Route::post('/pinjaman-admin/approve/{id}', [PinjamanController::class, 'approve'])->name('pinjaman-admin.approve');
    Route::post('/pinjaman-admin/unapprove/{id}', [PinjamanController::class, 'unapprove'])->name('pinjaman-admin.unapprove');
});


/**
  * Route PENGATURAN
*/
use App\Http\Controllers\PengaturaController;
Route::group(['middleware' => ['auth']], function () {
    Route::get('/pengaturan', [PengaturaController::class, 'index'])->name('pengaturan');
    Route::post('/pengaturan/save', [PengaturaController::class, 'store'])->name('pengaturan.save');
});

/**
  * Route Denda Pinjaman
*/
use App\Http\Controllers\PelunasanDendaController;
Route::group(['middleware' => ['auth']], function () {
    Route::get('/denda-pinjaman/', [PelunasanDendaController::class, 'index'])->name('denda-pinjaman');
    Route::get('/denda-pinjaman-siswa/', [PelunasanDendaController::class, 'siswa'])->name('denda-pinjaman-siswa');
    Route::post('/denda-pinjaman/save', [PelunasanDendaController::class, 'store'])->name('denda.pinjaman.save');
    Route::delete('/denda-pinjaman/delete/{id}', [PelunasanDendaController::class, 'destroy'])->name('denda-pinjaman.delete');
});


/**
  * Route Kategori Buku
*/
use App\Http\Controllers\KategoriBukuController;
Route::group(['middleware' => ['auth']], function () {
    Route::get('/kategori_buku', [KategoriBukuController::class, 'index'])->name('kategori_buku');
    Route::get('/kategori_buku/create', [KategoriBukuController::class, 'create'])->name('kategori_buku.create');
    Route::get('/kategori_buku/edit', [KategoriBukuController::class, 'edit'])->name('kategori_buku.edit');
    Route::post('/kategori_buku/save', [KategoriBukuController::class, 'store'])->name('kategori_buku.save');
    Route::put('/kategori_buku/update/{id}', [KategoriBukuController::class, 'update'])->name('kategori_buku.update');
    Route::delete('/kategori_buku/delete/{id}', [KategoriBukuController::class, 'destroy'])->name('kategori_buku.delete');
});

/**
  * Route Kelas
*/
use App\Http\Controllers\KelasController;
Route::group(['middleware' => ['auth']], function () {
    Route::get('/kelas', [KelasController::class, 'index'])->name('kelas');
    Route::get('/kelas/create', [KelasController::class, 'create'])->name('kelas.create');
    Route::get('/kelas/edit', [KelasController::class, 'edit'])->name('kelas.edit');
    Route::post('/kelas/save', [KelasController::class, 'store'])->name('kelas.save');
    Route::put('/kelas/update/{id}', [KelasController::class, 'update'])->name('kelas.update');
    Route::delete('/kelas/delete/{id}', [KelasController::class, 'destroy'])->name('kelas.delete');
});


/**
  * Route Mata Pelajaran
*/
use App\Http\Controllers\MataPelajaranController;
Route::group(['middleware' => ['auth']], function () {
    Route::get('/mapel', [MataPelajaranController::class, 'index'])->name('mapel');
    Route::get('/mapel/create', [MataPelajaranController::class, 'create'])->name('mapel.create');
    Route::get('/mapel/edit', [MataPelajaranController::class, 'edit'])->name('mapel.edit');
    Route::post('/mapel/save', [MataPelajaranController::class, 'store'])->name('mapel.save');
    Route::put('/mapel/update/{id}', [MataPelajaranController::class, 'update'])->name('mapel.update');
    Route::delete('/mapel/delete/{id}', [MataPelajaranController::class, 'destroy'])->name('mapel.delete');
});

/**
  * Route Rak
*/
use App\Http\Controllers\RakController;
Route::group(['middleware' => ['auth']], function () {
    Route::get('/rak', [RakController::class, 'index'])->name('rak');
    Route::get('/rak/create', [RakController::class, 'create'])->name('rak.create');
    Route::get('/rak/edit', [RakController::class, 'edit'])->name('rak.edit');
    Route::post('/rak/save', [RakController::class, 'store'])->name('rak.save');
    Route::put('/rak/update/{id}', [RakController::class, 'update'])->name('rak.update');
    Route::delete('/rak/delete/{id}', [RakController::class, 'destroy'])->name('rak.delete');
});

/**
  * Pegawai
*/
use App\Http\Controllers\PegawaiController;
Route::group(['middleware' => ['auth']], function () {
    Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai');
    Route::get('/pegawai/create', [PegawaiController::class, 'create'])->name('pegawai.create');
    Route::get('/pegawai/edit', [PegawaiController::class, 'edit'])->name('pegawai.edit');
    Route::post('/pegawai/save', [PegawaiController::class, 'store'])->name('pegawai.save');
    Route::put('/pegawai/update/{id}', [PegawaiController::class, 'update'])->name('pegawai.update');
    Route::delete('/pegawai/delete/{id}', [PegawaiController::class, 'destroy'])->name('pegawai.delete');
});

/**
  * Kelas Group
*/
use App\Http\Controllers\KelasGroupController;
Route::group(['middleware' => ['auth']], function () {
    Route::get('/kelas_group', [KelasGroupController::class, 'index'])->name('kelas_group');
    Route::get('/kelas_group/kelas', [KelasGroupController::class, 'list_kelas'])->name('kelas_group.kelas');
    Route::get('/kelas_group/pegawai', [KelasGroupController::class, 'list_pegawai'])->name('kelas_group.pegawai');
    Route::get('/kelas_group/create', [KelasGroupController::class, 'create'])->name('kelas_group.create');
    Route::get('/kelas_group/edit', [KelasGroupController::class, 'edit'])->name('kelas_group.edit');
    Route::post('/kelas_group/save', [KelasGroupController::class, 'store'])->name('kelas_group.save');
    Route::put('/kelas_group/update/{id}', [KelasGroupController::class, 'update'])->name('kelas_group.update');
    Route::delete('/kelas_group/delete/{id}', [KelasGroupController::class, 'destroy'])->name('kelas_group.delete');
});

/**
  * Kelas Siswa
*/
use App\Http\Controllers\SiswaController;
Route::group(['middleware' => ['auth']], function () {
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa');
    Route::get('/siswa/kelas_group', [SiswaController::class, 'list_kelas_group'])->name('siswa.kelas_group');
    Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
    Route::get('/siswa/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
    Route::post('/siswa/save', [SiswaController::class, 'store'])->name('siswa.save');
    Route::put('/siswa/update/{id}', [SiswaController::class, 'update'])->name('siswa.update');
    Route::delete('/siswa/delete/{id}', [SiswaController::class, 'destroy'])->name('siswa.delete');
});

/**
  * Kelas Buku
*/
use App\Http\Controllers\BukuController;
Route::group(['middleware' => ['auth']], function () {
    Route::get('/buku', [BukuController::class, 'index'])->name('buku');
    Route::get('/buku/kategori', [BukuController::class, 'list_kategori'])->name('buku.kategori');
    Route::get('/buku/mapel', [BukuController::class, 'list_mapel'])->name('buku.mapel');
    Route::get('/buku/kelas', [BukuController::class, 'list_kelas'])->name('buku.kelas');
    Route::get('/buku/rak', [BukuController::class, 'list_rak'])->name('buku.rak');
    Route::get('/buku/create', [BukuController::class, 'create'])->name('buku.create');
    Route::get('/buku/edit', [BukuController::class, 'edit'])->name('buku.edit');
    Route::post('/buku/save', [BukuController::class, 'store'])->name('buku.save');
    Route::put('/buku/update/{id}', [BukuController::class, 'update'])->name('buku.update');
    Route::delete('/buku/delete/{id}', [BukuController::class, 'destroy'])->name('buku.delete');
});

use App\Http\Controllers\UserController;
Route::group(['middleware' => ['auth']], function () {
    Route::get('/user', [UserController::class, 'index'])->name('user');
    Route::get('/user/data', [UserController::class, 'list_data'])->name('user.data');
    Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
    Route::get('/user/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::post('/user/save', [UserController::class, 'store'])->name('user.save');
    Route::put('/user/update/{id}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/user/delete/{id}', [UserController::class, 'destroy'])->name('user.delete');
});


