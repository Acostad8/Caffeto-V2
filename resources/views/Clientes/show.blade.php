@extends('layouts.app')

@section('title', 'Detalle Cliente')

@section('content')
<h2 class="text-2xl font-bold mb-4">Detalle Cliente</h2>

<div class="bg-white p-6 rounded shadow space-y-2">
    <p><strong>ID:</strong> {{ $cliente->id }}</p>
    <p><strong>Nombre:</strong> {{ $cliente->nombre }}</p>
    <p><strong>Apellido:</strong> {{ $cliente->apellido }}</p>
    <p><strong>Email:</strong> {{ $cliente->email }}</p>
    <p><strong>Teléfono:</strong> {{ $cliente->telefono }}</p>
</div>

<a href="{{ route('clientes.index') }}" class="mt-4 inline-block bg-gray-600 text-white px-4 py-2 rounded">Volver</a>
@endsection
