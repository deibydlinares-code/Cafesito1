<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $search = trim((string) $request->query('search', ''));

        $users = User::query()
            ->with('role')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('users.index', compact('users', 'search'));
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        return view('users.create', [
            'roles' => Role::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        User::query()->create($request->validated());

        return redirect()->route('users.index')->with('status', 'Usuario creado correctamente.');
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        return view('users.edit', [
            'user' => $user,
            'roles' => Role::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $attributes = $request->validated();
        $roleId = (int) $attributes['role_id'];
        $active = (bool) $attributes['activo'];

        if ($request->user()->is($user) && (! $active || $user->role?->slug !== 'administrador' || $roleId !== $user->role_id)) {
            throw ValidationException::withMessages([
                'user' => 'No puedes desactivar tu propia cuenta ni cambiar tu rol de administrador.',
            ]);
        }

        if (empty($attributes['password'])) {
            unset($attributes['password']);
        }

        DB::transaction(function () use ($user, $attributes, $roleId, $active): void {
            $this->ensureAnActiveAdministratorRemains($user, $roleId, $active);
            $user->update($attributes);
        });

        return redirect()->route('users.index')->with('status', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        DB::transaction(function () use ($user): void {
            $this->ensureAnActiveAdministratorRemains($user, null, false);
            $user->delete();
        });

        return redirect()->route('users.index')->with('status', 'Usuario eliminado correctamente.');
    }

    private function ensureAnActiveAdministratorRemains(User $user, ?int $newRoleId, bool $willBeActive): void
    {
        $administratorRole = Role::query()->where('slug', 'administrador')->first();

        if (
            $administratorRole === null
            || $user->role_id !== $administratorRole->id
            || ! $user->activo
            || ($willBeActive && $newRoleId === $administratorRole->id)
        ) {
            return;
        }

        Role::query()->whereKey($administratorRole->id)->lockForUpdate()->firstOrFail();

        $remainingAdministrators = User::query()
            ->where('role_id', $administratorRole->id)
            ->where('activo', true)
            ->where('id', '!=', $user->getKey())
            ->count();

        if ($remainingAdministrators === 0) {
            throw ValidationException::withMessages([
                'user' => 'No se puede desactivar o eliminar al último administrador activo.',
            ]);
        }
    }
}
