<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengaduanController;
use Illuminate\Support\Facades\Route;

// buat pengaduan
Route::get('/', [PengaduanController::class, 'index'])->name('index');
Route::post('/pengaduan/store', [PengaduanController::class, 'store'])->name('pengaduan.store');

// login & logout
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/loginAdmin', [AuthController::class, 'loginAdmin'])->name('loginAdmin');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// dashboard [tampilan data, edit, update, hapus]
Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
Route::get('/dashboard/{pengaduan}/edit', [AdminController::class, 'edit'])->name('dashboard.edit');
Route::put('/dashboard/{pengaduan}', [AdminController::class, 'update'])->name('dashboard.update');
Route::delete('/dashboard/{pengaduan}', [AdminController::class, 'destroy'])->name('dashboard.destroy');

