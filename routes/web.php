<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\AHPController;
use App\Http\Controllers\TOPSISController;
use App\Http\Controllers\ResetAllController;
use App\Http\Controllers\LandingController; // Tambah ini

// ===========================================
// LANDING PAGE ROUTES (Tanpa Auth)
// ===========================================
Route::get('/', [LandingController::class, 'index'])->name('landing');

// ===========================================
// AUTH ROUTES (Untuk Guest)
// ===========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ===========================================
// PROTECTED ROUTES (Hanya untuk User Login)
// ===========================================
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::redirect('/home', '/dashboard')->name('home'); // Redirect home ke dashboard

    // Kriteria
    Route::resource('kriteria', KriteriaController::class)
      ->parameters(['kriteria' => 'kriteria']);
    

    // Alternatif
    Route::resource('alternatif', AlternatifController::class);

    // AHP Routes
    Route::prefix('ahp')->group(function () {
        Route::get('/', [AHPController::class, 'index'])->name('ahp.index');
        Route::post('/', [AHPController::class, 'store'])->name('ahp.store');
        Route::get('/hitung', [AHPController::class, 'hitung'])->name('ahp.hitung');
        Route::get('/sederhana', [AHPController::class, 'inputSederhana'])->name('ahp.input-sederhana');
        Route::post('/sederhana', [AHPController::class, 'storeSederhana'])->name('ahp.store-sederhana');
        Route::post('/reset', [AHPController::class, 'reset'])->name('ahp.reset');
    });

    // TOPSIS Routes
    Route::prefix('topsis')->group(function () {
        Route::get('/', [TOPSISController::class, 'index'])->name('topsis.index');
        Route::post('/', [TOPSISController::class, 'store'])->name('topsis.store');
        Route::get('/hitung', [TOPSISController::class, 'hitung'])->name('topsis.hitung');
        Route::get('/hasil', [TOPSISController::class, 'hasil'])->name('topsis.hasil');
        Route::get('/export/pdf', [TOPSISController::class, 'exportPdf'])->name('topsis.export.pdf');
    });

    // Reset Routes
    Route::prefix('reset')->group(function () {
        Route::get('/', [ResetAllController::class, 'index'])->name('reset.index');
        Route::post('/all', [ResetAllController::class, 'resetAll'])->name('reset.all');
        Route::post('/partial', [ResetAllController::class, 'resetPartial'])->name('reset.partial');
    });
});