<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_active_user_can_log_in_and_last_access_is_recorded(): void
    {
        $user = User::factory()->create([
            'email' => 'staff@example.test',
            'password' => 'a-strong-password',
            'activo' => true,
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'staff@example.test',
            'password' => 'a-strong-password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->ultimo_acceso);
    }

    public function test_inactive_user_cannot_log_in(): void
    {
        User::factory()->create([
            'email' => 'inactive@example.test',
            'password' => 'a-strong-password',
            'activo' => false,
        ]);

        $this->post(route('login.store'), [
            'email' => 'inactive@example.test',
            'password' => 'a-strong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_deactivated_account_is_logged_out_on_a_protected_request(): void
    {
        $user = User::factory()->create([
            'password' => 'a-strong-password',
            'activo' => true,
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'a-strong-password',
        ])->assertRedirect(route('dashboard'));

        $user->forceFill(['activo' => false])->save();

        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
