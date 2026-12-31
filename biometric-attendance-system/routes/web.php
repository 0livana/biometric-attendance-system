<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\FacultyController;

Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'show'])
        ->name('login');

    Route::get('/login', [LoginController::class, 'show']);

    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Device management
    Route::get('/admin/devices', function () {
        return 'Device Management';
    })->middleware('permission:devices.view');

    // Biometric management
    Route::get('/admin/biometrics', function () {
        return 'Biometric Management';
    })->middleware('permission:biometrics.manage');

    // Audit logs
    Route::get('/admin/audit-logs', function () {
        return 'Audit Logs';
    })->middleware('permission:audit.view');

});

Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {

        Route::get('/users', [UserController::class, 'index'])
            ->middleware('permission:users.view')
            ->name('users.index');

        Route::get('/users/create', [UserController::class, 'create'])
            ->middleware('permission:users.create')
            ->name('users.create');

        Route::post('/users', [UserController::class, 'store'])
            ->middleware('permission:users.create')
            ->name('users.store');

        Route::get('/users/{user}', [UserController::class, 'show'])
            ->middleware('permission:users.view')
            ->name('users.show');

        Route::get('/users/{user}/edit', [UserController::class, 'edit'])
            ->middleware('permission:users.edit')
            ->name('users.edit');

        Route::put('/users/{user}', [UserController::class, 'update'])
            ->middleware('permission:users.edit')
            ->name('users.update');

        Route::delete('/users/{user}', [UserController::class, 'destroy'])
            ->middleware('permission:users.deactivate')
            ->name('users.destroy');

            // for faculty
        Route::get('/faculties', [FacultyController::class, 'index'])
            ->middleware('permission:faculties.view')
            ->name('faculties.index');

        Route::post('/faculties', [FacultyController::class, 'store'])
            ->middleware('permission:faculties.create')
            ->name('faculties.store');

        Route::put('/faculties/{faculty}', [FacultyController::class, 'update'])
            ->middleware('permission:faculties.edit')
            ->name('faculties.update');
    });