<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

try {
    $kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
} catch (\Exception $e) {
    die("Bootstrap error: " . $e->getMessage());
}

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Foundation\Http\Kernel as HttpKernel;

$admin = User::where('email', 'agrivisionholding@gmail.com')->first();

try {
    $request = Request::create('/dashboard-admin', 'GET');
    $request->setUserResolver(function () use ($admin) {
        return $admin;
    });
    
    Auth::login($admin);
    
    $httpKernel = $app->make(HttpKernel::class);
    $response = $httpKernel->handle($request);
    
    echo "Status: " . $response->getStatusCode() . "\n";
    
} catch (\Throwable $e) {
    echo "Exception: " . get_class($e) . "\n";
    echo "Message: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " (line " . $e->getLine() . ")\n\n";
    echo "Stack trace:\n";
    echo $e->getTraceAsString();
}
