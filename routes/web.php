<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PembimbingKemasyarakatanController;
use App\Http\Controllers\KlienController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JadwalWajibLaporController;
use App\Http\Controllers\PengingatController;
use App\Http\Controllers\RiwayatPelaporanController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\ManajemenAkunController;

// Halaman utama.
Route::get('/', function () {
    return redirect()->route('login');
});

// Login.
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.process');

// Logout.
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Semua halaman yang hanya bisa diakses pengguna aktif
// dengan role Administrator atau Petugas.
Route::middleware(['auth', 'role:admin,petugas'])->group(function () {

    // Dashboard.
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Data Pembimbing Kemasyarakatan.
    Route::get('/data-pk', [PembimbingKemasyarakatanController::class, 'index'])
        ->name('pk.index');

    Route::post('/data-pk', [PembimbingKemasyarakatanController::class, 'store'])
        ->name('pk.store');

    Route::put('/data-pk/{pk}', [PembimbingKemasyarakatanController::class, 'update'])
        ->name('pk.update');

    Route::delete('/data-pk/{pk}', [PembimbingKemasyarakatanController::class, 'destroy'])
        ->name('pk.destroy');

    // Data Klien.
    Route::get('/data-klien', [KlienController::class, 'index'])
        ->name('klien.index');
    
    Route::get('/data-klien/{klien}/foto', [KlienController::class, 'foto'])
        ->name('klien.foto');

    Route::get('/data-klien/tambah', [KlienController::class, 'create'])
        ->name('klien.create');

    Route::post('/data-klien', [KlienController::class, 'store'])
        ->name('klien.store');

    Route::get('/data-klien/{klien}', [KlienController::class, 'show'])
        ->name('klien.show');

    Route::get('/data-klien/{klien}/edit', [KlienController::class, 'edit'])
        ->name('klien.edit');

    Route::put('/data-klien/{klien}', [KlienController::class, 'update'])
        ->name('klien.update');

    Route::delete('/data-klien/{klien}', [KlienController::class, 'destroy'])
        ->name('klien.destroy');

    // Jadwal Wajib Lapor.
    Route::resource('jadwal', JadwalWajibLaporController::class);

    Route::post(
        '/jadwal/{jadwal}/jadwalkan-ulang',
        [JadwalWajibLaporController::class, 'reschedule']
    )->name('jadwal.reschedule');

    // Pengingat WhatsApp.
    Route::get('/pengingat', [PengingatController::class, 'index'])
        ->name('pengingat.index');

    Route::post(
        '/pengingat/{jadwal}/{jenisPenerima}/whatsapp',
        [PengingatController::class, 'prepareWhatsapp']
    )
        ->whereIn('jenisPenerima', ['klien', 'pk'])
        ->name('pengingat.whatsapp');

    // Pelaporan.
    Route::get('/pelaporan', [RiwayatPelaporanController::class, 'index'])
        ->name('pelaporan.index');

    Route::get('/pelaporan/tambah', [RiwayatPelaporanController::class, 'create'])
        ->name('pelaporan.create');

    Route::post('/pelaporan', [RiwayatPelaporanController::class, 'store'])
        ->name('pelaporan.store');

    // Notifikasi.
    Route::post(
        '/notifikasi/{notifikasi}/dibaca',
        [NotifikasiController::class, 'tandaiDibaca']
    )->name('notifikasi.dibaca');

    Route::post(
        '/notifikasi/baca-semua',
        [NotifikasiController::class, 'tandaiSemuaDibaca']
    )->name('notifikasi.baca-semua');


    // ==========================================
    // MANAJEMEN AKUN - KHUSUS ADMINISTRATOR
    // ==========================================

    Route::middleware('role:admin')->prefix('manajemen-akun')->name('akun.')->group(function () {

        // Daftar akun petugas.
        Route::get('/', [ManajemenAkunController::class, 'index'])
            ->name('index');

        // Form tambah akun.
        Route::get('/tambah', [ManajemenAkunController::class, 'create'])
            ->name('create');

        // Simpan akun baru.
        Route::post('/', [ManajemenAkunController::class, 'store'])
            ->name('store');

        // Form edit akun.
        Route::get('/{user}/edit', [ManajemenAkunController::class, 'edit'])
            ->name('edit');

        // Simpan perubahan akun.
        Route::put('/{user}', [ManajemenAkunController::class, 'update'])
            ->name('update');

        // Aktifkan atau nonaktifkan akun.
        Route::patch('/{user}/status', [ManajemenAkunController::class, 'toggleStatus'])
            ->name('toggle-status');
    });

});
