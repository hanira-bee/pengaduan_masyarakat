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
Route::get('/dashboard', [PengaduanController::class, 'dashboard'])->name('dashboard');
Route::get('/dashboard/{pengaduan}/edit', [PengaduanController::class, 'edit'])->name('dashboard.edit');
Route::put('/dashboard/{pengaduan}', [PengaduanController::class, 'update'])->name('dashboard.update');
Route::delete('/dashboard/{pengaduan}', [PengaduanController::class, 'destroy'])->name('dashboard.destroy');

// kelola admin
Route::get('/dashboard/admin/index', [AdminController::class, 'admin'])->name('admin.index');
Route::get('/dashboard/admin/create', [AdminController::class, 'create'])->name('admin.create');
Route::post('/dashboard/admin/store', [AdminController::class, 'store'])->name('admin.store');
Route::get('/dashboard/admin/{admin}/edit', [AdminController::class, 'edit'])->name('admin.edit');
Route::put('/dashboard/admin/{admin}', [AdminController::class, 'update'])->name('admin.update');
Route::delete('/dashboard/admin/{admin}', [AdminController::class, 'destroy'])->name('admin.destroy');