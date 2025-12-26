<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

echo "Testing remember me functionality for apprenants...\n\n";

// Create a mock request with remember = true
$request = new Request();
$request->merge(['remember' => true]);

// Test apprenant login with remember
$apprenant = \App\Models\Apprenant::where('email', 'test@example.com')->first();
if ($apprenant && \Hash::check('password', $apprenant->password)) {
    if (method_exists($apprenant, 'hasRole') && $apprenant->hasRole('Apprenant')) {
        Auth::guard('apprenants')->login($apprenant, $request->boolean('remember'));
        echo "Apprenant login with remember: SUCCESS\n";
        echo "User authenticated: " . (Auth::guard('apprenants')->check() ? 'YES' : 'NO') . "\n";
        echo "Remember token set: " . (!empty($apprenant->fresh()->remember_token) ? 'YES' : 'NO') . "\n";
        Auth::guard('apprenants')->logout();
    } else {
        echo "Apprenant does not have the required role.\n";
    }
} else {
    echo "Apprenant credentials invalid.\n";
}

// Test without remember
$request2 = new Request();
$request2->merge(['remember' => false]);

$apprenant2 = \App\Models\Apprenant::where('email', 'test@example.com')->first();
if ($apprenant2 && \Hash::check('password', $apprenant2->password)) {
    if (method_exists($apprenant2, 'hasRole') && $apprenant2->hasRole('Apprenant')) {
        Auth::guard('apprenants')->login($apprenant2, $request2->boolean('remember'));
        echo "Apprenant login without remember: SUCCESS\n";
        echo "User authenticated: " . (Auth::guard('apprenants')->check() ? 'YES' : 'NO') . "\n";
        echo "Remember token set: " . (!empty($apprenant2->fresh()->remember_token) ? 'YES' : 'NO') . "\n";
        Auth::guard('apprenants')->logout();
    }
}

echo "\nRemember me test complete.\n";
