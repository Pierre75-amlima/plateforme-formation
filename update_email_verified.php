<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$apprenant = \App\Models\Apprenant::where('email', 'pierreamlima040@gmail.com')->first();
if ($apprenant) {
    $apprenant->email_verified_at = now();
    $apprenant->save();
    echo "Email verified at updated successfully for " . $apprenant->email . "\n";
} else {
    echo "Apprenant not found\n";
}
