<?php

// Debug mode - akses ?phpinfo=1 untuk lihat error
if (isset($_GET['phpinfo'])) {
    echo 'PHP Version: ' . PHP_VERSION;
    exit;
}

$dbPath = '/tmp/database.sqlite';

// Buat file SQLite jika belum ada
if (!file_exists($dbPath)) {
    touch($dbPath);
}

// Set env untuk SQLite
putenv('DB_CONNECTION=sqlite');
putenv('DB_DATABASE=' . $dbPath);
$_ENV['DB_CONNECTION'] = 'sqlite';
$_ENV['DB_DATABASE'] = $dbPath;
$_SERVER['DB_CONNECTION'] = 'sqlite';
$_SERVER['DB_DATABASE'] = $dbPath;

// Forward ke Laravel
require __DIR__ . '/../public/index.php';
