<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$email = 'agrivisionholding@gmail.com';
$password = 'agr1vis@n1';

echo "Debug login for: $email\n";

$apprenant = \App\Models\Apprenant::where('email', $email)->first();
if ($apprenant) {
    echo "Apprenant found:\n";
    print_r($apprenant->toArray());
} else {
    echo "No apprenant found.\n";
}

$user = \App\Models\User::where('email', $email)->first();
if ($user) {
    echo "User found:\n";
    $data = $user->toArray();
    // remove large fields
    unset($data['password']);
    print_r($data);
    echo "Password hash (truncated): " . substr($user->password,0,20) . "...\n";
    echo "Hash::check result: ";
    var_export(\Illuminate\Support\Facades\Hash::check($password, $user->password));
    echo "\n";
    echo "isActive: " . ($user->isActive ? '1' : '0') . "\n";
    echo "Roles: " . json_encode($user->getRoleNames()) . "\n";
} else {
    echo "No user found.\n";
}

// Also simulate Auth::attempt
echo "Auth::attempt result: ";
var_export(\Illuminate\Support\Facades\Auth::attempt(['email'=>$email,'password'=>$password]));
echo "\n";
