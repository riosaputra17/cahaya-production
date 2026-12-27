<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\GalleryPhotoController;
use App\Http\Controllers\Admin\GalleryVideoController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\MusicPackageController;
use App\Http\Controllers\Admin\PortfolioEventController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\WeddingPackageController;
use App\Http\Controllers\Auth\AdminAuthController;
use Illuminate\Support\Facades\Route;

// Public Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication Flow (Single path from Navbar User Icon)
Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AdminAuthController::class, 'logout'])->middleware('auth')->name('logout');

// Protected Admin Panel SPA
Route::middleware('auth')->group(function () {
    Route::get('/admin', function () {
        return view('admin');
    })->name('admin.dashboard');

    Route::get('/admin/{any}', function () {
        return view('admin');
    })->where('any', '.*')->name('admin.spa');

    // Session-authenticated Admin JSON API (CSRF-protected via web middleware)
    Route::prefix('admin-api')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index']);

        // Hero Slides (Banner Utama)
        Route::get('/hero-slides', [HeroSlideController::class, 'index']);
        Route::post('/hero-slides', [HeroSlideController::class, 'store']);
        Route::post('/hero-slides/reorder', [HeroSlideController::class, 'reorder']);
        Route::post('/hero-slides/{heroSlide}', [HeroSlideController::class, 'update']);
        Route::patch('/hero-slides/{heroSlide}/toggle', [HeroSlideController::class, 'toggle']);
        Route::delete('/hero-slides/{heroSlide}', [HeroSlideController::class, 'destroy']);

        // Music Packages
        Route::get('/music-packages', [MusicPackageController::class, 'index']);
        Route::post('/music-packages', [MusicPackageController::class, 'store']);
        Route::post('/music-packages/reorder', [MusicPackageController::class, 'reorder']);
        Route::post('/music-packages/{musicPackage}', [MusicPackageController::class, 'update']);
        Route::patch('/music-packages/{musicPackage}/toggle', [MusicPackageController::class, 'toggle']);
        Route::delete('/music-packages/{musicPackage}', [MusicPackageController::class, 'destroy']);

        // Wedding Packages
        Route::get('/wedding-packages', [WeddingPackageController::class, 'index']);
        Route::post('/wedding-packages', [WeddingPackageController::class, 'store']);
        Route::post('/wedding-packages/reorder', [WeddingPackageController::class, 'reorder']);
        Route::post('/wedding-packages/{weddingPackage}', [WeddingPackageController::class, 'update']);
        Route::patch('/wedding-packages/{weddingPackage}/toggle', [WeddingPackageController::class, 'toggle']);
        Route::delete('/wedding-packages/{weddingPackage}', [WeddingPackageController::class, 'destroy']);

        // Portfolio Events
        Route::get('/portfolio-events', [PortfolioEventController::class, 'index']);
        Route::post('/portfolio-events', [PortfolioEventController::class, 'store']);
        Route::post('/portfolio-events/reorder', [PortfolioEventController::class, 'reorder']);
        Route::post('/portfolio-events/{portfolioEvent}', [PortfolioEventController::class, 'update']);
        Route::patch('/portfolio-events/{portfolioEvent}/toggle', [PortfolioEventController::class, 'toggle']);
        Route::delete('/portfolio-events/{portfolioEvent}', [PortfolioEventController::class, 'destroy']);

        // Gallery Photos
        Route::get('/gallery-photos', [GalleryPhotoController::class, 'index']);
        Route::post('/gallery-photos', [GalleryPhotoController::class, 'store']);
        Route::post('/gallery-photos/reorder', [GalleryPhotoController::class, 'reorder']);
        Route::post('/gallery-photos/{galleryPhoto}', [GalleryPhotoController::class, 'update']);
        Route::patch('/gallery-photos/{galleryPhoto}/toggle', [GalleryPhotoController::class, 'toggle']);
        Route::delete('/gallery-photos/{galleryPhoto}', [GalleryPhotoController::class, 'destroy']);

        // Gallery Videos
        Route::get('/gallery-videos', [GalleryVideoController::class, 'index']);
        Route::post('/gallery-videos', [GalleryVideoController::class, 'store']);
        Route::post('/gallery-videos/reorder', [GalleryVideoController::class, 'reorder']);
        Route::put('/gallery-videos/{galleryVideo}', [GalleryVideoController::class, 'update']);
        Route::patch('/gallery-videos/{galleryVideo}/toggle', [GalleryVideoController::class, 'toggle']);
        Route::delete('/gallery-videos/{galleryVideo}', [GalleryVideoController::class, 'destroy']);

        // FAQs
        Route::get('/faqs', [FaqController::class, 'index']);
        Route::post('/faqs', [FaqController::class, 'store']);
        Route::post('/faqs/reorder', [FaqController::class, 'reorder']);
        Route::put('/faqs/{faq}', [FaqController::class, 'update']);
        Route::patch('/faqs/{faq}/toggle', [FaqController::class, 'toggle']);
        Route::delete('/faqs/{faq}', [FaqController::class, 'destroy']);

        // Site Settings
        Route::get('/settings', [SiteSettingController::class, 'show']);
        Route::put('/settings', [SiteSettingController::class, 'update']);

        // Admin Accounts & Security
        Route::get('/accounts', [AccountController::class, 'index']);
        Route::post('/accounts', [AccountController::class, 'store']);
        Route::put('/accounts/{user}', [AccountController::class, 'update']);
        Route::delete('/accounts/{user}', [AccountController::class, 'destroy']);
        Route::put('/account/profile', [AccountController::class, 'updateProfile']);
        Route::put('/account/password', [AccountController::class, 'updatePassword']);
    });
});
