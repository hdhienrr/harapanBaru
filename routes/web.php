<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\indexController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\ProgramConrtroller;
use App\Http\Controllers\ArtikelController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('index');
Route::get('/tentang', [TentangController::class, 'tentang'])->name('tentang');
Route::get('/program', [ProgramConrtroller::class, 'program'])->name('program');
Route::get('/artikel', [ArtikelController::class, 'artikel'])->name('artikel');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process'); 
Route::get('/daftar-mitra', [MitraController::class, 'showRegister'])->name('posts.register');
Route::post('/daftar-mitra', [MitraController::class, 'processRegister'])->name('mitra.store'); 