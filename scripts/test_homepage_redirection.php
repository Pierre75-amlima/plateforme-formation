<?php
// Test script for homepage redirection based on authentication status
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
use Illuminate\Foundation\Http\Kernel as HttpKernel;

echo "=== Test de redirection de la page d'accueil ===\n\n";

// Test 1: Accès sans authentification
echo "Test 1: Accès à '/' sans authentification\n";
Auth::guard('apprenants')->logout();
Auth::logout();

$request = Request::create('/', 'GET');
$kernel = app(HttpKernel::class);
$response = $kernel->handle($request);

echo "Status: " . $response->getStatusCode() . "\n";
if ($response->isRedirect()) {
    echo "Redirection vers: " . $response->getTargetUrl() . "\n";
} else {
    echo "Contenu rendu: HomePage (non-redirection)\n";
}
echo "\n";

// Test 2: Accès avec authentification apprenant
echo "Test 2: Accès à '/' avec authentification apprenant\n";
$apprenant = Apprenant::first(); // Prendre le premier apprenant disponible
if ($apprenant) {
    Auth::guard('apprenants')->login($apprenant);
    echo "Apprenant connecté: " . $apprenant->email . "\n";

    $request = Request::create('/', 'GET');
    $response = $kernel->handle($request);

    echo "Status: " . $response->getStatusCode() . "\n";
    if ($response->isRedirect()) {
        echo "Redirection vers: " . $response->getTargetUrl() . "\n";
        if ($response->getTargetUrl() === url('/dashboard-apprenant')) {
            echo "✓ Redirection correcte vers le dashboard apprenant\n";
        } else {
            echo "✗ Redirection incorrecte\n";
        }
    } else {
        echo "✗ Aucune redirection détectée - ERREUR\n";
    }
} else {
    echo "✗ Aucun apprenant trouvé dans la base de données\n";
}
echo "\n";

// Test 3: Déconnexion et accès à '/'
echo "Test 3: Déconnexion et accès à '/'\n";
Auth::guard('apprenants')->logout();
Auth::logout();

$request = Request::create('/', 'GET');
$response = $kernel->handle($request);

echo "Status: " . $response->getStatusCode() . "\n";
if ($response->isRedirect()) {
    echo "Redirection vers: " . $response->getTargetUrl() . "\n";
    echo "✗ Redirection inattendue après déconnexion\n";
} else {
    echo "Contenu rendu: HomePage (correct après déconnexion)\n";
    echo "✓ Comportement correct\n";
}
echo "\n";

// Test 4: Vérification de l'accès direct au dashboard apprenant
echo "Test 4: Accès direct à '/dashboard-apprenant' avec authentification\n";
if ($apprenant) {
    Auth::guard('apprenants')->login($apprenant);
    $request = Request::create('/dashboard-apprenant', 'GET');
    $response = $kernel->handle($request);

    echo "Status: " . $response->getStatusCode() . "\n";
    if ($response->getStatusCode() === 200) {
        echo "✓ Accès au dashboard apprenant réussi\n";
    } else {
        echo "✗ Problème d'accès au dashboard apprenant\n";
    }
} else {
    echo "✗ Impossible de tester l'accès au dashboard (aucun apprenant)\n";
}
echo "\n";

// Test 5: Accès au dashboard sans authentification
echo "Test 5: Accès à '/dashboard-apprenant' sans authentification\n";
Auth::guard('apprenants')->logout();
Auth::logout();

$request = Request::create('/dashboard-apprenant', 'GET');
$response = $kernel->handle($request);

echo "Status: " . $response->getStatusCode() . "\n";
if ($response->isRedirect()) {
    echo "Redirection vers: " . $response->getTargetUrl() . "\n";
    echo "✓ Protection du dashboard fonctionnelle\n";
} else {
    echo "✗ Accès non autorisé au dashboard - FAILLE DE SÉCURITÉ\n";
}

echo "\n=== Fin des tests ===\n";
