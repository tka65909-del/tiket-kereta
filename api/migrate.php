<?php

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

$action = $_GET['action'] ?? 'migrate';

echo "<pre>";

if ($action === 'migrate') {
    echo "=== RUNNING MIGRATE ===\n";
    $artisan->call('migrate', ['--force' => true]);
    echo $artisan->output();
    echo "\nMigrate done! Now open: <a href='/migrate-db-now?action=seed'>/migrate-db-now?action=seed</a>";

} elseif ($action === 'seed') {
    echo "=== RUNNING SEED (users only) ===\n";
    $artisan->call('db:seed', ['--class' => 'UserSeeder', '--force' => true]);
    echo $artisan->output();
    echo "\nUsers done! Now open: <a href='/migrate-db-now?action=trains'>/migrate-db-now?action=trains</a>";

} elseif ($action === 'trains') {
    echo "=== RUNNING TRAIN SEEDER ===\n";
    $artisan->call('db:seed', ['--class' => 'TrainSeeder', '--force' => true]);
    echo $artisan->output();
    echo "\nALL DONE! Database ready.";
}

echo "</pre>";
