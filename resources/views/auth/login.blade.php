@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-5">
            <section class="card shadow-sm mt-4">
                <div class="card-body p-4">
                    <h1 class="h3">Iniciar sesión</h1>
                    <p class="text-secondary">Accede con tu cuenta de Café BLCK CO.</p>
                    <form action="{{ route('login.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="email">Correo electrónico</label>
                            <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password">Contraseña</label>
                            <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" id="remember" type="checkbox" name="remember" value="1">
                            <label class="form-check-label" for="remember">Mantener la sesión iniciada</label>
                        </div>
                        <button class="btn btn-primary" type="submit">Entrar</button>
                    </form>
                    <p class="mt-3 mb-0">¿No tienes una cuenta? <a href="{{ route('register') }}">Regístrate</a>.</p>
                </div>
            </section>
        </div>
    </div>
@endsection
