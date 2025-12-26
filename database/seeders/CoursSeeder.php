<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cours;
use App\Models\Categorie;

class CoursSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Assurez-vous qu'il existe des catégories dans la base de données
        $categories = Categorie::all();

        if ($categories->isEmpty()) {
            $this->command->warn('Aucune catégorie trouvée. Veuillez d\'abord exécuter le seeder des catégories.');
            return;
        }

        // Créer 10 cours fictifs
        $cours = [
            ['titre' => 'Introduction au Développement Web', 'categorie' => 'Développement Web', 'description' => 'Apprenez les bases du développement web, y compris HTML, CSS et JavaScript.'],
            ['titre' => 'Photoshop pour les Débutants', 'categorie' => 'Design Graphique', 'description' => 'Découvrez comment utiliser Photoshop pour créer des designs impressionnants.'],
            ['titre' => 'Stratégies de Marketing Digital', 'categorie' => 'Marketing Digital', 'description' => 'Maîtrisez les stratégies de marketing en ligne pour booster votre entreprise.'],
            ['titre' => 'Gestion Agile de Projet', 'categorie' => 'Gestion de Projet', 'description' => 'Apprenez les principes de la gestion agile pour mener vos projets au succès.'],
            ['titre' => 'Apprendre l\'Anglais', 'categorie' => 'Langues Étrangères', 'description' => 'Améliorez vos compétences en anglais avec des cours interactifs.'],
            ['titre' => 'Techniques de Développement Personnel', 'categorie' => 'Développement Personnel', 'description' => 'Développez votre confiance en vous et vos compétences en communication.'],
            ['titre' => 'Introduction à la Data Science', 'categorie' => 'Data Science', 'description' => 'Découvrez les bases de la science des données et apprenez à analyser des données.'],
            ['titre' => 'Sécurité des Réseaux Informatiques', 'categorie' => 'Réseaux et Sécurité', 'description' => 'Apprenez à protéger les réseaux informatiques contre les cyberattaques.'],
            ['titre' => 'Bases de l\'Intelligence Artificielle', 'categorie' => 'Intelligence Artificielle', 'description' => 'Explorez les concepts fondamentaux de l\'intelligence artificielle et du machine learning.'],
            ['titre' => 'Principes de Finance et Comptabilité', 'categorie' => 'Finance et Comptabilité', 'description' => 'Comprenez les bases de la finance et de la comptabilité pour gérer vos finances.'],
        ];

        foreach ($cours as $data) {
            $categorie = $categories->firstWhere('nom', $data['categorie']);

            if ($categorie) {
                Cours::create([
                    'titre' => $data['titre'],
                    'description' => $data['description'],
                    'prix' => rand(100, 1000), // Prix aléatoire entre 100 et 1000
                    'image' => 'cours_images/default.jpeg', // Image par défaut
                    'is_free' => 0, // Non gratuit
                    'is_published' => 0, // Non publié
                    'categorie_id' => $categorie->id,
                ]);
            }
        }
    }
}