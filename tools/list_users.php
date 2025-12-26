<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "ENV DB_DATABASE: " . env('DB_DATABASE') . PHP_EOL;
echo "config sqlite database: " . config('database.connections.sqlite.database') . PHP_EOL;

$users = \App\Models\User::all();
echo "Users count: " . $users->count() . PHP_EOL;
foreach ($users as $u) {
    echo "- id: {$u->id}, email: {$u->email}, isActive: {$u->isActive}, roles: " . json_encode($u->getRoleNames()) . PHP_EOL;
}

$apprenants = \App\Models\Apprenant::all();
echo "Apprenants count: " . $apprenants->count() . PHP_EOL;
foreach ($apprenants as $a) {
    echo "- id: {$a->id}, email: {$a->email}" . PHP_EOL;
}
