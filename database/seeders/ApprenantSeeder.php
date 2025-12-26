<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Apprenant;
use Illuminate\Support\Facades\Hash;

class ApprenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $apprenant = Apprenant::create([
            'nom' => 'Test',
            'prenom' => 'User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'telephone' => '123456789',
            'photo_url' => null,
        ]);

        $apprenant->assignRole('Apprenant');
    }
}
