<?php

namespace Database\Seeders;
use Spatie\Permission\Models\Role;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Administrateur',
                'guard_name' => 'web',
            ],
            [
                'name' => 'Formateur',
                'guard_name' => 'web',
            ],
            [
                'name' => 'Apprenant',
                'guard_name' => 'apprenants',
            ],

        ];

        foreach ($roles as $role) {

            Role::create([
                'name' => $role['name'],
                'guard_name' => $role['guard_name'],
            ]);
        }
    }
}
