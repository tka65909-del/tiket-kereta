<?php

ini_set('display_errors', '1');
error_reporting(E_ALL);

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

// DEBUG: test koneksi Neon langsung via PDO sebelum Laravel boot
if (isset($_GET['dbtest'])) {
    $endpointId = getenv('NEON_ENDPOINT_ID');
    $host       = getenv('DB_HOST');
    $port       = getenv('DB_PORT') ?: 5432;
    $dbname     = getenv('DB_DATABASE');
    $user       = getenv('DB_USERNAME');
    $pass       = getenv('DB_PASSWORD');

    echo "<pre>";
    echo "NEON_ENDPOINT_ID: $endpointId\n";
    echo "DB_HOST: $host\n";

    // Coba koneksi dengan options=endpoint
    $dsn = "pgsql:host={$host};port={$port};dbname={$dbname};sslmode=require;options=endpoint%3D{$endpointId}";
    echo "DSN: $dsn\n\n";

    try {
        $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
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
