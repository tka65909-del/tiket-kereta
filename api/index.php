<?php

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
