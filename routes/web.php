<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\LanguageTestController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\TestFeeController;

// Halaman utama
Route::get('/', [PublicController::class, 'index'])->name('home');

// Login dan logout
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Dashboard admin
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware('auth')->name('admin.dashboard');

// Pengelolaan jadwal tes bahasa
Route::resource('admin/language-tests', LanguageTestController::class)
    ->middleware('auth')
    ->names('admin.language-tests');

// Pengelolaan tarif tes bahasa
Route::resource('admin/test-fees', TestFeeController::class)
    ->middleware('auth')
    ->except(['show'])
    ->names('admin.test-fees');