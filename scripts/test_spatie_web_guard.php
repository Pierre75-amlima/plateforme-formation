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
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

$admin = User::where('email', 'agrivisionholding@gmail.com')->first();

echo "=== Test de la configuration Spatie pour le guard 'web' ===\n\n";

echo "1. getRoleNames():\n";
$roleNames = $admin->getRoleNames();
echo "   " . json_encode($roleNames->toArray()) . "\n";

echo "\n2. Roles via relation directe:\n";
$roles = $admin->roles()->get();
echo "   " . json_encode($roles->pluck('name')->toArray()) . "\n";

echo "\n3. hasRole('Administrateur'):\n";
echo "   " . ($admin->hasRole('Administrateur') ? 'true' : 'false') . "\n";

echo "\n4. hasAnyRole(['Administrateur']):\n";
echo "   " . ($admin->hasAnyRole(['Administrateur']) ? 'true' : 'false') . "\n";

echo "\n5. Vérifier la table roles et model_has_roles:\n";
$userRole = \DB::table('model_has_roles')
    ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
    ->where('model_has_roles.model_id', $admin->id)
    ->select('roles.*', 'model_has_roles.model_id')
    ->get();
    
foreach ($userRole as $row) {
    echo "   - Role: {$row->name} (id: {$row->id}, guard: {$row->guard_name})\n";
}

echo "\n6. Test du trait HasRoles:\n";
echo "   Classe utilisée pour les rôles: " . get_class($admin->roles()) . "\n";
echo "   Provider utilisé: " . config('auth.providers.users.model') . "\n";
echo "   Guard par défaut: " . config('auth.defaults.guard') . "\n";
