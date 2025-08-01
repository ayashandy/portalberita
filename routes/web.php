<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PenggunaController;

Route::get('/', [PenggunaController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('showLogin');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::get('/register', [AuthController::class, 'showRegister'])->name('showRegister');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/search', [PenggunaController::class, 'search'])->name('search');

Route::get('/detail/{id}', [PenggunaController::class, 'show'])->name('show');

Route::get('/berita/featured', [PenggunaController::class, 'featured'])->name('berita.featured');

Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/add', [AdminController::class, 'add'])->name('admin.add');
    Route::post('/store', [AdminController::class, 'store'])->name('admin.store');
    Route::get('/edit/{id}', [AdminController::class, 'edit'])->name('admin.edit');
    Route::put('/update/{id}', [AdminController::class, 'update'])->name('admin.update');
    Route::delete('/delete/{id}', [AdminController::class, 'destroy'])->name('admin.delete');
});

Route::middleware(['auth'])->group(function () {
    Route::post('/komentar', [PenggunaController::class, 'store'])->name('komentar.store');
});
