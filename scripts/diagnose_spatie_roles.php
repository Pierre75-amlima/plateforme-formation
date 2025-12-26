<?php
// Script pour diagnostiquer le problème de rôles Spatie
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

echo "=== Diagnostic des rôles Spatie ===\n\n";

// 1. Vérifier les rôles en base
echo "1. Tous les rôles en base:\n";
$roles = Role::all();
foreach ($roles as $role) {
    echo "   - ID: {$role->id}, Name: {$role->name}, Guard: {$role->guard_name}\n";
}

if ($roles->isEmpty()) {
    echo "   ⚠️ AUCUN RÔLE EN BASE!\n";
}

echo "\n";

// 2. Vérifier l'admin user
echo "2. Utilisateur admin:\n";
$admin = User::where('email', 'agrivisionholding@gmail.com')->first();
if (!$admin) {
    echo "   ✗ Admin not found\n";
    exit(1);
}

echo "   Email: {$admin->email}\n";
echo "   isActive: {$admin->isActive}\n";
echo "   getRoleNames(): " . json_encode($admin->getRoleNames()->toArray()) . "\n";

// 3. Vérifier les rôles en base de l'admin
echo "\n3. Rôles en base (table model_has_roles):\n";
$adminRoles = \Illuminate\Support\Facades\DB::table('model_has_roles')
    ->where('model_id', $admin->id)
    ->where('model_type', 'App\\Models\\User')
    ->get();

foreach ($adminRoles as $row) {
    echo "   - model_id: {$row->model_id}, role_id: {$row->role_id}\n";
}

if ($adminRoles->isEmpty()) {
    echo "   ⚠️ L'admin n'a AUCUN RÔLE assigné en base!\n";
}

echo "\n";

// 4. Test hasAnyRole()
echo "4. Vérifications hasRole/hasAnyRole:\n";
echo "   hasRole('Administrateur'): " . ($admin->hasRole('Administrateur') ? 'true' : 'false') . "\n";
echo "   hasRole('Admin'): " . ($admin->hasRole('Admin') ? 'true' : 'false') . "\n";
echo "   hasAnyRole(['Administrateur']): " . ($admin->hasAnyRole(['Administrateur']) ? 'true' : 'false') . "\n";

echo "\n";

// 5. Vider le cache Spatie
echo "5. Tentative de vidage du cache Spatie:\n";
try {
    \Spatie\Permission\Models\Permission::flushCache();
    echo "   ✓ Cache Spatie vidé\n";
} catch (\Exception $e) {
    echo "   ✗ Erreur: " . $e->getMessage() . "\n";
}

echo "\n";

// 6. Ré-tester après vidage du cache
echo "6. Ré-test après vidage du cache:\n";
$admin->refresh();
echo "   getRoleNames(): " . json_encode($admin->getRoleNames()->toArray()) . "\n";
echo "   hasRole('Administrateur'): " . ($admin->hasRole('Administrateur') ? 'true' : 'false') . "\n";
