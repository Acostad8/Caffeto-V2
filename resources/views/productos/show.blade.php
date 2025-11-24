@extends('layouts.app')

@section('title', 'Detalle del Producto')

@section('content')
<h2 class="text-2xl font-bold mb-4">Detalle del Producto</h2>

<div class="bg-white p-6 rounded shadow">
    <p class="mb-2">
        <strong>ID:</strong> {{ $producto->id }}
    </p>
    <p class="mb-2">
        <strong>Nombre:</strong> {{ $producto->nombre }}
    </p>
    <p class="mb-2">
        <strong>Descripción:</strong> {{ $producto->descripcion }}
    </p>
    <p class="mb-2">
        <strong>Precio:</strong> ${{ number_format($producto->precio, 2) }}
    </p>
    <p class="mb-2">
        <strong>Stock:</strong> {{ $producto->stock }}
    </p>
    <p class="mb-2">
        <strong>Proveedor:</strong> {{ $producto->proveedor->nombre }}
    </p>
</div>

<a href="{{ route('productos.index') }}"
   class="mt-4 inline-block bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
    Volver
</a>
@endsection
