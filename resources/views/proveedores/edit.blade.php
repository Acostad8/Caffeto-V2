@extends('layouts.app')

@section('title', 'Editar Proveedor')

@section('content')
<h2 class="text-2xl font-bold mb-4">Editar Proveedor</h2>

<form action="{{ route('proveedores.update', $proveedor) }}" method="POST" class="bg-white p-6 rounded shadow">
    @csrf @method('PUT')

    <div class="mb-4">
        <label>Nombre</label>
        <input type="text" name="nombre" value="{{ $proveedor->nombre }}" class="w-full border px-3 py-2 rounded">
    </div>

    <div class="mb-4">
        <label>Email</label>
        <input type="email" name="email" value="{{ $proveedor->email }}" class="w-full border px-3 py-2 rounded">
    </div>

    <div class="mb-4">
        <label>Teléfono</label>
        <input type="text" name="telefono" value="{{ $proveedor->telefono }}" class="w-full border px-3 py-2 rounded">
    </div>

    <button class="bg-purple-600 px-4 py-2 text-white rounded">Actualizar</button>
</form>
@endsection
