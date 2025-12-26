<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;

$email = $argv[1] ?? 'pierreamlima040@gmail.com';

echo "Activating formateur account for: $email\n";

$user = User::where('email', $email)->first();
if (! $user) {
    echo "User not found: $email\n";
    exit(1);
}

echo "Before: isActive={$user->isActive}, formateur_status={$user->formateur_status}, verification_code=" . ($user->verification_code ?? 'NULL') . "\n";

// Ensure role exists
try {
    Role::firstOrCreate(['name' => 'Formateur', 'guard_name' => 'web']);
} catch (\Throwable $e) {
    echo "Warning: cannot create/find role Formateur: " . $e->getMessage() . "\n";
}

// Assign role if possible
try {
    if (method_exists($user, 'assignRole')) {
        $user->assignRole('Formateur');
    }
} catch (\Throwable $e) {
    echo "Warning: assignRole failed: " . $e->getMessage() . "\n";
}

$user->isActive = 1;
$user->verification_code = null;
$user->save();

echo "After: isActive={$user->isActive}, formateur_status={$user->formateur_status}, verification_code=" . ($user->verification_code ?? 'NULL') . "\n";
echo "Roles: " . json_encode($user->getRoleNames()) . "\n";

echo "Done.\n";
