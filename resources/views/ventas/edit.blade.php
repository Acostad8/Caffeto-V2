@extends('layouts.app')

@section('title','Editar Venta')

@section('content')
<div class="container mx-auto py-10 max-w-2xl">

    <h1 class="text-3xl font-bold mb-6 text-gray-800">Editar Venta</h1>

    <form action="{{ route('ventas.update', $venta) }}" method="POST" class="bg-white p-6 shadow-lg rounded-lg">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700">Cliente</label>
            <select name="cliente_id" class="w-full border-gray-300 rounded-lg">
                @foreach ($clientes as $cliente)
                <option value="{{ $cliente->id }}" {{ $cliente->id == $venta->cliente_id ? 'selected':'' }}>
                    {{ $cliente->nombre }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700">Método de Pago</label>
            <input type="text" name="metodo_pago" value="{{ $venta->metodo_pago }}"
                class="w-full border-gray-300 rounded-lg">
        </div>

        <button class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">
            Actualizar
        </button>
    </form>
</div>
@endsection