<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SortLinkController;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::get('/logout', [AuthController::class, 'logout'])->name('auth.logout');
// midleware auth group
Route::middleware('auth')->group(function () {
    Route::get('/', [SortLinkController::class, 'index'])->name('sortlinks.index');
    Route::post('/sortlinks', [SortLinkController::class, 'store'])->name('sortlinks.store');
    Route::put('/sortlinks/{sortLink}', [SortLinkController::class, 'update'])->name('sortlinks.update');
});

// Route redirect untuk short link harus paling akhir
Route::get('/{shortCode}', [SortLinkController::class, 'redirect'])->name('sortlinks.redirect');
