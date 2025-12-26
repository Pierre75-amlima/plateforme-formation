<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Module;
use App\Models\Cours;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cours = Cours::all();

        if ($cours->isEmpty()) {
            $this->command->warn('Aucun cours trouvé. Veuillez d\'abord exécuter le seeder des cours.');
            return;
        }

        // Tableau des modules et chapitres spécifiques pour chaque cours
        $modulesData = [
            'Introduction au Développement Web' => [
                ['titre' => 'HTML et CSS Fondamentaux', 'ordre' => 1],
                ['titre' => 'JavaScript de Base', 'ordre' => 2]
            ],
            'Photoshop pour les Débutants' => [
                ['titre' => 'Interface et Outils de Base', 'ordre' => 1],
                ['titre' => 'Techniques de Retouche Photo', 'ordre' => 2]
            ],
            'Stratégies de Marketing Digital' => [
                ['titre' => 'SEO et Référencement Naturel', 'ordre' => 1],
                ['titre' => 'Publicités sur les Réseaux Sociaux', 'ordre' => 2]
            ],
            'Gestion Agile de Projet' => [
                ['titre' => 'Principes de la Méthodologie Agile', 'ordre' => 1],
                ['titre' => 'Mise en Pratique avec Scrum', 'ordre' => 2]
            ],
            'Apprendre l\'Anglais' => [
                ['titre' => 'Grammaire et Vocabulaire de Base', 'ordre' => 1],
                ['titre' => 'Conversation et Compréhension', 'ordre' => 2]
            ],
            'Techniques de Développement Personnel' => [
                ['titre' => 'Confiance en Soi et Motivation', 'ordre' => 1],
                ['titre' => 'Gestion du Stress et Communication', 'ordre' => 2]
            ],
            'Introduction à la Data Science' => [
                ['titre' => 'Python pour la Data Science', 'ordre' => 1],
                ['titre' => 'Analyse de Données avec Pandas', 'ordre' => 2]
            ],
            'Sécurité des Réseaux Informatiques' => [
                ['titre' => 'Fondamentaux de la Cybersécurité', 'ordre' => 1],
                ['titre' => 'Protection contre les Cyberattaques', 'ordre' => 2]
            ],
            'Bases de l\'Intelligence Artificielle' => [
                ['titre' => 'Introduction au Machine Learning', 'ordre' => 1],
                ['titre' => 'Projets Pratiques en IA', 'ordre' => 2]
            ],
            'Principes de Finance et Comptabilité' => [
                ['titre' => 'Comptabilité de Base', 'ordre' => 1],
                ['titre' => 'Gestion Budgétaire', 'ordre' => 2]
            ]
        ];

        foreach ($cours as $cour) {
            if (isset($modulesData[$cour->titre])) {
                foreach ($modulesData[$cour->titre] as $moduleData) {
                    Module::create([
                        'titre' => $moduleData['titre'],
                        'ordre' => $moduleData['ordre'],
                        'cour_id' => $cour->id,
                    ]);
                }
            }
        }

        $this->command->info('10 modules avec 2 chapitres chacun créés avec succès.');
    }
}