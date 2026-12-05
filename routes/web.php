<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceReportController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'services.index', [
    'page' => 'home',
    'pageTitle' => 'Home',
])->name('home');

Route::view('/about', 'services.index', [
    'page' => 'about',
    'pageTitle' => 'Tentang Kami',
])->name('about');

Route::view('/contact', 'services.index', [
    'page' => 'contact',
    'pageTitle' => 'Kontak',
])->name('contact');

Route::get('/services', [ServiceController::class, 'publicIndex'])->name('services.index');
Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/articles', [ArticleController::class, 'publicIndex'])->name('articles.index');
Route::get('/articles/{article:slug}', [ArticleController::class, 'publicShow'])->name('articles.show');
Route::get('/galleries', [GalleryController::class, 'publicIndex'])->name('galleries.index');

Route::get('/admin/login', [AuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('admin.login.store');

Route::redirect('/admin', '/admin/dashboard')
    ->middleware('admin.auth')
    ->name('admin');

Route::middleware('admin.auth')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::resource('services', ServiceController::class)->except(['show']);
    Route::resource('articles', ArticleController::class)->except(['show']);
    Route::resource('company-profiles', CompanyProfileController::class)->except(['show']);
    Route::resource('galleries', GalleryController::class)->except(['show']);

    Route::get('/reports/services', [ServiceReportController::class, 'index'])->name('reports.services');
    Route::get('/reports/services/download', [ServiceReportController::class, 'download'])->name('reports.services.download');
});
