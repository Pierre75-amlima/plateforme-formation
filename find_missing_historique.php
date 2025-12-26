<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\Apprenant;
use App\Models\Historique;

$app = require_once 'bootstrap/app.php';

$app->make(Kernel::class)->bootstrap();

echo "Finding apprenants without user_registered historique...\n";

$apprenantsWithoutHistorique = Apprenant::whereDoesntHave('historiques', function($q) {
    $q->where('action', 'user_registered');
})->get();

echo "Apprenants without user_registered historique: " . $apprenantsWithoutHistorique->count() . "\n";

foreach ($apprenantsWithoutHistorique as $apprenant) {
    echo "ID: " . $apprenant->id . ", Email: " . $apprenant->email . "\n";

    // Create the missing historique
    Historique::create([
        'user_id' => $apprenant->id,
        'cour_id' => null,
        'action' => 'user_registered',
        'detail' => 'Inscription générale à la plateforme',
        'activity_type' => 'registration',
        'is_completed' => true,
        'progress_percentage' => 100,
        'completed_at' => $apprenant->created_at, // Use the apprenant's creation date
    ]);

    echo "Created missing historique for apprenant ID: " . $apprenant->id . "\n";
}

echo "Done.\n";
