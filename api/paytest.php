<?php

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

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

echo "<pre>";

if ($action === 'paid' && $id) {
    $affected = \Illuminate\Support\Facades\DB::table('bookings')
        ->where('id', (int)$id)
        ->update(['status' => 'paid', 'updated_at' => now()]);
    echo "Updated $affected rows → id=$id status=paid\n";

} elseif ($action === 'cleanup') {
    // Hapus booking pending duplikat yang menumpuk (id 14-34)
    $affected = \Illuminate\Support\Facades\DB::table('bookings')
        ->whereIn('id', range(14, 34))
        ->where('status', 'pending')
        ->delete();
    echo "Deleted $affected duplicate pending bookings (id 14-34)\n";

} else {
    $bookings = \Illuminate\Support\Facades\DB::table('bookings')
        ->select('id','status','user_id')
        ->orderBy('id')
        ->get();
    echo "BOOKINGS:\n";
    foreach ($bookings as $b) {
        echo "  id={$b->id} status={$b->status} user_id={$b->user_id}\n";
    }
    echo "\nActions:\n";
    echo "  ?action=paid&id=X  → set booking X to paid\n";
    echo "  ?action=cleanup    → delete pending bookings id 14-34\n";
}

echo "</pre>";
