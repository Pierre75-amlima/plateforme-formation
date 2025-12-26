<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Auth;

echo "Testing all login types...\n\n";

// Test 1: Admin login
echo "1. Testing Admin login (agrivisionholding@gmail.com / agr1vis@n1):\n";
$adminLogin = Auth::guard('web')->attempt([
    'email' => 'agrivisionholding@gmail.com',
    'password' => 'agr1vis@n1'
]);
echo "   Admin login: " . ($adminLogin ? 'SUCCESS' : 'FAILED') . "\n";
if ($adminLogin) {
    $user = Auth::guard('web')->user();
    echo "   Roles: " . json_encode($user->getRoleNames()) . "\n";
    Auth::guard('web')->logout();
}

// Test 2: Formateur login
echo "\n2. Testing Formateur login (formateur@example.com / password):\n";
$formateurLogin = Auth::guard('web')->attempt([
    'email' => 'formateur@example.com',
    'password' => 'password'
]);
echo "   Formateur login: " . ($formateurLogin ? 'SUCCESS' : 'FAILED') . "\n";
if ($formateurLogin) {
    $user = Auth::guard('web')->user();
    echo "   Roles: " . json_encode($user->getRoleNames()) . "\n";
    Auth::guard('web')->logout();
}

// Test 3: Apprenant login
echo "\n3. Testing Apprenant login (test@example.com / password):\n";
$apprenantLogin = Auth::guard('apprenants')->attempt([
    'email' => 'test@example.com',
    'password' => 'password'
]);
echo "   Apprenant login: " . ($apprenantLogin ? 'SUCCESS' : 'FAILED') . "\n";
if ($apprenantLogin) {
    $user = Auth::guard('apprenants')->user();
    echo "   Roles: " . json_encode($user->getRoleNames()) . "\n";
    Auth::guard('apprenants')->logout();
}

echo "\nLogin testing complete.\n";
