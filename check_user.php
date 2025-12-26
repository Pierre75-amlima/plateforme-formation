<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::where('email', 'trainer@example.com')->first();

if ($user) {
    echo "User found: " . $user->nom . " " . $user->prenom . "\n";
    echo "Formateur status: " . $user->formateur_status . "\n";
    echo "Has role Formateur: " . ($user->hasRole('Formateur') ? 'Yes' : 'No') . "\n";

    // Assign role if not already assigned
    if (!$user->hasRole('Formateur')) {
        $user->assignRole('Formateur');
        echo "Role 'Formateur' assigned successfully.\n";
    } else {
        echo "User already has the 'Formateur' role.\n";
    }
} else {
    echo "User not found.\n";
}
