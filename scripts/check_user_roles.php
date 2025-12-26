<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$email = $argv[1] ?? 'agrivisionholding@gmail.com';
echo "Checking user: $email\n";
$user = User::where('email', $email)->first();
if (! $user) {
    echo "User not found\n";
    exit(1);
}
echo "id: {$user->id}\n";
echo "email: {$user->email}\n";
echo "isActive: {$user->isActive}\n";
echo "formateur_status: {$user->formateur_status}\n";
if (method_exists($user, 'getRoleNames')) {
    echo "roles: " . json_encode($user->getRoleNames()) . "\n";
} else {
    echo "roles: permission package not present or method missing\n";
}
exit(0);
