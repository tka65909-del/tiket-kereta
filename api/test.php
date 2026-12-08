<?php
echo "PHP VERSION: " . PHP_VERSION . "\n";
echo "Extensions: " . implode(', ', get_loaded_extensions()) . "\n";
echo "Writable /tmp: " . (is_writable('/tmp') ? 'YES' : 'NO') . "\n";

$dbPath = '/tmp/test.sqlite';
touch($dbPath);
echo "SQLite file created: " . (file_exists($dbPath) ? 'YES' : 'NO') . "\n";

// Test loading vendor autoload
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    echo "vendor/autoload.php: EXISTS\n";
} else {
    echo "vendor/autoload.php: MISSING\n";
}
