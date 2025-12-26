<?php
// Script to create sample quiz data for testing
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

try {
    $kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
} catch (\Exception $e) {
    die("Bootstrap error: " . $e->getMessage());
}

use App\Models\Quiz;
use App\Models\Cours;
use App\Models\Module;
use App\Models\Leçon;

echo "=== Création de données de quiz d'exemple ===\n\n";

// Supprimer les anciens quiz
Quiz::truncate();
echo "✓ Anciens quiz supprimés\n";

// Récupérer les cours publiés
$cours = Cours::where('is_published', true)->get();
if ($cours->isEmpty()) {
    echo "❌ Aucun cours publié trouvé. Veuillez publier des cours d'abord.\n";
    exit(1);
}

echo "Cours publiés trouvés: {$cours->count()}\n";

// Questions d'exemple
$sampleQuestions = [
    [
        'question' => 'Quelle est la fonction principale du HTML ?',
        'options' => ['Créer des styles visuels', 'Structurer le contenu web', 'Gérer les interactions utilisateur', 'Stocker des données'],
        'correct_answers' => [1], // Index 1: "Structurer le contenu web"
        'time_limit' => 30,
        'passing_score' => 70,
        'max_attempts' => 3,
    ],
    [
        'question' => 'Quel sélecteur CSS permet de sélectionner tous les éléments d\'une classe ?',
        'options' => ['#id', '.class', 'element', '*'],
        'correct_answers' => [1], // Index 1: ".class"
        'time_limit' => 30,
        'passing_score' => 70,
        'max_attempts' => 3,
    ],
    [
        'question' => 'Quelle méthode JavaScript permet d\'ajouter un élément à la fin d\'un tableau ?',
        'options' => ['push()', 'pop()', 'shift()', 'unshift()'],
        'correct_answers' => [0], // Index 0: "push()"
        'time_limit' => 30,
        'passing_score' => 70,
        'max_attempts' => 3,
    ],
    [
        'question' => 'Quel élément HTML est utilisé pour créer un lien hypertexte ?',
        'options' => ['<div>', '<p>', '<a>', '<span>'],
        'correct_answers' => [2], // Index 2: "<a>"
        'time_limit' => 30,
        'passing_score' => 70,
        'max_attempts' => 3,
    ],
    [
        'question' => 'Quelle propriété CSS contrôle l\'espacement entre les lignes de texte ?',
        'options' => ['margin', 'padding', 'line-height', 'text-align'],
        'correct_answers' => [2], // Index 2: "line-height"
        'time_limit' => 30,
        'passing_score' => 70,
        'max_attempts' => 3,
    ],
];

$createdCount = 0;

foreach ($cours as $cour) {
    // Récupérer les modules du cours
    $modules = Module::where('cour_id', $cour->id)->get();

    if ($modules->isEmpty()) {
        echo "⚠️ Aucun module trouvé pour le cours: {$cour->titre}\n";
        continue;
    }

    foreach ($modules as $module) {
        // Récupérer les leçons du module
        $lecons = Leçon::where('module_id', $module->id)->where('is_published', true)->get();

        if ($lecons->isEmpty()) {
            echo "⚠️ Aucune leçon publiée trouvée pour le module: {$module->titre}\n";
            continue;
        }

        // Créer 1-2 quiz par module
        $quizCount = rand(1, 2);
        for ($i = 0; $i < $quizCount; $i++) {
            $questionData = $sampleQuestions[array_rand($sampleQuestions)];
            $lecon = $lecons->random();

            Quiz::create([
                'question' => $questionData['question'],
                'options' => json_encode($questionData['options']),
                'correct_answers' => json_encode($questionData['correct_answers']),
                'lecon_id' => $lecon->id,
                'cour_id' => $cour->id,
                'module_id' => $module->id,
                'time_limit' => $questionData['time_limit'],
                'is_active' => true,
                'passing_score' => $questionData['passing_score'],
                'max_attempts' => $questionData['max_attempts'],
            ]);

            $createdCount++;
            echo "✓ Quiz créé pour le module: {$module->titre}\n";
        }
    }
}

echo "\n✓ {$createdCount} quiz créés avec succès!\n";

if ($createdCount > 0) {
    echo "\n📊 Statistiques des quiz:\n";
    $totalQuizzes = Quiz::count();
    $activeQuizzes = Quiz::where('is_active', true)->count();

    echo "- Total de quiz: {$totalQuizzes}\n";
    echo "- Quiz actifs: {$activeQuizzes}\n";

    // Afficher quelques exemples
    $examples = Quiz::take(3)->get();
    echo "\n📝 Exemples de questions:\n";
    foreach ($examples as $quiz) {
        echo "- {$quiz->question}\n";
    }
}

echo "\n🎉 Quiz d'exemple prêts! Les apprenants peuvent maintenant passer des quiz.\n";
