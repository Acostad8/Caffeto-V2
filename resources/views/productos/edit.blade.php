@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
<h2 class="text-2xl font-bold mb-4">Editar Producto</h2>

<form action="{{ route('productos.update', $producto) }}" method="POST" class="bg-white p-6 rounded shadow">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block font-semibold">Nombre</label>
        <input type="text" name="nombre" value="{{ $producto->nombre }}"
            class="w-full border px-3 py-2 rounded focus:ring focus:ring-purple-300">
    </div>

    <div class="mb-4">
        <label class="block font-semibold">Descripción</label>
        <input type="text" name="descripcion" value="{{ $producto->descripcion }}"
            class="w-full border px-3 py-2 rounded focus:ring focus:ring-purple-300">
    </div>

    <div class="mb-4">
        <label class="block font-semibold">Precio</label>
        <input type="number" name="precio" step="0.01" value="{{ $producto->precio }}"
            class="w-full border px-3 py-2 rounded focus:ring focus:ring-purple-300">
    </div>

    <div class="mb-4">
        <label class="block font-semibold">Stock</label>
        <input type="number" name="stock" step="0.01" value="{{ $producto->stock }}"
            class="w-full border px-3 py-2 rounded focus:ring focus:ring-purple-300">
    </div>



    <div class="mb-4">
        <label class="block font-semibold">Proveedor</label>
        <select name="proveedor_id" class="w-full border px-3 py-2 rounded">
            @foreach($proveedores as $proveedor)
            <option value="{{ $proveedor->id }}" {{ $producto->proveedor_id == $proveedor->id ? 'selected' : '' }}>
                {{ $proveedor->nombre }}
            </option>
            @endforeach
        </select>
    </div>

    <button class="bg-amber-700 px-4 py-2 text-white rounded hover:bg-amber-800">
        Actualizar Producto
    </button>
</form>
@endsection