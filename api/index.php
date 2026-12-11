<?php

// Vercel Serverless Entry Point for Laravel
// Ensures writable /tmp cache/storage directories on Vercel's read-only filesystem

$tmpDirs = [
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/views',
    '/tmp/storage/logs',
    '/tmp/storage/app/public',
    '/tmp/storage/app/private',
    '/tmp/storage/app/watermarked',
    '/tmp/bootstrap/cache',
];

foreach ($tmpDirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

// Route Laravel compiled caches & views to writable /tmp on Vercel
if (getenv('VERCEL') || getenv('VERCEL_ENV')) {
    $_ENV['APP_SERVICES_CACHE'] = '/tmp/bootstrap/cache/services.php';
    $_ENV['APP_PACKAGES_CACHE'] = '/tmp/bootstrap/cache/packages.php';
    $_ENV['APP_CONFIG_CACHE']   = '/tmp/bootstrap/cache/config.php';
    $_ENV['APP_ROUTES_CACHE']   = '/tmp/bootstrap/cache/routes.php';
    $_ENV['APP_EVENTS_CACHE']   = '/tmp/bootstrap/cache/events.php';
    $_ENV['VIEW_COMPILED_PATH'] = '/tmp/storage/framework/views';
    $_ENV['CACHE_STORE']        = getenv('CACHE_STORE') ?: 'array';
    $_ENV['SESSION_DRIVER']     = getenv('SESSION_DRIVER') ?: 'cookie';
    $_ENV['LOG_CHANNEL']        = getenv('LOG_CHANNEL') ?: 'stderr';

    foreach ([
        'APP_SERVICES_CACHE', 'APP_PACKAGES_CACHE', 'APP_CONFIG_CACHE',
        'APP_ROUTES_CACHE', 'APP_EVENTS_CACHE', 'VIEW_COMPILED_PATH',
        'CACHE_STORE', 'SESSION_DRIVER', 'LOG_CHANNEL',
    ] as $k) {
        putenv($k . '=' . $_ENV[$k]);
        $_SERVER[$k] = $_ENV[$k];
    }
}

require __DIR__ . '/../public/index.php';
