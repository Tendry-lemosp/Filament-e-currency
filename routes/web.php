<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeviseController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    
    Route::get('/dashbord', [DashboardController::class, 'show'])->name('dashboard');

    Route::controller(DeviseController::class)->as('devises.')->group(function(){

        Route::get('/devises', 'show')->name('show');

    });

    Route::controller(AccountController::class)->as('accounts.')->group(function(){

        Route::get('accounts', 'show')->name('show');

    });
});


/*
|--------------------------------------------------------------------------
| Auth routes
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';