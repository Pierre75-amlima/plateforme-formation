<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

$u = User::whereNotNull('photo')->first();
if (!$u) {
    echo "No user with photo found\n";
    exit(0);
}

echo "photo: " . $u->photo . PHP_EOL;
echo "photo_url: " . $u->photo_url . PHP_EOL;

// Also show the file exists check
$path = __DIR__ . '/../storage/app/public/' . ltrim($u->photo, '/');
if (file_exists($path)) {
    echo "file_exists: yes (" . $path . ")" . PHP_EOL;
} else {
    echo "file_exists: no (" . $path . ")" . PHP_EOL;
}
