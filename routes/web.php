<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\DosenWaliController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\KegiatanController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('kelas', KelasController::class)->except(['show']);
Route::resource('dosen', DosenWaliController::class)->except(['show']);
Route::resource('jabatan', JabatanController::class)->except(['show']);
Route::resource('mahasiswa', MahasiswaController::class)->except(['show']);
Route::resource('kegiatan', KegiatanController::class)->except(['show']);
