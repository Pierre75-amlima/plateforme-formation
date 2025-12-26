<?php
// Script pour tester les API endpoints des notifications
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

try {
    $kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
} catch (\Exception $e) {
    die("Bootstrap error: " . $e->getMessage());
}

use App\Models\Apprenant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Routing\Router;

echo "=== Test des API endpoints des notifications ===\n\n";

// Trouver un apprenant pour les tests
$apprenant = Apprenant::first();
if (!$apprenant) {
    echo "Aucun apprenant trouvé dans la base de données. Création d'un apprenant de test...\n";
    $apprenant = Apprenant::create([
        'nom' => 'Test',
        'prenom' => 'Apprenant',
        'email' => 'test.apprenant@example.com',
        'password' => bcrypt('password'),
        'email_verified_at' => now(),
    ]);
    echo "Apprenant de test créé: {$apprenant->email}\n";
}

echo "Apprenant trouvé: {$apprenant->email}\n";

// Authentifier l'apprenant
Auth::guard('apprenants')->login($apprenant);
echo "Apprenant authentifié avec le guard 'apprenants'\n\n";

// Créer quelques notifications de test si nécessaire
$existingNotifications = $apprenant->notifications()->count();
echo "Notifications existantes: {$existingNotifications}\n";

if ($existingNotifications === 0) {
    echo "Création de notifications de test...\n";
    $apprenant->notify(new \App\Notifications\RegistrationConfirmationNotification($apprenant));
    $apprenant->notify(new \App\Notifications\CourseSubmissionConfirmationNotification($apprenant, 'Cours Test'));
    echo "Notifications de test créées.\n";
}

echo "\n--- Test 1: Récupération des notifications ---\n";

try {
    $request = Request::create('/api/notifications', 'GET');
    $response = $app->handle($request);

    echo "Status Code: " . $response->getStatusCode() . "\n";

    if ($response->getStatusCode() === 200) {
        $data = json_decode($response->getContent(), true);
        echo "✓ API accessible\n";
        echo "Nombre de notifications: " . count($data['notifications']['data']) . "\n";
        echo "Nombre non lues: " . $data['unread_count'] . "\n";

        if (count($data['notifications']['data']) > 0) {
            $firstNotification = $data['notifications']['data'][0];
            echo "Première notification ID: " . $firstNotification['id'] . "\n";
            $testNotificationId = $firstNotification['id'];
        }
    } else {
        echo "✗ Erreur API: " . $response->getStatusCode() . "\n";
        echo "Contenu: " . $response->getContent() . "\n";
    }
} catch (\Exception $e) {
    echo "✗ Exception: " . $e->getMessage() . "\n";
}

echo "\n--- Test 2: Marquer une notification comme lue ---\n";

if (isset($testNotificationId)) {
    try {
        $request = Request::create("/api/notifications/{$testNotificationId}/read", 'POST');
        $response = $app->handle($request);

        echo "Status Code: " . $response->getStatusCode() . "\n";

        if ($response->getStatusCode() === 200) {
            echo "✓ Notification marquée comme lue\n";
        } else {
            echo "✗ Erreur: " . $response->getStatusCode() . "\n";
            echo "Contenu: " . $response->getContent() . "\n";
        }
    } catch (\Exception $e) {
        echo "✗ Exception: " . $e->getMessage() . "\n";
    }
} else {
    echo "⚠ Aucune notification pour tester le marquage comme lu\n";
}

echo "\n--- Test 3: Marquer toutes les notifications comme lues ---\n";

try {
    $request = Request::create('/api/notifications/mark-all-read', 'POST');
    $response = $app->handle($request);

    echo "Status Code: " . $response->getStatusCode() . "\n";

    if ($response->getStatusCode() === 200) {
        echo "✓ Toutes les notifications marquées comme lues\n";
    } else {
        echo "✗ Erreur: " . $response->getStatusCode() . "\n";
        echo "Contenu: " . $response->getContent() . "\n";
    }
} catch (\Exception $e) {
    echo "✗ Exception: " . $e->getMessage() . "\n";
}

echo "\n--- Test 4: Supprimer une notification ---\n";

if (isset($testNotificationId)) {
    try {
        $request = Request::create("/api/notifications/{$testNotificationId}", 'DELETE');
        $response = $app->handle($request);

        echo "Status Code: " . $response->getStatusCode() . "\n";

        if ($response->getStatusCode() === 200) {
            echo "✓ Notification supprimée\n";
        } else {
            echo "✗ Erreur: " . $response->getStatusCode() . "\n";
            echo "Contenu: " . $response->getContent() . "\n";
        }
    } catch (\Exception $e) {
        echo "✗ Exception: " . $e->getMessage() . "\n";
    }
} else {
    echo "⚠ Aucune notification pour tester la suppression\n";
}

echo "\n=== Fin des tests API ===\n";
