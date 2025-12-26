<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Apprenant;

$apprenant = Apprenant::first();
if ($apprenant) {
    echo "Apprenant roles: " . $apprenant->getRoleNames() . "\n";
    echo "Has Apprenant role: " . ($apprenant->hasRole('Apprenant') ? 'true' : 'false') . "\n";
} else {
    echo "No apprenant found\n";
}
