<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'Administrador', 'slug' => 'administrador'],
            ['name' => 'Cajero', 'slug' => 'cajero'],
            ['name' => 'Mesero', 'slug' => 'mesero'],
        ] as $role) {
            Role::query()->updateOrCreate(
                ['slug' => $role['slug']],
                ['name' => $role['name']],
            );
        }
    }
}
