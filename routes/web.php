<?php

// routes/web.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KlienController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\CekLogin; // <--- WAJIB ADA

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Perhatikan bagian dalam kurung middleware([])
Route::middleware([CekLogin::class])->group(function () { 
    Route::get('/', [KlienController::class, 'index'])->name('klien.index');
    Route::post('/klien', [KlienController::class, 'store'])->name('klien.store');
    Route::put('/klien/{klien}', [KlienController::class, 'update'])->name('klien.update');
    Route::delete('/klien/{klien}', [KlienController::class, 'destroy'])->name('klien.destroy');
});