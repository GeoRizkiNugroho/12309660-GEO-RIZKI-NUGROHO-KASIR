<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UserController;

Route::view('/', 'landing')->name('landing');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::prefix('produk')->name('produk.')->controller(ProductController::class)->group(function () {
        Route::get('/', 'index')->name('index'); 
        Route::middleware(['role:admin'])->group(function () {
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::put('/{id}', 'update')->name('update');
            Route::put('/{id}/stock', 'updateStock')->name('updateStock');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });
    });
 Route::prefix('pembelian')->name('pembelian.')->controller(TransactionController::class)->group(function () {
        Route::get('/', 'index')->name('index'); 
        Route::get('/detail/{id}', 'show')->name('show'); 
        Route::get('/export', 'export')->name('export'); 

        Route::middleware(['role:kasir'])->group(function () {
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
        });
    });

    Route::get('/member/check', [CustomerController::class, 'checkMember'])
        ->middleware('role:kasir')
        ->name('member.check');


    Route::prefix('user')->name('user.')->controller(UserController::class)->middleware('role:admin')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::put('/{id}', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('destroy');
    });

});
require __DIR__.'/auth.php';