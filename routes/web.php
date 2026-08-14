<?php

use App\Http\Controllers\SuperAdminController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

foreach (config('tenancy.central_domains') as $domain) {
    Route::domain($domain)->group(function () {
        Route::get('/', function () {
            if (Auth::check() && Auth::user()->is_superadmin) {
                return redirect('/superadmin');
            }

            return view('welcome');
        });

        Route::get('/superadmin/login', [SuperAdminController::class, 'loginForm'])->name('superadmin.login');
        Route::post('/superadmin/login', [SuperAdminController::class, 'login'])->name('superadmin.login.submit');

        Route::middleware('auth')->group(function () {
            Route::get('/superadmin', [SuperAdminController::class, 'index'])->name('superadmin.dashboard');
            Route::post('/superadmin/tenants', [SuperAdminController::class, 'storeTenant'])->name('superadmin.tenants.store');
            Route::post('/superadmin/logout', [SuperAdminController::class, 'logout'])->name('superadmin.logout');
        });
    });
}

// Note: tenant management UI is provided on /superadmin (dashboard)
