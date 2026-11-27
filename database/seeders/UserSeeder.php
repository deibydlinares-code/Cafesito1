<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use LogicException;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new LogicException('UserSeeder solo puede ejecutarse en local o testing.');
        }

        $users = [
            [
                'name' => 'Usuario Cajero Demo',
                'email' => 'cajero@blckco.test',
                'role' => 'cajero',
                'password' => config('seeding.users.cashier_password'),
                'env_key' => 'SEED_CASHIER_PASSWORD',
            ],
            [
                'name' => 'Usuario Mesero Demo',
                'email' => 'mesero@blckco.test',
                'role' => 'mesero',
                'password' => config('seeding.users.waiter_password'),
                'env_key' => 'SEED_WAITER_PASSWORD',
            ],
        ];

        foreach ($users as $userData) {
            if (! is_string($userData['password']) || trim($userData['password']) === '') {
                throw new RuntimeException("Define {$userData['env_key']} en .env antes de ejecutar db:seed.");
            }

            $passwordValidator = Validator::make(
                ['password' => $userData['password']],
                ['password' => ['required', Password::min(12)]],
            );

            if ($passwordValidator->fails()) {
                throw new RuntimeException("{$userData['env_key']} debe tener al menos 12 caracteres.");
            }

            $role = Role::query()->where('slug', $userData['role'])->first();

            if ($role === null) {
                throw new RuntimeException("No se encontró el rol '{$userData['role']}'. Ejecuta RoleSeeder primero.");
            }

            User::query()->updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => $userData['password'],
                    'role_id' => $role->id,
                    'activo' => true,
                ],
            );
        }
    }
}
