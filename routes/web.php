<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GreenhouseController;
use App\Http\Controllers\JenisAktivitasController;
use App\Http\Controllers\TanamanController;
use App\Http\Controllers\AktivitasPraktikController;
use App\Http\Controllers\MonitoringAktivitasSiswaController;
use App\Http\Controllers\WeatherController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard')
    ->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('weather/current', [WeatherController::class, 'current'])->name('weather.current');

    Route::middleware('role:guru,admin')->group(function () {
        Route::get('jenis-aktivitas/search', [JenisAktivitasController::class, 'search'])->name('jenis-aktivitas.search');
        Route::get('tanaman/search', [TanamanController::class, 'search'])->name('tanaman.search');

        Route::resource('greenhouse', GreenhouseController::class);
        Route::resource('jenis-aktivitas', JenisAktivitasController::class);
        Route::resource('tanaman', TanamanController::class);

        Route::get('monitoring/aktivitas-siswa', [MonitoringAktivitasSiswaController::class, 'index'])
            ->name('monitoring.aktivitas-siswa.index');
        Route::get('monitoring/aktivitas-siswa/search', [MonitoringAktivitasSiswaController::class, 'search'])
            ->name('monitoring.aktivitas-siswa.search');
        Route::get('monitoring/aktivitas-siswa/pdf', [MonitoringAktivitasSiswaController::class, 'pdf'])
            ->name('monitoring.aktivitas-siswa.pdf');
        Route::get('monitoring/aktivitas-siswa/{aktivitas}', [MonitoringAktivitasSiswaController::class, 'show'])
            ->name('monitoring.aktivitas-siswa.show');
    });

    Route::middleware('role:siswa')->group(function () {
        Route::get('aktivitas/search', [AktivitasPraktikController::class, 'search'])->name('aktivitas.search');
        Route::resource('aktivitas', AktivitasPraktikController::class)->parameters([
            'aktivitas' => 'aktivitas'
        ]);
    });

    Route::middleware('role:admin')->group(function () {
        Route::get('user/search', [App\Http\Controllers\UserController::class, 'search'])->name('user.search');
        Route::resource('user', App\Http\Controllers\UserController::class);
    });
});
