<?php

use App\Http\Controllers\admin\AuthController as AdminAuthController;
use App\Http\Controllers\front\AuthController as FrontAuthController;
use Illuminate\Support\Facades\Route;

// ================== بخش عمومی (Front) ==================
Route::as('front.')->group(function () {
    Route::get('/', function () {
        return view('front.index');
    })->name('index');
});

// ================== پنل مسافر (User) ==================
Route::prefix('user')
    ->as('user.')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('bookings', function () {
            return view('front.index');
        })->name('bookings.index');
    });

// ================== پنل مدیریت (Admin) ==================
Route::prefix('admin')
    ->as('admin.')
    ->middleware(['admin.auth'])
    ->group(function () {
        Route::get('dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');
        // مدیریت فرودگاه‌ها
        Route::prefix('airports')
            ->as('airports.')
            ->controller(\App\Http\Controllers\admin\AirportController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('create', 'create')->name('create');
                Route::post('/', 'store')->name('store');

                Route::prefix('{airport}')->group(function () {
                    Route::get('show', 'show')->name('show');
                    Route::get('edit', 'edit')->name('edit');
                    Route::put('update', 'update')->name('update');
                    Route::delete('destroy', 'destroy')->name('destroy');
                });
            });

// مدیریت ایرلاین‌ها
        Route::prefix('airlines')
            ->as('airlines.')
            ->controller(\App\Http\Controllers\admin\AirlineController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('create', 'create')->name('create');
                Route::post('/', 'store')->name('store');

                Route::prefix('{airline}')->group(function () {
                    Route::get('show', 'show')->name('show');
                    Route::get('edit', 'edit')->name('edit');
                    Route::put('update', 'update')->name('update');
                    Route::delete('destroy', 'destroy')->name('destroy');
                });
            });
        // مدیریت هواپیماها
        Route::prefix('airplanes')
            ->as('airplanes.')
            ->controller(\App\Http\Controllers\admin\AirplaneController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('create', 'create')->name('create');
                Route::post('/', 'store')->name('store');

                Route::prefix('{airplane}')->group(function () {
                    Route::get('show', 'show')->name('show');
                    Route::get('edit', 'edit')->name('edit');
                    Route::put('update', 'update')->name('update');
                    Route::delete('destroy', 'destroy')->name('destroy');
                });
            });

// مدیریت پروازها
        Route::prefix('flights')
            ->as('flights.')
            ->controller(\App\Http\Controllers\admin\FlightController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('create', 'create')->name('create');
                Route::post('/', 'store')->name('store');

                Route::prefix('{flight}')->group(function () {
                    Route::get('show', 'show')->name('show');
                    Route::get('edit', 'edit')->name('edit');
                    Route::put('update', 'update')->name('update');
                    Route::delete('destroy', 'destroy')->name('destroy');
                });
            });
    });

// ================== احراز هویت (Admin & Front) ==================
Route::prefix('auth')
    ->as('auth.')
    ->group(function () {
        // ورود ادمین
        Route::prefix('admin')
            ->as('admin.')
            ->controller(AdminAuthController::class)
            ->group(function () {
                Route::get('login', 'loginForm')->name('login');
                Route::post('login', 'login')->name('login.submit');
                Route::post('logout', 'logout')->name('logout')->middleware(['admin.auth']);
            });

        // ورود و ثبت‌نام مسافر
        Route::prefix('front')
            ->as('front.')
            ->controller(FrontAuthController::class)
            ->group(function () {
                Route::get('login', 'loginForm')->name('login');
                Route::post('login', 'login')->name('login.submit');
                Route::get('register', 'registerForm')->name('register');
                Route::post('register', 'register')->name('register.submit');
                Route::post('logout', 'logout')->name('logout')->middleware(['auth']);
            });
    });
