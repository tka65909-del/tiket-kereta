<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Buat direktori yang diperlukan Laravel di /tmp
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

// Setup SQLite
$dbPath = '/tmp/database.sqlite';
$isNewDb = !file_exists($dbPath) || filesize($dbPath) === 0;
if (!file_exists($dbPath)) touch($dbPath);

// Set env
putenv('DB_CONNECTION=sqlite');
putenv('DB_DATABASE=' . $dbPath);
$_ENV['DB_CONNECTION']    = 'sqlite';
$_ENV['DB_DATABASE']      = $dbPath;
$_SERVER['DB_CONNECTION'] = 'sqlite';
$_SERVER['DB_DATABASE']   = $dbPath;

define('LARAVEL_START', microtime(true));

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

$app->useStoragePath('/tmp/storage');
$app->useBootstrapPath('/tmp/bootstrap');

// Jalankan migration jika database baru/kosong
if ($isNewDb) {
    $artisan = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $artisan->call('migrate', ['--force' => true]);
    $artisan->call('db:seed', ['--force' => true]);
    $artisan->terminate();
}

$kernel   = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request  = Illuminate\Http\Request::capture();
$response = $kernel->handle($request);
$response->send();
$kernel->terminate($request, $response);
