@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div>
            <h1 class="h3 mb-1">Usuarios</h1>
            <p class="text-secondary mb-0">Administra las cuentas y sus roles.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('users.create') }}">Crear usuario</a>
    </div>

    <form action="{{ route('users.index') }}" method="GET" class="row g-2 mb-3">
        <div class="col-12 col-md-6 col-lg-4">
            <label class="visually-hidden" for="search">Buscar por nombre o correo</label>
            <input class="form-control" id="search" name="search" type="search" value="{{ $search }}" placeholder="Nombre o correo">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-secondary" type="submit">Buscar</button>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Último acceso</th>
                    <th><span class="visually-hidden">Acciones</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->role?->name ?? 'Sin asignar' }}</td>
                        <td>{{ $user->activo ? 'Activo' : 'Inactivo' }}</td>
                        <td>{{ $user->ultimo_acceso?->format('d/m/Y H:i') ?? 'Nunca' }}</td>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('users.edit', $user) }}">Editar</a>
                            @if (auth()->id() !== $user->id)
                                <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar esta cuenta?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Eliminar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td class="text-center py-4" colspan="6">No hay usuarios que coincidan con la búsqueda.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
        <div class="card-body">{{ $users->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
