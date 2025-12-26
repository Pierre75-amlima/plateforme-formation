<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Cours;
use App\Models\Module;
use App\Models\Leçon;
use App\Models\Categorie;
use App\Models\Inscription;
use App\Models\Apprenant;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class TrainerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a trainer user
        $trainer = User::firstOrCreate([
            'email' => 'formateur@example.com',
        ], [
            'nom' => 'Doe',
            'prenom' => 'John',
            'password' => Hash::make('password'),
            'formateur_status' => 'approved',
        ]);

        // Assign Formateur role
        $formateurRole = Role::where('name', 'Formateur')->first();
        if ($formateurRole) {
            $trainer->assignRole($formateurRole);
        }

        // Create categories if they don't exist
        $categories = [
            ['nom' => 'Agriculture'],
            ['nom' => 'Technologie'],
            ['nom' => 'Business'],
        ];

        foreach ($categories as $categoryData) {
            Categorie::firstOrCreate($categoryData);
        }

        $category = Categorie::first();

        // Create courses for the trainer
        $courses = [
            [
                'titre' => 'Introduction à l\'Agriculture Moderne',
                'description' => 'Apprenez les bases de l\'agriculture moderne',
                'prix' => 99.99,
                'duree' => '4 semaines',
                'niveau' => 'Débutant',
                'user_id' => $trainer->id,
                'categorie_id' => $category->id,
                'is_published' => true,
            ],
            [
                'titre' => 'Techniques Avancées de Culture',
                'description' => 'Maîtrisez les techniques avancées',
                'prix' => 149.99,
                'duree' => '6 semaines',
                'niveau' => 'Avancé',
                'user_id' => $trainer->id,
                'categorie_id' => $category->id,
                'is_published' => true,
            ],
            [
                'titre' => 'Gestion d\'Exploitation Agricole',
                'description' => 'Apprenez à gérer votre exploitation',
                'prix' => 199.99,
                'duree' => '8 semaines',
                'niveau' => 'Expert',
                'user_id' => $trainer->id,
                'categorie_id' => $category->id,
                'is_published' => false,
            ],
        ];

        foreach ($courses as $courseData) {
            $course = Cours::create($courseData);

            // Create modules for each course
            $modules = [
                ['titre' => 'Module 1: Bases Fondamentales', 'description' => 'Introduction aux concepts de base', 'cour_id' => $course->id],
                ['titre' => 'Module 2: Pratique', 'description' => 'Application pratique des concepts', 'cour_id' => $course->id],
            ];

            foreach ($modules as $moduleData) {
                $module = Module::create($moduleData);

                // Create lessons for each module
                $lessons = [
                    ['titre' => 'Leçon 1: Introduction', 'contenu' => 'Contenu de la leçon 1', 'type' => 'video', 'module_id' => $module->id, 'duree' => 30],
                    ['titre' => 'Leçon 2: Concepts Clés', 'contenu' => 'Contenu de la leçon 2', 'type' => 'document', 'module_id' => $module->id, 'duree' => 45],
                ];

                foreach ($lessons as $lessonData) {
                    Leçon::create($lessonData);
                }
            }
        }

        // Create some learners for enrollments
        $learners = [
            ['nom' => 'Dupont', 'prenom' => 'Alice', 'email' => 'alice@example.com', 'password' => Hash::make('password')],
            ['nom' => 'Martin', 'prenom' => 'Bob', 'email' => 'bob@example.com', 'password' => Hash::make('password')],
            ['nom' => 'Bernard', 'prenom' => 'Claire', 'email' => 'claire@example.com', 'password' => Hash::make('password')],
            ['nom' => 'Test', 'prenom' => 'User', 'email' => 'test@example.com', 'password' => Hash::make('password')],
        ];

        foreach ($learners as $learnerData) {
            $learner = Apprenant::firstOrCreate([
                'email' => $learnerData['email'],
            ], $learnerData);

            // Create enrollments for some courses
            $publishedCourses = Cours::where('user_id', $trainer->id)->where('is_published', true)->get();
            foreach ($publishedCourses as $course) {
                Inscription::firstOrCreate([
                    'cour_id' => $course->id,
                    'apprenant_id' => $learner->id,
                ], [
                    'payment_status' => 'completed',
                    'montant' => $course->prix,
                ]);
            }
        }

        $this->command->info('Trainer data seeded successfully!');
    }
}
