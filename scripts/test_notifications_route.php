<?php
// Script pour tester la route /notifications
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

try {
    $kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
} catch (\Exception $e) {
    die("Bootstrap error: " . $e->getMessage());
}

use App\Models\Apprenant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Routing\Router;

echo "=== Test de la route /notifications ===\n\n";

// Trouver un apprenant pour les tests
$apprenant = Apprenant::first();
if (!$apprenant) {
    echo "Aucun apprenant trouvé dans la base de données. Création d'un apprenant de test...\n";
    $apprenant = Apprenant::create([
        'nom' => 'Test',
        'prenom' => 'Apprenant',
        'email' => 'test.apprenant@example.com',
        'password' => bcrypt('password'),
        'email_verified_at' => now(),
    ]);
    echo "Apprenant de test créé: {$apprenant->email}\n";
}

echo "Apprenant trouvé: {$apprenant->email}\n";

// Authentifier l'apprenant
Auth::guard('apprenants')->login($apprenant);
echo "Apprenant authentifié avec le guard 'apprenants'\n\n";

try {
    // Créer une requête pour la route /notifications
    $request = Request::create('/notifications', 'GET');

    // Récupérer le router
    $router = $app->make('router');

    // Trouver la route correspondante
    $matchedRoute = $router->getRoutes()->match($request);

    echo "✓ Route trouvée: {$matchedRoute->getName()}\n";
    echo "Action: " . json_encode($matchedRoute->getAction()) . "\n";
    echo "Middleware: " . json_encode($matchedRoute->middleware()) . "\n";

    // Vérifier les middlewares
    $middlewareArray = $matchedRoute->middleware();
    $hasAuthApprenant = false;

    foreach ($middlewareArray as $middleware) {
        if ($middleware === 'auth:apprenants') {
            $hasAuthApprenant = true;
            echo "✓ Middleware 'auth:apprenants' trouvé\n";
            break;
        }
    }

    if (!$hasAuthApprenant) {
        echo "⚠ Aucun middleware 'auth:apprenants' trouvé\n";
    }

    // Tester l'accès à la route
    echo "\n--- Test d'accès à la route ---\n";

    // Simuler une requête HTTP
    $response = $app->handle($request);

    echo "Status Code: " . $response->getStatusCode() . "\n";

    if ($response->getStatusCode() === 200) {
        echo "✓ Route accessible avec succès (pas de 404)\n";
        echo "Contenu de la réponse: " . substr($response->getContent(), 0, 200) . "...\n";
    } else {
        echo "✗ Erreur HTTP: " . $response->getStatusCode() . "\n";
        echo "Contenu de l'erreur: " . $response->getContent() . "\n";
    }

} catch (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e) {
    echo "✗ Route non trouvée (404): " . $e->getMessage() . "\n";
} catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
    echo "✗ Exception HTTP: " . $e->getMessage() . " (Status: " . $e->getStatusCode() . ")\n";
} catch (\Exception $e) {
    echo "✗ Exception générale: " . get_class($e) . "\n";
    echo "   Message: " . $e->getMessage() . "\n";
    echo "   Trace: " . $e->getTraceAsString() . "\n";
}

echo "\n=== Fin du test ===\n";
