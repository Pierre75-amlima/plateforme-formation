<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Apprenant;
use Spatie\Permission\Models\Role;

$apprenant = Apprenant::first();
if ($apprenant) {
    echo "Apprenant roles: " . $apprenant->getRoleNames() . "\n";
    echo "Has Apprenant role: " . ($apprenant->hasRole('Apprenant') ? 'true' : 'false') . "\n";

    // Assign the role if not present
    if (!$apprenant->hasRole('Apprenant')) {
        $role = Role::where('name', 'Apprenant')->where('guard_name', 'apprenants')->first();
        if ($role) {
            $apprenant->assignRole($role);
            echo "Role assigned successfully\n";
        } else {
            echo "Role 'Apprenant' not found\n";
        }
    }
} else {
    echo "No apprenant found\n";
}
