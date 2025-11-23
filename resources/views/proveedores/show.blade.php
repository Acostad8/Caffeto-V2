@extends('layouts.app')

@section('title', 'Detalle Proveedor')

@section('content')
<h2 class="text-2xl font-bold mb-4">Detalle del Proveedor</h2>

<div class="bg-white p-6 rounded shadow">
    <p><strong>ID:</strong> {{ $proveedor->id }}</p>
    <p><strong>Nombre:</strong> {{ $proveedor->nombre }}</p>
    <p><strong>Email:</strong> {{ $proveedor->email }}</p>
    <p><strong>Teléfono:</strong> {{ $proveedor->telefono }}</p>
</div>

<a href="{{ route('proveedores.index') }}" class="mt-4 inline-block bg-gray-600 text-white px-4 py-2 rounded">Volver</a>
@endsection
