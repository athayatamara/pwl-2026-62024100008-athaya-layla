<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\UserController;

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Khusus Admin
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');
    });

    // Daftar registrasi dapat dilihat Admin,
    // Petugas Registrasi, dan Dokter
    Route::get('/registrasi', [RegistrationController::class, 'index'])
        ->middleware('role:admin,registration,doctor')
        ->name('registrasi.index');

    // Khusus Admin dan Petugas Registrasi
    Route::middleware(['role:admin,registration'])->group(function () {

        Route::resource('pasien', PatientController::class);

        Route::get('/registrasi/create', [RegistrationController::class, 'create'])
            ->name('registrasi.create');

        Route::post('/registrasi', [RegistrationController::class, 'store'])
            ->name('registrasi.store');

        // Laporan Pendaftaran
        Route::get('/laporan/pendaftaran', [LaporanController::class, 'index'])
            ->name('laporan.pendaftaran');
    });

    // Khusus Dokter
    Route::middleware(['role:doctor'])->group(function () {

        Route::get('/pemeriksaan', function () {
            return view('pemeriksaan.index');
        })->name('pemeriksaan.index');

        Route::post('/registrasi/{id}/mulai-pemeriksaan', [
            RegistrationController::class,
            'startExamination'
        ])->name('registrasi.start');

        Route::post('/registrasi/{id}/selesai-pemeriksaan', [
            RegistrationController::class,
            'completeExamination'
        ])->name('registrasi.complete');
    });

    // Data Dokter dan Poli
    Route::resource('dokter', DoctorController::class);
    Route::resource('poli', PoliController::class);

    // Jadwal
    Route::get('/jadwal', [ScheduleController::class, 'index'])
        ->name('jadwal.index');

    Route::get('/jadwal/{hari}', [ScheduleController::class, 'show']);

    // Logout
    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');
});
