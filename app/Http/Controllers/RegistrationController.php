<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],
        ]);

        $meseroRole = Role::query()->where('slug', 'mesero')->firstOrFail();

        User::query()->create([
            ...$validated,
            'role_id' => $meseroRole->id,
            'activo' => true,
        ]);

        return redirect()
            ->route('login')
            ->with('status', 'Tu cuenta fue creada. Ya puedes iniciar sesión.');
    }
}
