<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class FixAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure the 'Administrateur' role exists
        $adminRole = Role::firstOrCreate([
            'name' => 'Administrateur',
            'guard_name' => 'web',
        ]);

        // Find or create the admin user
        $adminEmail = 'agrivisionholding@gmail.com';
        $adminPassword = 'agr1vis@n1';

        $adminUser = User::where('email', $adminEmail)->first();

        if (!$adminUser) {
            $adminUser = User::create([
                'email' => $adminEmail,
                'password' => Hash::make($adminPassword),
                'email_verified_at' => now(),
                'isActive' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info("Created new admin user.");
        } else {
            $adminUser->update([
                'password' => Hash::make($adminPassword),
                'isActive' => 1,
                'email_verified_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info("Updated existing admin user.");
        }

        // Assign the admin role if not assigned
        if (!$adminUser->hasRole('Administrateur')) {
            $adminUser->assignRole($adminRole);
            $this->command->info("Assigned Administrateur role to admin user.");
        } else {
            $this->command->info("Admin user already has Administrateur role.");
        }
    }
}
