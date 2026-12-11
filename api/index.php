<?php

// Set PGOPTIONS sebelum apapun - libpq butuh ini untuk Neon SNI
// Vercel env vars tersedia via getenv() langsung
$neonEndpoint = getenv('NEON_ENDPOINT_ID') ?: 'ep-nameless-glitter-bivxhfcb';
$pgOptions = 'endpoint=' . $neonEndpoint;

// Set semua cara yang mungkin agar libpq membacanya
putenv('PGOPTIONS=' . $pgOptions);
$_ENV['PGOPTIONS'] = $pgOptions;
$_SERVER['PGOPTIONS'] = $pgOptions;

$dirs = [
    '/tmp/storage/app/public',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/views',
    '/tmp/storage/logs',
    '/tmp/bootstrap/cache',
];
foreach ($dirs as $dir) {
    if (!is_dir($dir)) mkdir($dir, 0755, true);
}

define('LARAVEL_START', microtime(true));
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->useStoragePath('/tmp/storage');
$app->useBootstrapPath('/tmp/bootstrap');

$kernel   = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request  = Illuminate\Http\Request::capture();
$response = $kernel->handle($request);
$response->send();
$kernel->terminate($request, $response);
