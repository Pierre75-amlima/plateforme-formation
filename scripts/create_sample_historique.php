<?php
// Script to create sample historique data for testing
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

try {
    $kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
} catch (\Exception $e) {
    die("Bootstrap error: " . $e->getMessage());
}

use App\Models\Historique;
use App\Models\Apprenant;
use App\Models\Cours;
use App\Models\Inscription;
use Carbon\Carbon;

echo "=== Création de données d'historique d'exemple ===\n\n";

// Récupérer un apprenant existant
$apprenant = Apprenant::first();
if (!$apprenant) {
    echo "❌ Aucun apprenant trouvé. Veuillez créer un apprenant d'abord.\n";
    exit(1);
}

echo "Apprenant trouvé: {$apprenant->email}\n";

// Récupérer les cours disponibles
$cours = Cours::where('is_published', true)->get();
if ($cours->isEmpty()) {
    echo "❌ Aucun cours publié trouvé. Veuillez publier des cours d'abord.\n";
    exit(1);
}

echo "Cours disponibles: {$cours->count()}\n";

// Créer des inscriptions si elles n'existent pas
foreach ($cours as $cour) {
    $existingInscription = Inscription::where('user_id', $apprenant->id)
        ->where('cour_id', $cour->id)
        ->first();

    if (!$existingInscription) {
        Inscription::create([
            'user_id' => $apprenant->id,
            'cour_id' => $cour->id,
            'payment_status' => 'completed',
            'date_inscription' => Carbon::now()->subDays(rand(1, 30)),
        ]);
        echo "✓ Inscription créée pour le cours: {$cour->titre}\n";
    }
}

// Supprimer les anciens historiques pour cet apprenant
Historique::where('user_id', $apprenant->id)->delete();
echo "✓ Anciens historiques supprimés\n";

// Créer des historiques d'exemple
$actions = [
    'course_enrolled',
    'video_viewed',
    'document_downloaded',
    'live_session_attended',
    'quiz_completed',
    'certificate_obtained'
];

$details = [
    'video_viewed' => 'Vidéo visionnée complètement',
    'document_downloaded' => 'Document PDF téléchargé',
    'live_session_attended' => 'Participation à la session en direct',
    'quiz_completed' => 'Quiz terminé avec succès',
    'certificate_obtained' => 'Certificat obtenu pour la formation'
];

$createdCount = 0;

foreach ($cours as $cour) {
    // Inscription au cours
    Historique::create([
        'user_id' => $apprenant->id,
        'cour_id' => $cour->id,
        'action' => 'course_enrolled',
        'detail' => 'Inscription à la formation',
        'created_at' => Carbon::now()->subDays(rand(1, 30)),
    ]);
    $createdCount++;

    // Quelques activités d'apprentissage
    $activityCount = rand(3, 8);
    for ($i = 0; $i < $activityCount; $i++) {
        $action = $actions[array_rand($actions)];
        if ($action !== 'course_enrolled') {
            Historique::create([
                'user_id' => $apprenant->id,
                'cour_id' => $cour->id,
                'action' => $action,
                'detail' => $details[$action] ?? $action,
                'activity_type' => in_array($action, ['video_viewed', 'document_downloaded']) ? 'lesson' : 'other',
                'score' => in_array($action, ['quiz_completed']) ? rand(70, 100) : null,
                'duration' => rand(10, 120), // minutes
                'created_at' => Carbon::now()->subDays(rand(0, 30)),
            ]);
            $createdCount++;
        }
    }

    // Marquer certains cours comme terminés
    if (rand(0, 1)) {
        Historique::create([
            'user_id' => $apprenant->id,
            'cour_id' => $cour->id,
            'action' => 'completed',
            'detail' => 'Formation terminée',
            'date_cours_finalise' => Carbon::now()->subDays(rand(0, 7)),
            'created_at' => Carbon::now()->subDays(rand(0, 7)),
        ]);
        $createdCount++;
    }
}

echo "\n✓ {$createdCount} entrées d'historique créées avec succès!\n";

// Vérifier les statistiques
$stats = [
    'total' => Historique::where('user_id', $apprenant->id)->count(),
    'videos' => Historique::where('user_id', $apprenant->id)->where('action', 'video_viewed')->count(),
    'documents' => Historique::where('user_id', $apprenant->id)->where('action', 'document_downloaded')->count(),
    'quizzes' => Historique::where('user_id', $apprenant->id)->where('action', 'quiz_completed')->count(),
    'completed_courses' => Historique::where('user_id', $apprenant->id)->where('action', 'completed')->count(),
];

echo "\n📊 Statistiques créées:\n";
echo "- Total d'activités: {$stats['total']}\n";
echo "- Vidéos vues: {$stats['videos']}\n";
echo "- Documents téléchargés: {$stats['documents']}\n";
echo "- Quiz complétés: {$stats['quizzes']}\n";
echo "- Cours terminés: {$stats['completed_courses']}\n";

echo "\n🎉 Données d'historique prêtes! La page historique ne sera plus vide.\n";
