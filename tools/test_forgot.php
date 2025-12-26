<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::factory()->create();
$status = Illuminate\Support\Facades\Password::sendResetLink(['email' => $user->email]);
var_export($status);
echo PHP_EOL;
// Show whether notification exists in DB password_reset_tokens
$token = \DB::table('password_reset_tokens')->where('email', $user->email)->value('token');
var_export((bool)$token);
echo PHP_EOL;
