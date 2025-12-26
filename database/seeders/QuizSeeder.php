<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Quiz;
use App\Models\Cours;

class QuizSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer le premier cours disponible
        $cours = Cours::first();

        if ($cours) {
            Quiz::create([
                'question' => 'Quelle est la principale fonction de l\'agriculture de précision ?',
                'options' => json_encode([
                    'Augmenter les rendements sans considération environnementale',
                    'Utiliser des technologies pour optimiser l\'utilisation des ressources',
                    'Réduire uniquement les coûts de main-d\'œuvre',
                    'Ignorer les conditions météorologiques'
                ]),
                'correct_answers' => json_encode(['Utiliser des technologies pour optimiser l\'utilisation des ressources']),
                'lecon_id' => null, // Pas de leçon spécifique
                'cour_id' => $cours->id,
                'time_limit' => 30, // 30 minutes
                'is_active' => true,
                'passing_score' => 70,
                'max_attempts' => 3,
            ]);

            Quiz::create([
                'question' => 'Quels sont les avantages principaux de l\'irrigation goutte à goutte ?',
                'options' => json_encode([
                    'Économie d\'eau et précision d\'application',
                    'Augmentation de l\'évaporation',
                    'Réduction de la qualité du sol',
                    'Augmentation des maladies des plantes'
                ]),
                'correct_answers' => json_encode(['Économie d\'eau et précision d\'application']),
                'lecon_id' => null, // Pas de leçon spécifique
                'cour_id' => $cours->id,
                'time_limit' => 30,
                'is_active' => true,
                'passing_score' => 70,
                'max_attempts' => 3,
            ]);

            Quiz::create([
                'question' => 'Comment les drones peuvent-ils aider en agriculture ? (Plusieurs réponses possibles)',
                'options' => json_encode([
                    'Pulvérisation de pesticides',
                    'Surveillance des cultures',
                    'Analyse des sols en temps réel',
                    'Toutes les réponses ci-dessus'
                ]),
                'correct_answers' => json_encode(['Pulvérisation de pesticides', 'Surveillance des cultures', 'Analyse des sols en temps réel']),
                'lecon_id' => null, // Pas de leçon spécifique
                'cour_id' => $cours->id,
                'time_limit' => 30,
                'is_active' => true,
                'passing_score' => 70,
                'max_attempts' => 3,
            ]);

            $this->command->info('3 quiz exemples créés avec succès pour le cours: ' . $cours->titre);
        } else {
            $this->command->warn('Aucun cours trouvé. Veuillez créer des cours avant d\'exécuter ce seeder.');
        }
    }
}
