<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SocialAuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {

    Route::middleware('guest')->group(function () {

        Route::controller(LoginController::class)->as('login.')->group(function () {

            Route::get('/', 'show')->name('show');

            Route::post('/login', 'authenticate')->name('authenticate');

        });

        Route::controller(RegisterController::class)->as('register.')->group(function () {

            Route::get('/register', 'show')->name('show');

            Route::post('/register/create', 'store')->name('store');

        });

        Route::controller(SocialAuthController::class)->as('social.')->group(function () {

            Route::get('/auth/{social}', 'redirect')->name('redirect');

            Route::get('/auth/{social}/callback', 'callback')->name('callback');
            
        });
    });

    Route::middleware('auth')->group(function () {

        Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

    });

});
