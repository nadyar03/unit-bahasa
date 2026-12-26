<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\LanguageTestController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\TestFeeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\TestServiceController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\FacilityController;

// Halaman utama
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/layanan/{service:slug}', [PublicController::class, 'showService'])->name('services.show');
Route::get('/berita', [PublicController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{post:slug}', [PublicController::class, 'newsShow'])->name('news.show');

// Login dan logout
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::middleware('role:admin,editor')->group(function () {
        Route::resource('language-tests', LanguageTestController::class)->names('language-tests');
        Route::resource('test-fees', TestFeeController::class)->except(['show'])->names('test-fees');
        Route::resource('services', TestServiceController::class)->except(['show'])->names('services');
        Route::resource('posts', PostController::class)->except(['show'])->names('posts');
        Route::resource('galleries', GalleryController::class)->except(['show'])->names('galleries');
        Route::resource('facilities', FacilityController::class)->except(['show'])->names('facilities');
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show'])->names('users');
        Route::get('/settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SiteSettingController::class, 'update'])->name('settings.update');
    });
});