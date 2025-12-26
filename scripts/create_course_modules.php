<?php
// Script to create sample modules and lessons for course ID 2
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

try {
    $kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
} catch (\Exception $e) {
    die("Bootstrap error: " . $e->getMessage());
}

use App\Models\Cours;
use App\Models\Module;
use App\Models\Leçon;

echo "=== Création de modules et leçons pour le cours ID 2 ===\n\n";

// Vérifier que le cours existe
$course = Cours::find(2);
if (!$course) {
    echo "❌ Cours ID 2 non trouvé\n";
    exit(1);
}

echo "📚 Cours trouvé: {$course->titre}\n";

// Vérifier s'il y a déjà des modules
$existingModules = Module::where('cour_id', 2)->count();
if ($existingModules > 0) {
    echo "⚠️  Des modules existent déjà pour ce cours ({$existingModules} modules)\n";
    echo "Voulez-vous les supprimer et recréer ? (Ce script ne le fait pas automatiquement)\n\n";
    exit(0);
}

// Créer des modules pour le cours "Introduction au Développement Web"
$modulesData = [
    [
        'titre' => 'Les bases du HTML',
        'ordre' => 1,
        'description' => 'Apprendre les fondamentaux du langage HTML',
        'lecons' => [
            [
                'titre' => 'Qu\'est-ce que le HTML ?',
                'contenu' => 'video',
                'description' => 'Introduction au langage HTML et à ses principes de base',
                'duree' => '15:00',
                'ordre' => 1,
                'is_published' => true
            ],
            [
                'titre' => 'Structure d\'une page HTML',
                'contenu' => 'video',
                'description' => 'Comprendre la structure de base d\'une page web',
                'duree' => '20:00',
                'ordre' => 2,
                'is_published' => true
            ],
            [
                'titre' => 'Les balises essentielles',
                'contenu' => 'document',
                'description' => 'Guide des balises HTML les plus importantes',
                'duree' => null,
                'ordre' => 3,
                'is_published' => true
            ]
        ]
    ],
    [
        'titre' => 'CSS pour le style',
        'ordre' => 2,
        'description' => 'Maîtriser les feuilles de style CSS',
        'lecons' => [
            [
                'titre' => 'Introduction au CSS',
                'contenu' => 'video',
                'description' => 'Les principes de base des feuilles de style',
                'duree' => '18:00',
                'ordre' => 1,
                'is_published' => true
            ],
            [
                'titre' => 'Sélecteurs et propriétés',
                'contenu' => 'video',
                'description' => 'Comment cibler et styliser les éléments HTML',
                'duree' => '25:00',
                'ordre' => 2,
                'is_published' => true
            ],
            [
                'titre' => 'Mise en page avec Flexbox',
                'contenu' => 'video',
                'description' => 'Créer des layouts modernes avec Flexbox',
                'duree' => '30:00',
                'ordre' => 3,
                'is_published' => true
            ]
        ]
    ],
    [
        'titre' => 'JavaScript interactif',
        'ordre' => 3,
        'description' => 'Ajouter de l\'interactivité avec JavaScript',
        'lecons' => [
            [
                'titre' => 'Premiers pas en JavaScript',
                'contenu' => 'video',
                'description' => 'Introduction au langage JavaScript',
                'duree' => '22:00',
                'ordre' => 1,
                'is_published' => true
            ],
            [
                'titre' => 'DOM et événements',
                'contenu' => 'video',
                'description' => 'Manipuler le DOM et gérer les événements utilisateur',
                'duree' => '28:00',
                'ordre' => 2,
                'is_published' => true
            ],
            [
                'titre' => 'Projet pratique : Formulaire interactif',
                'contenu' => 'video',
                'description' => 'Créer un formulaire avec validation JavaScript',
                'duree' => '35:00',
                'ordre' => 3,
                'is_published' => true
            ]
        ]
    ]
];

$createdModules = 0;
$createdLessons = 0;

foreach ($modulesData as $moduleData) {
    // Créer le module
    $module = Module::create([
        'cour_id' => 2,
        'titre' => $moduleData['titre'],
        'ordre' => $moduleData['ordre'],
        'description' => $moduleData['description'],
        'is_published' => true
    ]);

    echo "✓ Module créé: {$module->titre}\n";
    $createdModules++;

    // Créer les leçons
    foreach ($moduleData['lecons'] as $leconData) {
        Leçon::create([
            'module_id' => $module->id,
            'titre' => $leconData['titre'],
            'contenu' => $leconData['contenu'],
            'description' => $leconData['description'],
            'duree' => $leconData['duree'],
            'ordre' => $leconData['ordre'],
            'is_published' => $leconData['is_published']
        ]);

        echo "  - Leçon créée: {$leconData['titre']} ({$leconData['contenu']})\n";
        $createdLessons++;
    }
}

echo "\n🎉 Création terminée!\n";
echo "- Modules créés: {$createdModules}\n";
echo "- Leçons créées: {$createdLessons}\n\n";

// Vérifier le résultat
$finalCourse = Cours::with(['module.lecons'])->find(2);
echo "📊 Vérification finale:\n";
echo "- Cours: {$finalCourse->titre}\n";
echo "- Modules: {$finalCourse->module->count()}\n";

$totalLessons = 0;
foreach ($finalCourse->module as $module) {
    echo "- Module '{$module->titre}': {$module->lecons->count()} leçons\n";
    $totalLessons += $module->lecons->count();
}
echo "- Total des leçons: {$totalLessons}\n\n";

echo "✅ Le cours ID 2 a maintenant du contenu et devrait s'afficher correctement!\n";
echo "🔄 Rafraîchissez la page http://127.0.0.1:8000/cour/2 pour voir les changements.\n";
