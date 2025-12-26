<?php
// Simulation avec affichage de l'erreur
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

echo "=== Simulation de requête avec capture d'erreur ===\n\n";

try {
    $request = Request::create('/dashboard-admin', 'GET');
    $request->setUserResolver(function () use ($admin) {
        return $admin;
    });
    
    Auth::login($admin);
    
    $httpKernel = $app->make(HttpKernel::class);
    $response = $httpKernel->handle($request);
    
    echo "Status: " . $response->getStatusCode() . "\n\n";
    
    if ($response->getStatusCode() >= 400) {
        $content = $response->getContent();
        
        // Chercher le message d'erreur dans le HTML
        if (preg_match('/<pre[^>]*>(.*?)<\/pre>/is', $content, $matches)) {
            echo "Error details:\n";
            echo strip_tags(html_entity_decode($matches[1])) . "\n";
        } elseif (preg_match('/"message":\s*"([^"]+)"/', $content, $matches)) {
            echo "JSON Error: " . $matches[1] . "\n";
        } else {
            echo "Content preview:\n";
            echo substr($content, 0, 500) . "\n...";
        }
    }
    
} catch (\Exception $e) {
    echo "Exception: " . get_class($e) . "\n";
    echo "Message: " . $e->getMessage() . "\n";
}
