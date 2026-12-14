<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MerchandiseController;
use Illuminate\Support\Facades\Route;

// Halaman publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/merchandise', [HomeController::class, 'merchandise'])->name('public.merchandise');
Route::get('/event', [HomeController::class, 'event'])->name('public.event');

// Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Halaman admin (wajib login)
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('merchandise/export-pdf', [MerchandiseController::class, 'exportPdf'])
        ->name('merchandise.pdf');
    Route::resource('merchandise', MerchandiseController::class);

    Route::resource('banner', BannerController::class)->except('show');
});