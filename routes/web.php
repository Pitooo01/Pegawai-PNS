<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

Route::get('/', [AuthController::class, 'showLoginForm']);

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai');
    Route::get('/pegawai/data', [PegawaiController::class, 'getData'])->name('pegawai.data');
    Route::get('/pegawai/export-pdf', [PegawaiController::class, 'exportPdf'])->name('pegawai.exportPdf');
    Route::get('/pegawai/export-excel', [PegawaiController::class, 'exportExcel'])->name('pegawai.exportExcel');
    Route::post('/pegawai/export-selected-pdf', [PegawaiController::class, 'exportSelectedPdf'])->name('pegawai.exportSelectedPdf');
    Route::post('/pegawai/export-selected-excel', [PegawaiController::class, 'exportSelectedExcel'])->name('pegawai.exportSelectedExcel');
    Route::get('/pegawai/dropdown-data', [PegawaiController::class, 'getDropdownData'])->name('pegawai.dropdown-data');
    Route::get('/pegawai/{id}', [PegawaiController::class, 'show'])->name('pegawai.show');
    Route::post('/pegawai/store', [PegawaiController::class, 'store'])->name('pegawai.store');
    Route::put('/pegawai/{id}', [PegawaiController::class, 'update'])->name('pegawai.update');
    Route::delete('/pegawai/{id}', [PegawaiController::class, 'destroy'])->name('pegawai.destroy');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
