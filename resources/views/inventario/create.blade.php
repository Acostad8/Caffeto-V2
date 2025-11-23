@extends('layouts.app')

@section('title', 'Agregar Inventario')

@section('content')
<div class="max-w-lg mx-auto bg-white shadow-md p-6 rounded-lg">
    <h1 class="text-2xl font-bold mb-4">Agregar Inventario</h1>

    <form action="{{ route('inventario.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block font-semibold">Producto</label>
            <select name="producto_id" class="w-full border p-2 rounded">
                @foreach ($productos as $producto)
                <option value="{{ $producto->id }}">{{ $producto->nombre }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-semibold">Cantidad</label>
            <input type="number" name="cantidad" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold">Fecha</label>
            <input type="date" name="fecha" class="w-full border p-2 rounded" required>
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">Guardar</button>
    </form>
</div>
@endsection