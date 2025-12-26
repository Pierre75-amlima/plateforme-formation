<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

echo "Listing formateurs (pending/approved) and their activation status:\n";

$users = User::whereIn('formateur_status', ['pending','approved'])
    ->select('id','email','nom','prenom','formateur_status','verification_code','isActive')
    ->orderBy('created_at','desc')
    ->get();

if ($users->isEmpty()) {
    echo "No formateurs with pending/approved status found.\n";
    exit(0);
}

foreach ($users as $u) {
    echo "- id: {$u->id}, email: {$u->email}, name: {$u->prenom} {$u->nom}, status: {$u->formateur_status}, isActive: {$u->isActive}, verification_code: " . ($u->verification_code ?? 'NULL') . "\n";
}

echo "Done.\n";
