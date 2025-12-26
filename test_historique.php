<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\Historique;
use App\Models\User;

$app = require_once 'bootstrap/app.php';

$app->make(Kernel::class)->bootstrap();

echo "Testing Historique model...\n";

$user = User::first();

if ($user) {
    echo "User ID: " . $user->id . PHP_EOL;
    $historiques = Historique::where('user_id', $user->id)->get();
    echo "Historiques for user: " . $historiques->count() . PHP_EOL;
    foreach ($historiques as $h) {
        echo "Action: " . $h->action . ', Cour ID: ' . $h->cour_id . PHP_EOL;
    }
} else {
    echo "No user found\n";
}

echo "Total historiques: " . Historique::count() . "\n";
