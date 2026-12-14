<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ArtworkController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\LearningController;

// ── Public Read-Only Landing Routes (Stateless -> Vercel Edge CDN Cacheable!) ──
Route::withoutMiddleware([
    \Illuminate\Cookie\Middleware\EncryptCookies::class,
    \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
    \Illuminate\Session\Middleware\StartSession::class,
    \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
])->group(function () {
    Route::get('/',          [LandingController::class, 'index'])->name('landing.index');
    Route::get('/about',     [LandingController::class, 'about'])->name('landing.about');
    Route::get('/portfolio', [LandingController::class, 'portfolio'])->name('landing.portfolio');
    Route::get('/portfolio/{portfolio}', [LandingController::class, 'show'])->name('landing.portfolio.show');
});

// ── Public Contact Routes (Keep Session & CSRF Protection!) ───────────────────
Route::get('/contact',   [LandingController::class, 'contact'])->name('landing.contact');
Route::post('/contact',  [LandingController::class, 'sendContact'])
    ->middleware('throttle:5,1')
    ->name('landing.contact.send');

Route::get('/sitemap.xml', function () {
    $urls = [
        ['loc' => route('landing.index'),     'priority' => '1.0', 'lastmod' => now()->toAtomString()],
        ['loc' => route('landing.portfolio'), 'priority' => '0.9', 'lastmod' => now()->toAtomString()],
        ['loc' => route('landing.about'),     'priority' => '0.8', 'lastmod' => now()->toAtomString()],
        ['loc' => route('landing.contact'),   'priority' => '0.7', 'lastmod' => now()->toAtomString()],
    ];
    foreach (\App\Models\Portfolio::where('status', 'published')->latest('updated_at')->get(['id', 'updated_at']) as $p) {
        $urls[] = [
            'loc'      => route('landing.portfolio.show', $p->id),
            'priority' => '0.8',
            'lastmod'  => ($p->updated_at ?? now())->toAtomString(),
        ];
    }
    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
         . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($urls as $u) {
        $xml .= "  <url><loc>" . htmlspecialchars($u['loc'], ENT_XML1) . "</loc><lastmod>{$u['lastmod']}</lastmod><priority>{$u['priority']}</priority></url>\n";
    }
    $xml .= '</urlset>';
    return response($xml, 200, [
        'Content-Type'             => 'application/xml',
        'Cache-Control'            => 'public, max-age=0, must-revalidate',
        'Vercel-CDN-Cache-Control' => 'public, s-maxage=300, stale-while-revalidate=3600',
    ]);
})->withoutMiddleware([
    \Illuminate\Cookie\Middleware\EncryptCookies::class,
    \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
    \Illuminate\Session\Middleware\StartSession::class,
    \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
])->name('sitemap');

// Server-side watermarked public artwork endpoint (originals stay clean for Admin)
Route::get('/artwork/{token}', [ArtworkController::class, 'show'])
    ->where('token', '[A-Za-z0-9\-_]+')
    ->name('artwork.show');

Route::redirect('/login', '/admin/login')->name('login');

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

        // Portfolio Bulk Upload, Quick Hide/Show & Admin Download (before resource route)
        Route::get('/portfolio/bulk',                       [PortfolioController::class, 'bulk'])->name('portfolio.bulk');
        Route::post('/portfolio/bulk-store',                [PortfolioController::class, 'bulkStore'])->name('portfolio.bulk.store');
        Route::get('/portfolio/{portfolio}/download',       [PortfolioController::class, 'download'])->name('portfolio.download');
        Route::patch('/portfolio/{portfolio}/toggle-status',[PortfolioController::class, 'toggleStatus'])->name('portfolio.toggle-status');

        // Portfolio CRUD
        Route::resource('portfolio', PortfolioController::class);

        // Categories CRUD & Reorder
        Route::post('/categories/reorder', [CategoryController::class, 'reorder'])->name('categories.reorder');
        Route::resource('categories', CategoryController::class)->only([
            'index', 'store', 'update', 'destroy'
        ]);

        // Certificates CRUD
        Route::resource('certificates', CertificateController::class)->only([
            'index', 'store', 'update', 'destroy'
        ]);
        Route::patch('/certificates/{certificate}/featured', [CertificateController::class, 'toggleFeatured'])
            ->name('certificates.featured');

        // Learning Tracker
        Route::prefix('learning')->name('learning.')->group(function () {
            Route::get('/',                             [LearningController::class, 'index'])->name('index');
            Route::post('/',                            [LearningController::class, 'store'])->name('store');
            Route::get('/{plan}',                       [LearningController::class, 'show'])->name('show');
            Route::put('/{plan}',                       [LearningController::class, 'update'])->name('update');
            Route::delete('/{plan}',                    [LearningController::class, 'destroy'])->name('destroy');
            Route::patch('/{plan}/status',              [LearningController::class, 'updateStatus'])->name('status');
            Route::patch('/{plan}/progress',            [LearningController::class, 'updateProgress'])->name('progress');
            Route::post('/{plan}/promote',              [LearningController::class, 'promoteToPortfolio'])->name('promote');

            // Milestones
            Route::post('/{plan}/milestones',           [LearningController::class, 'storeMilestone'])->name('milestones.store');
            Route::post('/{plan}/milestone',            [LearningController::class, 'storeMilestone']);
            Route::patch('/milestones/{milestone}',     [LearningController::class, 'updateMilestone'])->name('milestones.update');
            Route::patch('/milestone/{milestone}/toggle',[LearningController::class, 'updateMilestone']);
            Route::delete('/milestones/{milestone}',    [LearningController::class, 'destroyMilestone'])->name('milestones.destroy');
            Route::delete('/milestone/{milestone}',     [LearningController::class, 'destroyMilestone']);

            // Session Logs
            Route::post('/{plan}/logs',                 [LearningController::class, 'storeLog'])->name('logs.store');
            Route::post('/{plan}/log',                  [LearningController::class, 'storeLog']);
            Route::delete('/logs/{log}',                [LearningController::class, 'destroyLog'])->name('logs.destroy');
        });

        // Settings & Account Security
        Route::get('/settings',           [SettingsController::class, 'index'])->name('settings');
        Route::put('/settings',           [SettingsController::class, 'update'])->name('settings.update');
        Route::put('/settings/password',  [SettingsController::class, 'updatePassword'])->name('settings.password');

        // Contact Messages Inbox
        Route::get('/messages',                    [ContactMessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{message}',          [ContactMessageController::class, 'show'])->name('messages.show');
        Route::patch('/messages/{message}/status', [ContactMessageController::class, 'updateStatus'])->name('messages.status');
        Route::patch('/messages/{message}/note',   [ContactMessageController::class, 'saveNote'])->name('messages.note');
        Route::delete('/messages/{message}',       [ContactMessageController::class, 'destroy'])->name('messages.destroy');
        Route::post('/messages/bulk',              [ContactMessageController::class, 'bulkAction'])->name('messages.bulk');

    });
});