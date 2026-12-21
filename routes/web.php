<?php

use App\Http\Controllers\BarberController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KategoriLayananController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// GUEST: halaman publik
Route::get('/', [HomeController::class, 'index'])
    ->name('guest.home');

Route::get('/layanan', [HomeController::class, 'services'])
    ->name('guest.services');

Route::get('/kontak', [HomeController::class, 'contact'])
    ->name('guest.contact');

Route::post('/kontak/kirim', [QuestionController::class, 'store'])
    ->name('question.store');

// MASUK, DAFTAR, KELUAR
Route::get('/masuk', [LoginController::class, 'index'])
    ->name('guest.auth');

Route::post('/masuk', [LoginController::class, 'authenticate'])
    ->name('guest.login');

Route::view('/daftar', 'guest.register')
    ->name('guest.register');

Route::post('/daftar', [LoginController::class, 'register'])
    ->name('guest.register.store');

Route::post('/keluar', [LoginController::class, 'logout'])
    ->middleware('checkislogin')
    ->name('guest.logout');

// LUPA PASSWORD
Route::get('/lupa-password', [PasswordResetController::class, 'showLinkRequestForm'])
    ->name('password.request');

Route::post('/lupa-password', [PasswordResetController::class, 'sendResetLink'])
    ->name('password.email');

Route::get('/atur-ulang-password/{token}', [PasswordResetController::class, 'showResetForm'])
    ->name('password.reset');

Route::post('/atur-ulang-password', [PasswordResetController::class, 'reset'])
    ->name('password.update');

// PROFIL (semua user yang sudah login)
Route::middleware('checkislogin')->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::post('/profil/foto', [ProfileController::class, 'updatePhoto'])
        ->name('profile.photo');
});

// ADMIN (hanya role Admin)
Route::redirect('/dashboard', '/admin')
    ->name('dashboard.index');

Route::middleware(['checkislogin', 'checkrole:Admin'])->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('pelanggan', PelangganController::class);
        Route::resource('layanan', LayananController::class);
        Route::resource('kategori-layanan', KategoriLayananController::class)
            ->except(['show']);
        Route::resource('barber', BarberController::class);
        Route::resource('user', UserController::class)
            ->except(['show']);

        Route::get('/pertanyaan', [QuestionController::class, 'index'])
            ->name('pertanyaan.index');
    });
});

// LOGIN GOOGLE
Route::get('/auth/redirect-google', [LoginController::class, 'redirectToGoogle'])
    ->name('redirect.google');

Route::get('/google/callback', [LoginController::class, 'handleGoogleCallback'])
    ->name('google.callback');
