<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../bootstrap/app.php';

use Illuminate\Support\Facades\Auth;
use App\Models\User;

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Récupérer l'admin
$admin = User::where('email', 'agrivisionholding@gmail.com')->first();

if (!$admin) {
    echo "Admin not found!\n";
    exit(1);
}

echo "Admin: {$admin->email}\n";
echo "isActive: {$admin->isActive}\n";

// Vérifier les rôles
$roles = $admin->getRoleNames();
echo "Rôles: " . json_encode($roles->toArray()) . "\n";

// Test hasRole
echo "hasRole('Administrateur'): " . ($admin->hasRole('Administrateur') ? 'true' : 'false') . "\n";
echo "hasRole('Admin'): " . ($admin->hasRole('Admin') ? 'true' : 'false') . "\n";

// Tester si l'utilisateur peut accéder aux routes admin
echo "\n--- Simulation de vérification de middleware ---\n";

// Authentifier l'utilisateur manuellement pour la session
Auth::login($admin);

// Vérifier si hasRole retourne true pour le middleware
$hasRole = $admin->hasRole('Administrateur');
echo "After Auth::login - hasRole('Administrateur'): " . ($hasRole ? 'true' : 'false') . "\n";

if ($hasRole) {
    echo "\n✓ L'utilisateur devrait accéder aux routes protégées par 'role:Administrateur'\n";
} else {
    echo "\n✗ L'utilisateur NE PEUT PAS accéder aux routes protégées par 'role:Administrateur'\n";
}

// Lister tous les rôles disponibles dans le système
echo "\n--- Tous les rôles dans le système ---\n";
$allRoles = \Spatie\Permission\Models\Role::all();
foreach ($allRoles as $role) {
    echo "- {$role->name}\n";
}

echo "\n--- Rôles de l'admin en base (permissions table) ---\n";
$adminRoles = $admin->roles()->get();
foreach ($adminRoles as $role) {
    echo "- ID: {$role->id}, Name: {$role->name}\n";
}
