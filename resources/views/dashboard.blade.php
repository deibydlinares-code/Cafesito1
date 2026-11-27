git restore resources/views/dashboard.blade.php@extends('layouts.app')

@section('title', 'Panel')

@section('content')
    <section class="card shadow-sm">
        <div class="card-body">
            <h1 class="h3">Panel de gestión</h1>
            <p>Bienvenido, {{ auth()->user()->name }}.</p>
        @if (auth()->user()->isAdministrator())
            <p><a class="btn btn-primary" href="{{ route('users.index') }}">Administrar usuarios</a></p>
        @else
            <p>Tu cuenta tiene el rol {{ auth()->user()->role?->name ?? 'sin asignar' }}.</p>
        @endif
        </div>
    </section>
@endsection
