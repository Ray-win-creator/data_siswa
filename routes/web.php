<?php

use App\Http\Controllers\SiswaController;
use App\Http\Controllers\ExportSiswaController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiswaController::class, 'dashboard'])->name('dashboard');

Route::resource('siswa', SiswaController::class);

// Routes untuk export data siswa
Route::get('/siswa/export/excel', [ExportSiswaController::class, 'exportExcel'])->name('siswa.export.excel');
Route::get('/siswa/export/pdf', [ExportSiswaController::class, 'exportPdf'])->name('siswa.export.pdf');
Route::get('/siswa/export/word', [ExportSiswaController::class, 'exportWord'])->name('siswa.export.word');

// Routes untuk otentikasi
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
