@extends('layout')

@section('content')
    <h2>Perfil del Usuario</h2>

    <p><strong>Nombre:</strong> {{ $user->name }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>

    <h3>Datos del Perfil</h3>
    <p><strong>Teléfono:</strong> {{ $user->profile->telefono }}</p>
    <p><strong>Dirección:</strong> {{ $user->profile->direccion }}</p>
    <p><strong>Biografía:</strong> {{ $user->profile->bio }}</p>
@endsection
