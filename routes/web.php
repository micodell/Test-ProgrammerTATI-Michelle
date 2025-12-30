<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DailyLogController;
use App\Http\Controllers\FunctionsController;

Route::get('/', function () {
    return view('auth/login');
});

Route::middleware('auth')->group(function () {
    Route::view('/provinsi', 'province')->name('provinsi');
    Route::get('/cek-kinerja', [FunctionsController::class, 'index'])->name('cek-kinerja');
    Route::post('/cek-kinerja', [FunctionsController::class, 'cekKinerja'])->name('cek-kinerja.process');
    Route::any('/tools', [FunctionsController::class, 'tools'])->name('tools');
    
    Route::get('/dashboard', [DailyLogController::class, 'dashboard'])->name('dashboard');
    Route::post('/logs', [DailyLogController::class, 'store'])->name('logs.store');
    Route::put('/logs/{id}/verify', [DailyLogController::class, 'verify'])->name('logs.verify');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
