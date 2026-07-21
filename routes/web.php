<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\DestinationController as PublicDestinationController;
use App\Http\Controllers\Frontend\CategoryController as PublicCategoryController;
use App\Http\Controllers\Frontend\ProvinceController as PublicProvinceController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProvinceController as AdminProvinceController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DestinationController as AdminDestinationController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', HomeController::class)->name('home');
Route::get('/destinations', [PublicDestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinations/{destination:slug}', [PublicDestinationController::class, 'show'])->name('destinations.show');
Route::get('/categories/{category:slug}', [PublicCategoryController::class, 'show'])->name('categories.show');
Route::get('/provinces/{province:slug}', [PublicProvinceController::class, 'show'])->name('provinces.show');
Route::get('/tentang', [PageController::class, 'tentang'])->name('pages.tentang');
Route::get('/kontak', [PageController::class, 'kontak'])->name('pages.kontak');

// Admin Routes (Authenticated)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('admin/provinces', AdminProvinceController::class)->except(['show'])->names('admin.provinces');
    Route::resource('admin/categories', AdminCategoryController::class)->except(['show'])->names('admin.categories');
    Route::resource('admin/destinations', AdminDestinationController::class)->except(['show'])->names('admin.destinations');

    // Profile Custom Breeze routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
