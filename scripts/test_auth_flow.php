<?php
// Simulation d'une requête GET à /dashboard-admin avec Auth
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

try {
    $kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
} catch (\Exception $e) {
    die("Bootstrap error: " . $e->getMessage());
}

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Foundation\Http\Kernel as HttpKernel;

$admin = User::where('email', 'agrivisionholding@gmail.com')->first();

// Authentifier l'utilisateur
Auth::login($admin);

echo "=== Simulation d'accès à /dashboard-admin ===\n\n";

echo "1. Auth::check(): " . (Auth::check() ? 'true' : 'false') . "\n";
echo "2. Auth::user()->email: " . Auth::user()->email . "\n";
echo "3. Auth::guard('web')->user(): " . (Auth::guard('web')->user() ? Auth::guard('web')->user()->email : 'null') . "\n";
echo "4. Auth::user()->hasRole('Administrateur'): " . (Auth::user()->hasRole('Administrateur') ? 'true' : 'false') . "\n";

echo "\n=== Tentative d'exécution du middleware 'role:Administrateur' ===\n\n";

// Simuler l'exécution du middleware
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Exceptions\UnauthorizedException;

$middleware = new RoleMiddleware();
$request = Request::create('/dashboard-admin', 'GET');

try {
    $result = $middleware->handle($request, function() { return 'SUCCESS'; }, 'Administrateur');
    echo "✓ Middleware passed: $result\n";
} catch (UnauthorizedException $e) {
    echo "✗ UnauthorizedException: " . $e->getMessage() . "\n";
    echo "   Code: " . $e->getCode() . "\n";
} catch (\Exception $e) {
    echo "✗ Exception: " . get_class($e) . "\n";
    echo "   Message: " . $e->getMessage() . "\n";
}
