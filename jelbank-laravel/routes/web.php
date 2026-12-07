<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PencairanController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SetoranController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

// ===== Beranda (boleh dibuka siapa saja) =====
Route::get('/', [WelcomeController::class, 'index']);

// ===== Daftar, login, dan logout =====
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showForm']);
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ===== Halaman yang wajib login =====
Route::middleware('auth')->group(function () {
    // Dashboard (nama "dashboard" dipakai Laravel untuk mengarahkan pengguna yang sudah login)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD setoran dan report PDF
    Route::get('/setoran', [SetoranController::class, 'index']);
    Route::get('/setoran/tambah', [SetoranController::class, 'create']);
    Route::post('/setoran', [SetoranController::class, 'store']);
    Route::post('/setoran/store', [SetoranController::class, 'store']);
    Route::get('/setoran/edit/{id}', [SetoranController::class, 'edit']);
    Route::put('/setoran/update/{id}', [SetoranController::class, 'update']);
    Route::get('/setoran/hapus/{id}', [SetoranController::class, 'delete']);
    Route::delete('/setoran/destroy/{id}', [SetoranController::class, 'destroy']);
    Route::get('/setoran/cetak', [SetoranController::class, 'cetak']);
    Route::get('/setoran/struk/{id}', [SetoranController::class, 'struk']);

    // CRUD metode pencairan dan report PDF
    Route::get('/pencairan', [PencairanController::class, 'index']);
    Route::get('/pencairan/tambah', [PencairanController::class, 'create']);
    Route::post('/pencairan/store', [PencairanController::class, 'store']);
    Route::get('/pencairan/edit/{id}', [PencairanController::class, 'edit']);
    Route::put('/pencairan/update/{id}', [PencairanController::class, 'update']);
    Route::get('/pencairan/hapus/{id}', [PencairanController::class, 'delete']);
    Route::delete('/pencairan/destroy/{id}', [PencairanController::class, 'destroy']);
    Route::get('/pencairan/cetak', [PencairanController::class, 'cetak']);
});
