<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PencairanController;
use Illuminate\Support\Facades\Route;

// ===== Login dan logout =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ===== Halaman yang wajib login =====
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect('/pencairan');
    });

    // CRUD metode pencairan
    Route::get('/pencairan', [PencairanController::class, 'index']);
    Route::get('/pencairan/tambah', [PencairanController::class, 'create']);
    Route::post('/pencairan/store', [PencairanController::class, 'store']);
    Route::get('/pencairan/edit/{id}', [PencairanController::class, 'edit']);
    Route::put('/pencairan/update/{id}', [PencairanController::class, 'update']);
    Route::get('/pencairan/hapus/{id}', [PencairanController::class, 'delete']);
    Route::delete('/pencairan/destroy/{id}', [PencairanController::class, 'destroy']);
});
