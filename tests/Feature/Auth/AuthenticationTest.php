<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Models\Apprenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $apprenant = Apprenant::factory()->create();

        // Ensure the role exists
        Role::firstOrCreate(['name' => 'Apprenant', 'guard_name' => 'apprenants']);
        $apprenant->assignRole('Apprenant');

        $response = $this->post('/login', [
            'email' => $apprenant->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated('apprenants');
        $response->assertStatus(200);
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $apprenant = Apprenant::factory()->create();

        $this->post('/login', [
            'email' => $apprenant->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest('web');
        $response->assertStatus(200);
    }
}
