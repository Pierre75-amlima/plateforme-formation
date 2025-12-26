<?php
// Script pour capturer l'exception exacte levée par les routes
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
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Routing\Router;

$admin = User::where('email', 'agrivisionholding@gmail.com')->first();

echo "=== Test des routes protégées ===\n\n";

// Authentifier l'utilisateur
Auth::login($admin);

echo "Admin authentifié: {$admin->email}\n";
echo "hasRole('Administrateur'): " . ($admin->hasRole('Administrateur') ? 'true' : 'false') . "\n\n";

// Routes à tester
$routes_to_test = [
    ['name' => 'Tableau de bord', 'url' => '/dashboard-admin', 'method' => 'GET'],
    ['name' => 'Suivi des progrès', 'url' => '/admin/progress', 'method' => 'GET'],
    ['name' => 'Gérer les publications', 'url' => '/admin/courses/pending', 'method' => 'GET'],
];

// Récupérer le router
$router = $app->make('router');

foreach ($routes_to_test as $route_test) {
    echo "--- Test: {$route_test['name']} ({$route_test['url']}) ---\n";
    
    try {
        // Créer une requête
        $request = Request::create($route_test['url'], $route_test['method']);
        
        // Récupérer la route - utiliser la bonne signature
        $matchedRoute = $router->getRoutes()->match($request);
        
        echo "Route found: {$matchedRoute->getName()}\n";
        echo "Action: " . json_encode($matchedRoute->getAction()) . "\n";
        echo "Middleware: " . json_encode($matchedRoute->middleware()) . "\n";
        
        // Essayer d'exécuter le middleware role:Administrateur manuellement
        $middlewareArray = $matchedRoute->middleware();
        
        $hasRoleMiddleware = false;
        foreach ($middlewareArray as $middleware) {
            if (strpos($middleware, 'role:') !== false) {
                $hasRoleMiddleware = true;
                echo "Middleware trouvé: $middleware\n";
                
                // Extraire le rôle
                preg_match('/role:(.+)/', $middleware, $matches);
                if (isset($matches[1])) {
                    $role = $matches[1];
                    echo "Rôle demandé: $role\n";
                    echo "Admin hasRole('$role'): " . ($admin->hasRole($role) ? 'true' : 'false') . "\n";
                }
            }
        }
        
        if (!$hasRoleMiddleware) {
            echo "Pas de middleware role: trouvé\n";
        }
        
        echo "✓ Route accessible\n";
        
    } catch (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e) {
        echo "✗ Route not found: " . $e->getMessage() . "\n";
    } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
        echo "✗ HTTP Exception: " . $e->getMessage() . " (Status: " . $e->getStatusCode() . ")\n";
    } catch (\Exception $e) {
        echo "✗ Exception: " . get_class($e) . "\n";
        echo "   Message: " . $e->getMessage() . "\n";
    }
    
    echo "\n";
}
