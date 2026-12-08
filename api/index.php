<?php

// DEBUG: tampilkan versi PHP dulu
if (isset($_GET['phpinfo'])) {
    echo 'PHP Version: ' . PHP_VERSION . '<br>';
    echo 'PHP Major: ' . PHP_MAJOR_VERSION . '<br>';
    phpinfo();
    exit;
}

// Initialize SQLite database for Vercel serverless environment
$dbPath = '/tmp/database.sqlite';
if (!file_exists($dbPath)) {
    touch($dbPath);
}

// Set environment variables for SQLite
putenv('DB_CONNECTION=sqlite');
putenv('DB_DATABASE=' . $dbPath);

// Forward Vercel requests to normal index.php
require __DIR__ . '/../public/index.php';
