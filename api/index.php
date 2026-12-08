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

// Set PGOPTIONS sebelum apapun dijalankan
// Ini satu-satunya cara agar libpq lama bisa konek ke Neon
$endpointId = getenv('NEON_ENDPOINT_ID');
if ($endpointId) {
    $pgOptions = 'endpoint=' . $endpointId;
    putenv('PGOPTIONS=' . $pgOptions);
    $_ENV['PGOPTIONS']    = $pgOptions;
    $_SERVER['PGOPTIONS'] = $pgOptions;
    // Set juga di process environment level
    if (function_exists('apache_setenv')) {
        apache_setenv('PGOPTIONS', $pgOptions);
    }
}

define('LARAVEL_START', microtime(true));
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->useStoragePath('/tmp/storage');
$app->useBootstrapPath('/tmp/bootstrap');

// DEBUG: test koneksi langsung
if (isset($_GET['dbtest'])) {
    $host   = getenv('DB_HOST');
    $port   = getenv('DB_PORT') ?: 5432;
    $dbname = getenv('DB_DATABASE');
    $user   = getenv('DB_USERNAME');
    $pass   = getenv('DB_PASSWORD');

    echo "<pre>";
    echo "PGOPTIONS: " . getenv('PGOPTIONS') . "\n";
    echo "DB_HOST: $host\n";

    $dsn = "pgsql:host={$host};port={$port};dbname={$dbname};sslmode=require";
    echo "DSN: $dsn\n\n";

    try {
        $pdo  = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $stmt = $pdo->query("SELECT count(*) FROM users");
        echo "CONNECTION OK! Users count: " . $stmt->fetchColumn() . "\n";
    } catch (Exception $e) {
        echo "ERROR: " . $e->getMessage() . "\n";
    }
    echo "</pre>";
    exit;
}

$kernel   = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request  = Illuminate\Http\Request::capture();
$response = $kernel->handle($request);
$response->send();
$kernel->terminate($request, $response);
