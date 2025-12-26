<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\Apprenant;
use App\Models\Historique;

$app = require_once 'bootstrap/app.php';

$app->make(Kernel::class)->bootstrap();

echo "Testing registration logging...\n";

// Create a test apprenant
$apprenant = Apprenant::create([
    'nom' => 'Test',
    'prenom' => 'User',
    'email' => 'test' . time() . '@example.com',
    'password' => \Illuminate\Support\Facades\Hash::make('password'),
]);

echo "Apprenant created: " . $apprenant->id . "\n";

// Check if historique entry was created
$historique = Historique::where('user_id', $apprenant->id)
    ->where('action', 'user_registered')
    ->first();

if ($historique) {
    echo "Historique entry found:\n";
    echo "Action: " . $historique->action . "\n";
    echo "Detail: " . $historique->detail . "\n";
    echo "Activity Type: " . $historique->activity_type . "\n";
    echo "Is Completed: " . ($historique->is_completed ? 'Yes' : 'No') . "\n";
    echo "Progress: " . $historique->progress_percentage . "%\n";
} else {
    echo "No historique entry found for user_registered\n";
}

echo "Total historiques for this user: " . Historique::where('user_id', $apprenant->id)->count() . "\n";
