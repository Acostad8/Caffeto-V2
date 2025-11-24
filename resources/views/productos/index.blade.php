@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<div class="bg-white rounded-lg shadow p-6">

    <div class="flex  mb-4 justify-between">
        <h2 class="text-2xl font-bold mb-4">Productos</h2>
        <a href="{{ route('productos.create') }}"
            class="px-5 py-2 bg-amber-700 text-white rounded-lg hover:bg-amber-800 transition">
            Nuevo Producto
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full border-collapse ">
            <thead class="">
                <tr class="bg-amber-700 text-white">
                    <th class="px-4 py-3 text-center">#</th>
                    <th class="px-4 py-3 text-center">Nombre</th>
                    <th class="px-4 py-3 text-center">Precio</th>
                    <th class="px-4 py-3 text-center">Stock</th>
                    <th class="px-4 py-3 text-center">Proveedor</th>
                    <th class="px-4 py-3 text-center">Acciones</th>
                </tr>
            </thead>

            <tbody class="bg-white">
                @foreach ($productos as $producto)
                <tr class="border-b hover:bg-gray-100 transition ">
                    <td class="px-4 py-3 text-center ">{{ $producto->id }}</td>
                    <td class="px-4 py-3 text-center">{{ $producto->nombre }}</td>
                    <td class="px-4 py-3 text-center">${{ number_format($producto->precio, 2) }}</td>
                    <td class="px-4 py-3 text-center">{{ $producto->stock }}</td>
                    <td class="px-4 py-3 text-center">{{ $producto->proveedor->nombre }}</td>

                    <td class="px-4 py-3 text-center space-x-3">
                        <a href="{{ route('productos.show', $producto->id) }}"
                            class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-eye"></i>
                        </a>

                        <a href="{{ route('productos.edit', $producto->id) }}"
                            class="text-yellow-500 hover:text-yellow-700">
                            <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:text-red-800"
                                onclick="return confirm('¿Seguro que deseas eliminar este producto?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach

                @if ($productos->count() === 0)
                <tr>
                    <td colspan="5" class="text-center py-4 text-gray-500">
                        No hay productos registrados.
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

@endsection