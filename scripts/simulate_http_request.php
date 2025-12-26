<?php
// Simulation complète d'une requête HTTP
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

// Créer une session
$admin = User::where('email', 'agrivisionholding@gmail.com')->first();

echo "=== Simulation d'une requête HTTP authentifiée ===\n\n";

// 1. Créer une requête
$request = Request::create('/dashboard-admin', 'GET');

// 2. Simuler une session avec l'utilisateur authentifié
$request->setUserResolver(function () use ($admin) {
    return $admin;
});

// 3. Vérifier l'auth
Auth::login($admin);

echo "Avant la requête:\n";
echo "  Auth::check(): " . (Auth::check() ? 'true' : 'false') . "\n";
echo "  Auth::user(): " . (Auth::user() ? Auth::user()->email : 'null') . "\n";

// 4. Exécuter la requête à travers le kernel HTTP
echo "\nExécution de la requête à travers le kernel...\n\n";

try {
    $httpKernel = $app->make(HttpKernel::class);
    $response = $httpKernel->handle($request);
    
    echo "✓ Requête exécutée avec succès\n";
    echo "  Status: " . $response->getStatusCode() . "\n";
    echo "  Content length: " . strlen($response->getContent()) . " bytes\n";
    
    // Vérifier si c'est une erreur 403
    if ($response->getStatusCode() === 403) {
        echo "  ✗ Erreur 403 détectée!\n";
        echo "  Content: " . substr($response->getContent(), 0, 200) . "...\n";
    }
    
} catch (\Exception $e) {
    echo "✗ Exception: " . get_class($e) . "\n";
    echo "  Message: " . $e->getMessage() . "\n";
    echo "  Code: " . $e->getCode() . "\n";
}
