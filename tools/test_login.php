<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$request = Illuminate\Http\Request::create('/login','POST', [
    'email' => 'agrivisionholding@gmail.com',
    'password' => 'agr1vis@n1',
]);

 $controller = app()->make(\App\Http\Controllers\AuthController::class);
 $response = $controller->login($request);

http_response_code($response->getStatusCode());
echo $response->getContent();
