<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Apprenant;
use Illuminate\Support\Facades\Hash;

$apprenant = Apprenant::factory()->create([
    'email' => 'test@example.com',
    'password' => Hash::make('password')
]);

echo "Apprenant created with email: " . $apprenant->email . "\n";
