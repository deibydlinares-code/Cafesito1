@extends('layouts.app')

@section('title', 'Editar usuario')

@section('content')
    <section class="card shadow-sm">
        <div class="card-header bg-white"><h1 class="h3 mb-0">Editar usuario</h1></div>
        <div class="card-body">
            @include('users._form', ['user' => $user, 'action' => route('users.update', $user), 'editing' => true])
        </div>
    </section>
@endsection
