<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

$formateur = User::where('email', 'formateur@example.com')->first();
if ($formateur) {
    echo "Formateur roles: " . $formateur->getRoleNames() . "\n";
    echo "Formateur status: " . $formateur->formateur_status . "\n";
} else {
    echo "No formateur found\n";
}
