<?php

require_once __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Middleware\AdminOrApprenant;

echo "=== Testing AdminOrApprenant Middleware ===\n\n";

// Test 1: No authentication
echo "Test 1: No authentication\n";
$request = Request::create('/historique', 'GET');
$middleware = new AdminOrApprenant();
$response = $middleware->handle($request, function($req) {
    return response('OK');
});
echo "Status: " . $response->getStatusCode() . "\n";
echo "Redirect to: " . ($response->getStatusCode() == 302 ? $response->getTargetUrl() : 'N/A') . "\n\n";

// Test 2: Simulate apprenant authentication
echo "Test 2: Apprenant authentication\n";
Auth::shouldReceive('guard')->with('apprenants')->andReturn(Mockery::mock([
    'check' => true,
    'user' => (object)['id' => 1, 'email' => 'apprenant@test.com']
]));
Auth::shouldReceive('guard')->with('web')->andReturn(Mockery::mock([
    'check' => false,
    'user' => null
]));

$request = Request::create('/historique', 'GET');
$middleware = new AdminOrApprenant();
$response = $middleware->handle($request, function($req) {
    return response('OK');
});
echo "Status: " . $response->getStatusCode() . "\n";
echo "Response: " . $response->getContent() . "\n\n";

// Test 3: Simulate admin authentication
echo "Test 3: Admin authentication\n";
Auth::shouldReceive('guard')->with('apprenants')->andReturn(Mockery::mock([
    'check' => false,
    'user' => null
]));
Auth::shouldReceive('guard')->with('web')->andReturn(Mockery::mock([
    'check' => true,
    'user' => (object)['id' => 2, 'email' => 'admin@test.com', 'formateur_status' => 'admin']
]));

$request = Request::create('/historique', 'GET');
$middleware = new AdminOrApprenant();
$response = $middleware->handle($request, function($req) {
    return response('OK');
});
echo "Status: " . $response->getStatusCode() . "\n";
echo "Response: " . $response->getContent() . "\n\n";

// Test 4: Simulate non-admin user authentication
echo "Test 4: Non-admin user authentication\n";
Auth::shouldReceive('guard')->with('apprenants')->andReturn(Mockery::mock([
    'check' => false,
    'user' => null
]));
Auth::shouldReceive('guard')->with('web')->andReturn(Mockery::mock([
    'check' => true,
    'user' => (object)['id' => 3, 'email' => 'user@test.com', 'formateur_status' => 'formateur']
]));

$request = Request::create('/historique', 'GET');
$middleware = new AdminOrApprenant();
$response = $middleware->handle($request, function($req) {
    return response('OK');
});
echo "Status: " . $response->getStatusCode() . "\n";
echo "Redirect to: " . ($response->getStatusCode() == 302 ? $response->getTargetUrl() : 'N/A') . "\n\n";

echo "=== Middleware Tests Completed ===\n";
