<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\ContactMessageController;

// ── Public Landing Routes ──────────────────────────────────────────────────
Route::get('/',          [LandingController::class, 'index'])->name('landing.index');
Route::get('/about',     [LandingController::class, 'about'])->name('landing.about');
Route::get('/portfolio', [LandingController::class, 'portfolio'])->name('landing.portfolio');
Route::get('/contact',   [LandingController::class, 'contact'])->name('landing.contact');
Route::post('/contact',  [LandingController::class, 'sendContact'])->name('landing.contact.send');

Route::get('/portfolio/{portfolio}', [LandingController::class, 'show'])
    ->name('landing.portfolio.show');

// ── Admin Routes ───────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {

    // Guest only
    Route::middleware('guest')->group(function () {
        Route::get('/login',  [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    });

    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Protected
    Route::middleware('auth')->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Portfolio CRUD (resource includes show)
        Route::resource('portfolio', PortfolioController::class);

        // Categories CRUD
        Route::resource('categories', CategoryController::class)->only([
            'index', 'store', 'update', 'destroy'
        ]);

        // Settings
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');

        // Contact Messages Inbox
        Route::get('/messages',                    [ContactMessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{message}',          [ContactMessageController::class, 'show'])->name('messages.show');
        Route::patch('/messages/{message}/status', [ContactMessageController::class, 'updateStatus'])->name('messages.status');
        Route::patch('/messages/{message}/note',   [ContactMessageController::class, 'saveNote'])->name('messages.note');
        Route::delete('/messages/{message}',       [ContactMessageController::class, 'destroy'])->name('messages.destroy');
        Route::post('/messages/bulk',              [ContactMessageController::class, 'bulkAction'])->name('messages.bulk');

    });
});