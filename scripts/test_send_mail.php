<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Notification;
use App\Notifications\CodeVerificationFormateur;
use App\Models\User;

echo "Starting mail test...\n";

// Diagnostics: afficher quelques valeurs de config/env avant d'essayer l'envoi
echo "ENV MAIL_URL: " . (getenv('MAIL_URL') === false ? 'false' : getenv('MAIL_URL')) . "\n";
echo "config('mail.default'): " . config('mail.default') . "\n";
echo "config('mail.mailers.smtp.url'): " . (config('mail.mailers.smtp.url') ?? 'null') . "\n";
echo "config('mail.mailers.smtp.host'): " . (config('mail.mailers.smtp.host') ?? 'null') . "\n";
echo "config('mail.mailers.smtp.transport'): " . (config('mail.mailers.smtp.transport') ?? 'null') . "\n";
echo "getenv('MAIL_HOST'): " . (getenv('MAIL_HOST') === false ? 'false' : getenv('MAIL_HOST')) . "\n";
echo "_ENV MAIL_HOST: " . (isset($_ENV['MAIL_HOST']) ? $_ENV['MAIL_HOST'] : 'not-set') . "\n";
echo "_SERVER MAIL_HOST: " . (isset($_SERVER['MAIL_HOST']) ? $_SERVER['MAIL_HOST'] : 'not-set') . "\n";
echo "config('mail.mailers.smtp.encryption'): " . (config('mail.mailers.smtp.encryption') ?? 'null') . "\n";

// Afficher autres variables d'environnement mail
$mailVars = ['MAIL_MAILER','MAIL_HOST','MAIL_PORT','MAIL_USERNAME','MAIL_PASSWORD','MAIL_ENCRYPTION','MAIL_URL'];
foreach ($mailVars as $v) {
    echo "$v (getenv): " . (getenv($v) === false ? 'false' : getenv($v)) . "\n";
}


try {
    // Utilise Notification::route pour imiter l'appel en production
    $user = new User([
        'nom' => 'Test',
        'prenom' => 'Test',
        'email' => 'test@example.com',
    ]);

    Notification::route('mail', 'hounsouabel24@gmail.com')
        ->notify(new CodeVerificationFormateur($user, 'ABC123'));

    echo "Notification attempt finished without exception.\n";
} catch (\Throwable $e) {
    echo "Exception during notification:\n";
    echo get_class($e) . ': ' . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}

echo "Done.\n";
