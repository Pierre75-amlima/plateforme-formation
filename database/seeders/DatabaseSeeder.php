<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        DB::transaction(function () {
            $this->call(RoleSeeder::class);
            $this->call(UserSeeder::class);

            // Appeler le seeder des catégories avant celui des cours
            $this->call(CategorieSeeder::class);

            // Appeler le seeder des cours
            $this->call(CoursSeeder::class);

            // Appeler le seeder des modules
            $this->call(ModuleSeeder::class);

            // Appeler le seeder des leçons
            $this->call(LeconSeeder::class);

            // Appeler le seeder des quiz
            $this->call(QuizSeeder::class);
        });
    }
}
