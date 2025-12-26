<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Apprenant;
use Illuminate\Support\Facades\Hash;

$apprenants = Apprenant::all();

foreach ($apprenants as $apprenant) {
    $apprenant->password = Hash::make('password');
    $apprenant->save();
}

echo "All apprenant passwords updated to 'password'.\n";
