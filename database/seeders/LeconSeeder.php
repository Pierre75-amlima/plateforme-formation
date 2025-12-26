<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Leçon;
use App\Models\Module;
use App\Models\Cours;

class LeconSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modules = Module::all();
        $cours = Cours::all();

        if ($modules->isEmpty() || $cours->isEmpty()) {
            $this->command->warn('Aucun module ou cours trouvé. Veuillez d\'abord exécuter les seeders des cours et modules.');
            return;
        }

        foreach ($modules as $module) {
            $cour = $cours->find($module->cour_id);

            // Crée 2 leçons document pour chaque module avec le même document_url par défaut
            for ($i = 1; $i <= 2; $i++) {
                Leçon::create([
                    'titre' => "Leçon $i de {$module->titre}",
                    'contenu' => 'document',
                    'document_url' => "documents_lecons/Attestation_Agrivision_Holding.pdf",
                    'module_id' => $module->id,
                    'cour_id' => $cour ? $cour->id : null,
                ]);
            }
        }

        $this->command->info('Deux leçons document créées pour chaque chapitre (module) avec le document par défaut.');
    }
}