<?php

require_once 'vendor/autoload.php';

use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Models\User;
use App\Models\Apprenant;

// Test login for different user types
$users = [
    'admin' => [
        'email' => 'xkshlerin@example.org',
        'password' => 'password',
        'expected_redirect' => '/dashboard-admin'
    ],
    'apprenant' => [
        'email' => 'test1762505807@example.com',
        'password' => 'password',
        'expected_redirect' => '/formation'
    ],
    'formateur' => [
        'email' => 'formateur@example.com',
        'password' => 'password',
        'expected_redirect' => '/dashboard-trainer'
    ]
];

foreach ($users as $type => $credentials) {
    echo "Testing login for $type...\n";

    // Create request
    $request = new Request();
    $request->merge([
        'email' => $credentials['email'],
        'password' => $credentials['password']
    ]);

    // Create controller and call login
    $controller = new AuthController();
    $response = $controller->login($request);

    // Check response
    if ($response->getStatusCode() == 200) {
        $data = json_decode($response->getContent(), true);
        echo "Login successful for $type\n";
        echo "Redirect URL: " . ($data['redirect'] ?? 'N/A') . "\n";
        echo "Expected: " . $credentials['expected_redirect'] . "\n";
        if (($data['redirect'] ?? '') == $credentials['expected_redirect']) {
            echo "✓ Redirect matches expected\n";
        } else {
            echo "✗ Redirect does not match expected\n";
        }
    } else {
        echo "Login failed for $type with status " . $response->getStatusCode() . "\n";
        echo "Response: " . $response->getContent() . "\n";
    }

    echo "\n";
}

// Verify roles
echo "Verifying roles...\n";
$adminUser = User::where('formateur_status', 'admin')->first();
if ($adminUser && $adminUser->hasRole('Administrateur')) {
    echo "✓ Admin user has Administrateur role\n";
} else {
    echo "✗ Admin user missing Administrateur role\n";
}

$formateurUser = User::where('email', 'formateur@example.com')->first();
if ($formateurUser && $formateurUser->hasRole('Formateur')) {
    echo "✓ Formateur user has Formateur role\n";
} else {
    echo "✗ Formateur user missing Formateur role\n";
}

$apprenantUser = Apprenant::where('email', 'test1762505807@example.com')->first();
if ($apprenantUser && $apprenantUser->hasRole('Apprenant')) {
    echo "✓ Apprenant user has Apprenant role\n";
} else {
    echo "✗ Apprenant user missing Apprenant role\n";
}
