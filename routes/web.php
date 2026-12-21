<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengaduanController;
use Illuminate\Support\Facades\Route;

// login & logout
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/loginAdmin', [AuthController::class, 'loginAdmin'])->name('loginAdmin');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// pengaduan
Route::get('/', [PengaduanController::class, 'index'])->name('index');
Route::get('/pengaduan', [PengaduanController::class, 'pengaduan'])->name('pengaduan');
Route::post('/pengaduan/store', [PengaduanController::class, 'store'])->name('pengaduan.store');
Route::get('/pengaduan/{pengaduan}/edit', [PengaduanController::class, 'edit'])->name('pengaduan.edit');
Route::put('/pengaduan/{pengaduan}', [PengaduanController::class, 'update'])->name('pengaduan.update');
Route::delete('/pengaduan/{pengaduan}', [PengaduanController::class, 'destroy'])->name('pengaduan.destroy');

// admin
Route::get('/admins/index', [AdminController::class, 'admin'])->name('admin.index');
Route::get('/admins/create', [AdminController::class, 'create'])->name('admin.create');
Route::post('/admins/store', [AdminController::class, 'store'])->name('admin.store');
Route::get('/admins/{admin}/edit', [AdminController::class, 'edit'])->name('admin.edit');
Route::put('/admins/{admin}', [AdminController::class, 'update'])->name('admin.update');
Route::delete('/admins/{admin}', [AdminController::class, 'destroy'])->name('admin.destroy');