@extends('layouts.app')

@section('title', 'Nuevo Proveedor')

@section('content')
<h2 class="text-2xl font-bold mb-4">Crear Proveedor</h2>

<form action="{{ route('proveedores.store') }}" method="POST" class="bg-white p-6 rounded shadow">
    @csrf
    <div class="mb-4">
        <label>Nombre</label>
        <input type="text" name="nombre" class="w-full border px-3 py-2 rounded">
    </div>
    <div class="mb-4">
        <label>Email</label>
        <input type="email" name="email" class="w-full border px-3 py-2 rounded">
    </div>
    <div class="mb-4">
        <label>Teléfono</label>
        <input type="text" name="telefono" class="w-full border px-3 py-2 rounded">
    </div>
    <button class="bg-amber-700 px-4 py-2 text-white rounded">Guardar</button>
</form>
@endsection