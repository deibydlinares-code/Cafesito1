<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdministrator extends Command
{
    protected $signature = 'cafe:create-admin {email : Correo de la cuenta administradora}';

    protected $description = 'Crea la primera cuenta administradora de Café BLCK CO';

    public function handle(): int
    {
        $email = (string) $this->argument('email');
        $emailValidator = Validator::make(['email' => $email], [
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        ]);

        if ($emailValidator->fails()) {
            $this->error($emailValidator->errors()->first('email'));

            return self::FAILURE;
        }

        $administratorRole = Role::query()->where('slug', 'administrador')->first();

        if ($administratorRole === null) {
            $this->error('No se encontró el rol Administrador. Ejecuta las migraciones y seeders primero.');

            return self::FAILURE;
        }

        $name = $this->ask('Nombre completo');
        $password = $this->secret('Contraseña (mínimo 12 caracteres)');
        $passwordConfirmation = $this->secret('Confirma la contraseña');

        $validator = Validator::make([
            'name' => $name,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Password::min(12)],
        ]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role_id' => $administratorRole->id,
            'activo' => true,
        ]);

        $this->info('Cuenta administradora creada correctamente.');

        return self::SUCCESS;
    }
}
