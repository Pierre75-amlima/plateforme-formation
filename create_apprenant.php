<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$apprenant = \App\Models\Apprenant::create([
    'nom' => 'Test',
    'prenom' => 'User',
    'email' => 'test@example.com',
    'password' => \Hash::make('password'),
    'telephone' => '123456789',
    'photo_url' => null,
]);

$apprenant->assignRole('Apprenant');

echo 'Apprenant created and role assigned.';
