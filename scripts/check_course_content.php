<?php
// Script to check course content for debugging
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

echo "=== Vérification du contenu du cours ID 2 ===\n\n";

$course = Cours::with(['module.lecons', 'user'])->find(2);

if (!$course) {
    echo "❌ Cours ID 2 non trouvé\n";
    exit(1);
}

echo "📚 Cours trouvé:\n";
echo "- Titre: {$course->titre}\n";
echo "- Publié: " . ($course->is_published ? 'Oui' : 'Non') . "\n";
echo "- Formateur: {$course->user->nom} {$course->user->prenom}\n";
echo "- Modules: {$course->module->count()}\n\n";

if ($course->module->isEmpty()) {
    echo "⚠️  Aucun module trouvé pour ce cours.\n";
    echo "💡 Solution: Créez des modules pour ce cours via l'interface d'administration.\n\n";

    // Vérifier s'il y a des modules dans la base de données
    $allModules = Module::all();
    echo "📊 Total des modules dans la base: {$allModules->count()}\n";

    if ($allModules->count() > 0) {
        echo "📋 Liste des modules existants:\n";
        foreach ($allModules as $mod) {
            echo "- ID: {$mod->id}, Titre: {$mod->titre}, Cour ID: {$mod->cour_id}\n";
        }
    }
} else {
    echo "📖 Modules du cours:\n";
    foreach ($course->module->sortBy('ordre') as $module) {
        echo "\n  📂 Module: {$module->titre} (Ordre: {$module->ordre})\n";
        echo "     Leçons: {$module->lecons->count()}\n";

        if ($module->lecons->isEmpty()) {
            echo "     ⚠️  Aucune leçon dans ce module\n";
        } else {
            foreach ($module->lecons as $lecon) {
                echo "     - {$lecon->titre} ({$lecon->contenu}) - Publié: " . ($lecon->is_published ? 'Oui' : 'Non') . "\n";
            }
        }
    }
}

echo "\n=== Statistiques générales ===\n";
echo "- Total des cours: " . Cours::count() . "\n";
echo "- Cours publiés: " . Cours::where('is_published', true)->count() . "\n";
echo "- Total des modules: " . Module::count() . "\n";
echo "- Total des leçons: " . Leçon::count() . "\n";
echo "- Leçons publiées: " . Leçon::where('is_published', true)->count() . "\n";

echo "\n🎯 Diagnostic:\n";
if ($course->module->isEmpty()) {
    echo "- Le cours n'a pas de modules associés\n";
    echo "- Vérifiez que des modules ont été créés pour ce cours\n";
} else {
    $totalLessons = $course->module->sum(function($module) {
        return $module->lecons->count();
    });
    $publishedLessons = $course->module->sum(function($module) {
        return $module->lecons->where('is_published', true)->count();
    });

    echo "- Modules présents: {$course->module->count()}\n";
    echo "- Leçons totales: {$totalLessons}\n";
    echo "- Leçons publiées: {$publishedLessons}\n";

    if ($totalLessons === 0) {
        echo "- Aucun contenu de leçon trouvé\n";
    } elseif ($publishedLessons === 0) {
        echo "- Les leçons existent mais ne sont pas publiées\n";
    }
}

echo "\n=== Actions recommandées ===\n";
if ($course->module->isEmpty()) {
    echo "1. Connectez-vous en tant que formateur/admin\n";
    echo "2. Allez dans la gestion des cours\n";
    echo "3. Créez des modules pour le cours '{$course->titre}'\n";
    echo "4. Ajoutez des leçons (vidéos, documents) dans chaque module\n";
    echo "5. Publiez les leçons\n";
} elseif ($course->module->sum(fn($m) => $m->lecons->count()) === 0) {
    echo "1. Ajoutez des leçons dans les modules existants\n";
    echo "2. Publiez les leçons\n";
} else {
    echo "1. Vérifiez que les leçons sont publiées\n";
    echo "2. Rafraîchissez la page du cours\n";
}
