<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private Role $administratorRole;

    private Role $cashierRole;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->administratorRole = Role::query()->create([
            'name' => 'Administrador',
            'slug' => 'administrador',
        ]);
        $this->cashierRole = Role::query()->create([
            'name' => 'Cajero',
            'slug' => 'cajero',
        ]);
    }

    public function test_administrator_can_create_a_user_with_a_hashed_password(): void
    {
        $administrator = User::factory()->create([
            'role_id' => $this->administratorRole->id,
        ]);

        $this->actingAs($administrator)
            ->post(route('users.store'), [
                'name' => 'Cajero Uno',
                'email' => 'cashier@example.test',
                'password' => 'a-strong-password',
                'password_confirmation' => 'a-strong-password',
                'role_id' => $this->cashierRole->id,
                'activo' => '1',
            ])
            ->assertRedirect(route('users.index'));

        $createdUser = User::query()->where('email', 'cashier@example.test')->firstOrFail();
        $this->assertTrue(Hash::check('a-strong-password', $createdUser->password));
        $this->assertSame($this->cashierRole->id, $createdUser->role_id);
    }

    public function test_non_administrator_cannot_access_user_management(): void
    {
        $cashier = User::factory()->create([
            'role_id' => $this->cashierRole->id,
        ]);

        $this->actingAs($cashier)
            ->get(route('users.index'))
            ->assertForbidden();
    }

    public function test_administrator_cannot_demote_or_deactivate_their_own_account(): void
    {
        $administrator = User::factory()->create([
            'role_id' => $this->administratorRole->id,
        ]);

        $this->actingAs($administrator)
            ->put(route('users.update', $administrator), [
                'name' => $administrator->name,
                'email' => $administrator->email,
                'role_id' => $this->cashierRole->id,
                'activo' => '0',
            ])
            ->assertSessionHasErrors('user');

        $this->assertSame($this->administratorRole->id, $administrator->fresh()->role_id);
        $this->assertTrue($administrator->fresh()->activo);
    }

    public function test_administrator_cannot_delete_their_own_account(): void
    {
        $administrator = User::factory()->create([
            'role_id' => $this->administratorRole->id,
        ]);

        $this->actingAs($administrator)
            ->delete(route('users.destroy', $administrator))
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $administrator->id]);
    }
}
