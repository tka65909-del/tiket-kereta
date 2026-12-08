<?php

// Tampilkan semua error
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Test basic PHP
if (isset($_GET['test'])) {
    echo 'PHP OK: ' . PHP_VERSION;
    exit;
}

$dbPath = '/tmp/database.sqlite';

if (!file_exists($dbPath)) {
    touch($dbPath);
}

putenv('DB_CONNECTION=sqlite');
putenv('DB_DATABASE=' . $dbPath);
$_ENV['DB_CONNECTION'] = 'sqlite';
$_ENV['DB_DATABASE'] = $dbPath;
$_SERVER['DB_CONNECTION'] = 'sqlite';
$_SERVER['DB_DATABASE'] = $dbPath;

require __DIR__ . '/../public/index.php';
