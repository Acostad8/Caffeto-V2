@extends('layouts.app')

@section('title', 'Editar Inventario')

@section('content')
<div class="max-w-lg mx-auto bg-white shadow-md p-6 rounded-lg">
    <h1 class="text-2xl font-bold mb-4">Editar Inventario</h1>

    <form action="{{ route('inventario.update', $inventario->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block font-semibold">Producto</label>
            <select name="producto_id" class="w-full border p-2 rounded">
                @foreach ($productos as $producto)
                    <option value="{{ $producto->id }}" 
                        {{ $producto->id == $inventario->producto_id ? 'selected' : '' }}>
                        {{ $producto->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-semibold">Cantidad</label>
            <input type="number" name="cantidad" class="w-full border p-2 rounded"
                   value="{{ $inventario->cantidad }}" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold">Fecha</label>
            <input type="date" name="fecha" class="w-full border p-2 rounded"
                   value="{{ $inventario->fecha }}" required>
        </div>

        <button class="bg-green-600 text-white px-4 py-2 rounded">Actualizar</button>
    </form>
</div>
@endsection
