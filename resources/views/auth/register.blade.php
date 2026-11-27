@extends('layouts.app')

@section('title', 'Crear cuenta')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-5">
            <section class="card shadow-sm mt-4">
                <div class="card-body p-4">
                    <h1 class="h3">Crear cuenta</h1>
                    <p class="text-secondary">Regístrate para acceder a Café BLCK CO.</p>

                    <form action="{{ route('register.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="name">Nombre completo</label>
                            <input class="form-control" id="name" name="name" type="text" value="{{ old('name') }}" maxlength="255" autocomplete="name" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="email">Correo electrónico</label>
                            <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password">Contraseña</label>
                            <input class="form-control" id="password" name="password" type="password" minlength="8" maxlength="255" autocomplete="new-password" required>
                            <div class="form-text">Debe tener al menos 8 caracteres.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password_confirmation">Confirmar contraseña</label>
                            <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" minlength="8" maxlength="255" autocomplete="new-password" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="role">Rol inicial</label>
                            <input class="form-control" id="role" type="text" value="Mesero" readonly>
                            <div class="form-text">Un administrador puede asignarte otro rol más adelante.</div>
                        </div>
                        <button class="btn btn-primary" type="submit">Crear cuenta</button>
                    </form>

                    <p class="mt-3 mb-0">¿Ya tienes una cuenta? <a href="{{ route('login') }}">Inicia sesión</a>.</p>
                </div>
            </section>
        </div>
    </div>
@endsection
