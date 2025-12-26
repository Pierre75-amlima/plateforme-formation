<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categorie;

class CategorieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Développement Web',
            'Design Graphique',
            'Marketing Digital',
            'Gestion de Projet',
            'Langues Étrangères',
            'Développement Personnel',
            'Data Science',
            'Réseaux et Sécurité',
            'Intelligence Artificielle',
            'Finance et Comptabilité',
        ];

        foreach ($categories as $categorie) {
            Categorie::create([
                'nom' => $categorie,
            ]);
        }
    }
}