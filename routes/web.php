<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

use App\Http\Controllers\Admin\ConferenceController;
use App\Http\Controllers\Admin\UserController;


Route::get('/', [HomeController::class, 'index'])->name('home');


Route::get('/language/{locale}', [LanguageController::class, 'switch'])
    ->name('language.switch');


Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});


Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// client routes
Route::prefix('client')
    ->name('client.')
    ->middleware(['auth', 'role:client'])
    ->controller(ClientController::class)
    ->group(function () {
        Route::get('conferences', 'index')->name('conferences.index');
        Route::get('conferences/{id}', 'show')->whereNumber('id')->name('conferences.show');
        Route::post('conferences/{id}/register', 'register')->whereNumber('id')->name('conferences.register');
    });

// employee routes
Route::prefix('employee')
    ->name('employee.')
    ->middleware(['auth', 'role:employee'])
    ->controller(EmployeeController::class)
    ->group(function () {
        Route::get('conferences', 'index')->name('conferences.index');
        Route::get('conferences/{id}', 'show')->whereNumber('id')->name('conferences.show');
    });

// admin routes
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/', [ConferenceController::class, 'dashboard'])->name('dashboard');

        // conferences crud
        Route::resource('conferences', ConferenceController::class)
            ->parameters(['conferences' => 'id'])
            ->whereNumber('id');

        // users
        Route::resource('users', UserController::class)
            ->only(['index', 'edit', 'update'])
            ->parameters(['users' => 'id'])
            ->whereNumber('id');
    });
