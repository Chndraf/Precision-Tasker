<?php

ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');

if (!is_file(__DIR__ . '/../vendor/autoload.php')) {
    error_log('Precision Tasker: Composer autoloader is missing.');
    http_response_code(500);
    exit('Internal Server Error');
}

// Pastikan direktori writeable /tmp tersedia untuk Laravel di environment Vercel
$storageDirs = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
    '/tmp/storage/app/public',
    '/tmp/bootstrap/cache',
];

foreach ($storageDirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Set environment variable untuk cache dan compiled views di /tmp
putenv('VIEW_COMPILED_PATH=/tmp/storage/framework/views');
putenv('APP_CONFIG_CACHE=/tmp/bootstrap/cache/config.php');
putenv('APP_EVENTS_CACHE=/tmp/bootstrap/cache/events.php');
putenv('APP_PACKAGES_CACHE=/tmp/bootstrap/cache/packages.php');
putenv('APP_ROUTES_CACHE=/tmp/bootstrap/cache/routes.php');
putenv('APP_SERVICES_CACHE=/tmp/bootstrap/cache/services.php');

// Jalankan aplikasi Laravel via public/index.php
try {
    require __DIR__ . '/../public/index.php';
} catch (\Throwable $error) {
    error_log('Precision Tasker bootstrap failed: ' . $error::class);
    http_response_code(500);
    echo 'Internal Server Error';
}
