<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = \App\Models\User::where('email', 'agrivisionholding@gmail.com')->first();

if ($user) {
    $user->isActive = 1;
    $user->save();
    echo 'Admin activated.';
} else {
    echo 'Admin not found.';
}
