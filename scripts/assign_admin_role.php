<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

try {
    $kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
} catch (\Exception $e) {
    die("Bootstrap error: " . $e->getMessage());
}

use App\Models\User;
use Spatie\Permission\Models\Role;

$admin = User::where('email', 'agrivisionholding@gmail.com')->first();

echo "=== Assignation du rôle 'Admin' comme test ===\n\n";

echo "Avant:\n";
echo "Rôles: " . json_encode($admin->getRoleNames()->toArray()) . "\n";

// Créer le rôle Admin s'il n'existe pas
try {
    $adminRole = Role::firstOrCreate([
        'name' => 'Admin',
        'guard_name' => 'web',
    ]);
    echo "Rôle 'Admin' créé ou trouvé\n";
} catch (\Exception $e) {
    echo "Erreur création rôle: " . $e->getMessage() . "\n";
    exit(1);
}

// Assigner le rôle
try {
    $admin->assignRole('Admin');
    echo "\nRôle 'Admin' assigné à l'admin\n";
} catch (\Exception $e) {
    echo "Erreur assignation: " . $e->getMessage() . "\n";
    exit(1);
}

// Rafraîchir et vérifier
$admin->refresh();
echo "\nAprès:\n";
echo "Rôles: " . json_encode($admin->getRoleNames()->toArray()) . "\n";

echo "\n✓ Test terminé. Rechargez le navigateur et retestez les routes.\n";
echo "Si ça fonctionne maintenant, le problème vient du cache Spatie des rôles.\n";
