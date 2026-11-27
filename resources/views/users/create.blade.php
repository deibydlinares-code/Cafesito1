@extends('layouts.app')

@section('title', 'Crear usuario')

@section('content')
    <section class="card shadow-sm">
        <div class="card-header bg-white"><h1 class="h3 mb-0">Crear usuario</h1></div>
        <div class="card-body">
            @include('users._form', ['user' => null, 'action' => route('users.store'), 'editing' => false])
        </div>
    </section>
@endsection
