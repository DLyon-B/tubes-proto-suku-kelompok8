<?php

use App\Http\Controllers\Admin\BahasaController;
use App\Http\Controllers\Admin\BudayaController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\ReferensiController;
use App\Http\Controllers\Admin\SukuController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'index'])->name('public.index');
Route::get('/suku/{suku}', [PublicController::class, 'show'])->name('public.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', fn () => redirect()->route('admin.sukus.index'))->name('dashboard');
        Route::resource('sukus', SukuController::class);

        Route::post('sukus/{suku}/bahasas', [BahasaController::class, 'store'])->name('sukus.bahasas.store');
        Route::delete('bahasas/{bahasa}', [BahasaController::class, 'destroy'])->name('bahasas.destroy');

        Route::post('sukus/{suku}/budayas', [BudayaController::class, 'store'])->name('sukus.budayas.store');
        Route::delete('budayas/{budaya}', [BudayaController::class, 'destroy'])->name('budayas.destroy');

        Route::post('sukus/{suku}/media', [MediaController::class, 'store'])->name('sukus.media.store');
        Route::delete('media/{medium}', [MediaController::class, 'destroy'])->name('media.destroy');

        Route::post('sukus/{suku}/referensis', [ReferensiController::class, 'store'])->name('sukus.referensis.store');
        Route::delete('referensis/{referensi}', [ReferensiController::class, 'destroy'])->name('referensis.destroy');
    });
});