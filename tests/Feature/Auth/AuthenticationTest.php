<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard'));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }

    public function test_users_are_redirected_to_correct_dashboard_based_on_role(): void
    {
        // Test buyer redirection
        $buyer = User::factory()->create(['account_type' => 'buyer']);
        $this->post('/login', [
            'email' => $buyer->email,
            'password' => 'password',
        ]);
        $response = $this->get('/dashboard');
        $response->assertRedirect(route('buyer.dashboard'));

        // Logout
        $this->post('/logout');

        // Test seller redirection
        $seller = User::factory()->create(['account_type' => 'seller']);
        $this->post('/login', [
            'email' => $seller->email,
            'password' => 'password',
        ]);
        $response = $this->get('/dashboard');
        $response->assertRedirect(route('seller.dashboard'));

        // Logout
        $this->post('/logout');

        // Test admin redirection
        $admin = User::factory()->create(['is_admin' => true, 'account_type' => 'buyer']);
        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);
        $response = $this->get('/dashboard');
        $response->assertRedirect(route('admin.dashboard'));
    }
}
