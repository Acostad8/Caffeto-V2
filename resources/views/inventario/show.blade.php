@extends('layouts.app')

@section('title', 'Detalle Inventario')

@section('content')
<div class="max-w-md mx-auto bg-white shadow p-6 rounded-lg">
    <h1 class="text-2xl font-bold mb-4">Detalle del Inventario</h1>

    <p><strong>Producto:</strong> {{ $inventario->producto->nombre }}</p>
    <p><strong>Cantidad:</strong> {{ $inventario->cantidad }}</p>
    <p><strong>Fecha:</strong> {{ $inventario->fecha }}</p>

    <div class="mt-4">
        <a href="{{ route('inventario.index') }}" class="text-blue-600">Volver</a>
    </div>
</div>
@endsection