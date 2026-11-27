<form action="{{ $action }}" method="POST">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label class="form-label" for="name">Nombre completo</label>
        <input class="form-control" id="name" name="name" type="text" value="{{ old('name', $user?->name) }}" maxlength="255" required>
    </div>
    <div class="mb-3">
        <label class="form-label" for="email">Correo electrónico</label>
        <input class="form-control" id="email" name="email" type="email" value="{{ old('email', $user?->email) }}" maxlength="255" required>
    </div>
    <div class="mb-3">
        <label class="form-label" for="role_id">Rol</label>
        <select class="form-select" id="role_id" name="role_id" required>
            <option value="">Selecciona un rol</option>
            @foreach ($roles as $role)
                <option value="{{ $role->id }}" @selected((string) old('role_id', $user?->role_id) === (string) $role->id)>
                    {{ $role->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label" for="password">{{ $editing ? 'Nueva contraseña (opcional)' : 'Contraseña' }}</label>
        <input class="form-control" id="password" name="password" type="password" autocomplete="new-password" @unless ($editing) required @endunless>
        <div class="form-text">Debe tener al menos 12 caracteres. No se guarda en texto plano.</div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="password_confirmation">Confirmar contraseña</label>
        <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" @unless ($editing) required @endunless>
    </div>

    <input type="hidden" name="activo" value="0">
    <div class="form-check mb-3">
        <input class="form-check-input" id="activo" type="checkbox" name="activo" value="1" @checked((bool) old('activo', $user?->activo ?? true))>
        <label class="form-check-label" for="activo">Cuenta activa</label>
    </div>

    @error('user')
        <p class="text-danger">{{ $message }}</p>
    @enderror

    <div class="d-flex gap-2">
        <button class="btn btn-primary" type="submit">{{ $editing ? 'Guardar cambios' : 'Crear usuario' }}</button>
        <a class="btn btn-outline-secondary" href="{{ route('users.index') }}">Cancelar</a>
    </div>
</form>
