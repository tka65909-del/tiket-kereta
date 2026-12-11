<?php

// Test update booking status langsung
$neonEndpoint = 'ep-nameless-glitter-bivxhfcb';
putenv('PGOPTIONS=endpoint=' . $neonEndpoint);
$_ENV['PGOPTIONS'] = 'endpoint=' . $neonEndpoint;

$dirs = ['/tmp/storage/app/public','/tmp/storage/framework/cache/data','/tmp/storage/framework/sessions','/tmp/storage/framework/views','/tmp/storage/logs','/tmp/bootstrap/cache'];
foreach ($dirs as $dir) { if (!is_dir($dir)) mkdir($dir, 0755, true); }

define('LARAVEL_START', microtime(true));
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->useStoragePath('/tmp/storage');
$app->useBootstrapPath('/tmp/bootstrap');
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$id = $_GET['id'] ?? null;
echo "<pre>";
if (!$id) {
    // Tampilkan semua booking
    $bookings = \Illuminate\Support\Facades\DB::table('bookings')->select('id','status','user_id')->get();
    echo "BOOKINGS:\n";
    foreach ($bookings as $b) {
        echo "  id={$b->id} status={$b->status} user_id={$b->user_id}\n";
    }
    echo "\nUntuk update: ?id=NOMOR_ID\n";
} else {
    // Update status
    $affected = \Illuminate\Support\Facades\DB::table('bookings')
        ->where('id', (int)$id)
        ->update(['status' => 'paid', 'updated_at' => now()]);
    echo "Updated $affected rows for id=$id\n";
    echo "New status: " . \Illuminate\Support\Facades\DB::table('bookings')->where('id',$id)->value('status') . "\n";
}
echo "</pre>";
