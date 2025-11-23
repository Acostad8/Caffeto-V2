@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between mb-4">
        <h2 class="text-2xl font-bold mb-4">Inventario</h2>
        <a href="{{ route('inventario.create') }}"
            class="px-5 py-2 bg-amber-700 text-white rounded-lg hover:bg-amber-800 transition">
            Registrar Stock
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full border-collapse">
            <thead>
                <tr class="bg-amber-700 text-white">
                    <th class="px-4 py-3 text-center">#</th>
                    <th class="px-4 py-3 text-center">Producto</th>
                    <th class="px-4 py-3 text-center">Cantidad</th>
                    <th class="px-4 py-3 text-center">Última Actualización</th>
                    <th class="px-4 py-3 text-center">Ubicación</th>
                    <th class="px-4 py-3 text-center">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($inventarios as $inv)
                <tr class="border-b hover:bg-gray-100">
                    <td class="px-4 py-3 text-center">{{ $inv->id }}</td>
                    <td class="px-4 py-3 text-center">{{ $inv->producto->nombre }}</td>
                    <td class="px-4 py-3 text-center">{{ $inv->cantidad }}</td>
                    <td class="px-4 py-3 text-center">{{ $inv->updated_at->format('d/m/Y') }}</td>x 
                    <td class="px-4 py-3 text-center">{{ $inv->ubicacion }}</td>
                    <td class="px-4 py-3 text-center space-x-3">
                        <a href="{{ route('inventario.show', $inv->id) }}" class="text-blue-600">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('inventario.edit', $inv->id) }}" class="text-yellow-500">
                            <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route('inventario.destroy', $inv->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600" onclick="return confirm('¿Eliminar registro?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>


@endsection