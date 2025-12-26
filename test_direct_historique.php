<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\Historique;

$app = require_once 'bootstrap/app.php';

$app->make(Kernel::class)->bootstrap();

echo "Testing direct Historique create...\n";

try {
    $h = Historique::create([
        'user_id' => 1,
        'action' => 'user_registered',
        'detail' => 'test direct create'
    ]);
    echo "Created: " . $h->id . "\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
