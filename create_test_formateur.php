<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

$formateur = User::create([
    'nom' => 'Test',
    'prenom' => 'Formateur',
    'email' => 'formateur@example.com',
    'telephone' => '123456789',
    'password' => Hash::make('password'),
    'isActive' => true,
    'formateur_status' => 'approved',
]);

// Assign the Formateur role
$role = Role::where('name', 'Formateur')->where('guard_name', 'web')->first();
if ($role) {
    $formateur->assignRole($role);
    echo "Formateur role assigned\n";
} else {
    echo "Formateur role not found\n";
}

echo "Formateur created with email: " . $formateur->email . "\n";
