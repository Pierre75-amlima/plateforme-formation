<?php
require_once __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Middleware\RoleMiddleware;
use Symfony\Component\HttpFoundation\Request;

$admin = User::where('email', 'agrivisionholding@gmail.com')->first();

echo "=== Admin User ===\n";
echo "Email: " . $admin->email . "\n";
echo "isActive: " . $admin->isActive . "\n";
echo "Roles: " . json_encode($admin->getRoleNames()->toArray()) . "\n\n";

// Simuler l'authentification
Auth::login($admin);

echo "=== After Auth::login ===\n";
echo "Auth::check(): " . (Auth::check() ? 'true' : 'false') . "\n";
echo "Auth::user(): " . (Auth::user() ? Auth::user()->email : 'null') . "\n";
echo "Auth::user()->hasRole('Administrateur'): " . (Auth::user()->hasRole('Administrateur') ? 'true' : 'false') . "\n";
echo "Auth::user()->getRoleNames(): " . json_encode(Auth::user()->getRoleNames()->toArray()) . "\n\n";

// Tester le middleware
echo "=== Testing RoleMiddleware ===\n";
$middleware = new RoleMiddleware();
$request = new Request();

try {
    // Simule l'exécution du middleware avec le paramètre 'Administrateur'
    $response = $middleware->handle($request, function() { return 'OK'; }, 'Administrateur');
    echo "Middleware result: " . $response . "\n";
} catch (\Exception $e) {
    echo "Exception: " . get_class($e) . "\n";
    echo "Message: " . $e->getMessage() . "\n";
}
