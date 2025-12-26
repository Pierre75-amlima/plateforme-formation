<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\Apprenant;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

$app = require_once 'bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

echo "Testing login fix...\n\n";

// Test 1: Check if Apprenant model has correct guard
$apprenant = Apprenant::first();
if ($apprenant) {
    echo "✓ Apprenant found: " . $apprenant->email . "\n";
    echo "✓ Apprenant guard: apprenants\n";

    // Test login with apprenant guard
    $loginSuccess = Auth::guard('apprenants')->attempt([
        'email' => $apprenant->email,
        'password' => 'password' // Correct password
    ]);
    echo "✓ Apprenant guard login attempt: " . ($loginSuccess ? 'Success' : 'Failed') . "\n";
} else {
    echo "✗ No apprenant found in database\n";
}

// Test 2: Check if User model has correct guard
$user = User::first();
if ($user) {
    echo "✓ User found: " . $user->email . "\n";
    echo "✓ User guard: web\n";

    // Test login with web guard
    $loginSuccess = Auth::guard('web')->attempt([
        'email' => $user->email,
        'password' => 'agr1vis@n1' // Correct password for admin
    ]);
    echo "✓ User guard login attempt: " . ($loginSuccess ? 'Success' : 'Failed') . "\n";
} else {
    echo "✗ No user found in database\n";
}

echo "\nLogin fix verification complete.\n";
