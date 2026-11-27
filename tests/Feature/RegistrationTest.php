<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    private Role $administratorRole;

    private Role $waiterRole;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->administratorRole = Role::query()->create([
            'name' => 'Administrador',
            'slug' => 'administrador',
        ]);
        $this->waiterRole = Role::query()->create([
            'name' => 'Mesero',
            'slug' => 'mesero',
        ]);
    }

    public function test_guest_can_register_and_receives_the_default_waiter_role(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Mesero');

        $this->post(route('register.store'), [
            'name' => 'Nuevo Usuario',
            'email' => 'nuevo@example.test',
            'password' => 'eightcharpass',
            'password_confirmation' => 'eightcharpass',
            'role_id' => $this->administratorRole->id,
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $user = User::query()->where('email', 'nuevo@example.test')->firstOrFail();

        $this->assertTrue(Hash::check('eightcharpass', $user->password));
        $this->assertSame($this->waiterRole->id, $user->role_id);
        $this->assertTrue($user->activo);
    }

    public function test_registration_validates_unique_email_and_confirmed_eight_character_password(): void
    {
        User::factory()->create(['email' => 'taken@example.test']);

        $this->post(route('register.store'), [
            'name' => 'Nuevo Usuario',
            'email' => 'taken@example.test',
            'password' => 'short',
            'password_confirmation' => 'different',
        ])->assertSessionHasErrors(['email', 'password']);
    }

    public function test_local_user_seeder_upserts_demo_cashier_and_waiter_accounts(): void
    {
        config([
            'seeding.users.cashier_password' => 'Cashier-test-pass-123',
            'seeding.users.waiter_password' => 'Waiter-test-pass-456',
        ]);
        $this->seed(RoleSeeder::class);
        $this->seed(UserSeeder::class);
        $this->seed(UserSeeder::class);

        $cashier = User::query()->where('email', 'cajero@blckco.test')->firstOrFail();
        $waiter = User::query()->where('email', 'mesero@blckco.test')->firstOrFail();

        $this->assertSame(2, User::query()->whereIn('email', [
            'cajero@blckco.test',
            'mesero@blckco.test',
        ])->count());
        $this->assertSame('cajero', $cashier->role->slug);
        $this->assertSame('mesero', $waiter->role->slug);
        $this->assertTrue(Hash::check('Cashier-test-pass-123', $cashier->password));
        $this->assertTrue(Hash::check('Waiter-test-pass-456', $waiter->password));
    }
}
