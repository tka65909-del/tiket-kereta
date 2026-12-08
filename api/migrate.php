<?php

// One-time migration script - DELETE AFTER USE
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

$artisan = $app->make(Illuminate\Contracts\Console\Kernel::class);

echo "<pre>";
echo "=== MIGRATE ===\n";
$artisan->call('migrate', ['--force' => true]);
echo $artisan->output();

echo "\n=== SEED ===\n";
$artisan->call('db:seed', ['--force' => true]);
echo $artisan->output();

echo "\nDONE!</pre>";
