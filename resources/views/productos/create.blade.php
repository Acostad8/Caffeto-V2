@extends('layouts.app')

@section('title', 'Nuevo Producto')

@section('content')
<h2 class="text-2xl font-bold mb-4">Crear Producto</h2>

<form action="{{ route('productos.store') }}" method="POST" class="bg-white p-6 rounded shadow">
    @csrf

    <div class="mb-4">
        <label>Nombre</label>
        <input type="text" name="nombre" class="w-full border px-3 py-2 rounded">
    </div>

    <div class="mb-4">
        <label>Descripción</label>
        <input type="text" name="descripcion" class="w-full border px-3 py-2 rounded">
    </div>

    <div class="mb-4">
        <label>Precio</label>
        <input type="number" step="0.01" name="precio" class="w-full border px-3 py-2 rounded">
    </div>

    <div class="mb-4">
        <label>Stock</label>
        <input type="number" step="0.01" name="stock" class="w-full border px-3 py-2 rounded">
    </div>

    <div class="mb-4">
        <label>Proveedor</label>
        <select name="proveedor_id" class="w-full border px-3 py-2 rounded">
            @foreach($proveedores as $proveedor)
            <option value="{{ $proveedor->id }}">{{ $proveedor->nombre }}</option>
            @endforeach
        </select>
    </div>

    <button class="bg-amber-700 px-4 py-2 text-white rounded">Guardar</button>
</form>
@endsection