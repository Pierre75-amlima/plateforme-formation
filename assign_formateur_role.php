<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;

$formateur = User::where('email', 'formateur@example.com')->first();
if ($formateur) {
    $role = Role::where('name', 'Formateur')->where('guard_name', 'web')->first();
    if ($role) {
        $formateur->assignRole($role);
        echo "Formateur role assigned\n";
    } else {
        echo "Formateur role not found\n";
    }
} else {
    echo "Formateur not found\n";
}
