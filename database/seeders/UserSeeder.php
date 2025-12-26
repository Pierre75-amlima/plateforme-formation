<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupère le rôle existant (créé dans RoleSeeder)
        $adminRole = Role::where('name', 'Administrateur')->first();

        if (!$adminRole) {
            $this->command->error('Le rôle "Administrateur" n\'existe pas. Veuillez exécuter le RoleSeeder d\'abord.');
            return;
        }

        // Création de l'utilisateur administrateur
        $administrateur = User::create([
            'email' => 'agrivisionholding@gmail.com',
            'password' => Hash::make('agr1vis@n1'),
            'email_verified_at' => now(),
            'isActive' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Attribution du rôle
        $administrateur->assignRole($adminRole);

        $this->command->info('Utilisateur administrateur créé avec succès.');
    }
}
