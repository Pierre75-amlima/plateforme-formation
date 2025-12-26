<?php

require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo 'DB connected' . PHP_EOL;

$user = App\Models\User::where('email', 'agrivisionholding@gmail.com')->first();

echo $user ? 'User exists' : 'User not found';

?>
