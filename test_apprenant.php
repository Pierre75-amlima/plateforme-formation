<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\Apprenant;

$app = require_once 'bootstrap/app.php';

$app->make(Kernel::class)->bootstrap();

echo "Testing Apprenant model...\n";

$user = Apprenant::first();

if ($user) {
    echo "User found: " . $user->nom . " " . $user->prenom . "\n";
    echo "Photo URL: " . ($user->photo_url ?: 'NULL') . "\n";
} else {
    echo "No user found\n";
}

echo "Total apprenants: " . Apprenant::count() . "\n";
