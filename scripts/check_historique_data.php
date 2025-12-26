<?php
// Script to check historique data in database
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

try {
    $kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
} catch (\Exception $e) {
    die("Bootstrap error: " . $e->getMessage());
}

use App\Models\Historique;
use App\Models\Apprenant;

echo "=== Vérification des données d'historique ===\n\n";

echo "Total d'historiques: " . Historique::count() . "\n\n";

echo "Historiques par action:\n";
$actions = Historique::selectRaw('action, COUNT(*) as count')
    ->groupBy('action')
    ->get();

foreach ($actions as $action) {
    echo "- {$action->action}: {$action->count}\n";
}

echo "\nTotal d'apprenants: " . Apprenant::count() . "\n\n";

echo "Échantillon des derniers historiques:\n";
$recentHistoriques = Historique::with(['cour', 'apprenant'])
    ->orderBy('created_at', 'desc')
    ->limit(5)
    ->get();

foreach ($recentHistoriques as $historique) {
    echo "- ID: {$historique->id}, Action: {$historique->action}, Apprenant: " .
         ($historique->apprenant ? $historique->apprenant->email : 'N/A') .
         ", Cour: " . ($historique->cour ? $historique->cour->titre : 'N/A') .
         ", Date: {$historique->created_at}\n";
}

echo "\n=== Fin de la vérification ===\n";
