@extends('layouts.app')

@section('title', 'Proveedores')

@section('content')
<div class="bg-white rounded-lg shadow p-6">

    <div class="flex justify-between mb-4">
        <h2 class="text-2xl font-bold mb-4">Proveedores</h2>
        <a href="{{ route('proveedores.create') }}"
            class="px-5 py-2 bg-amber-700 text-white rounded-lg hover:bg-amber-800 transition">
            Nuevo Proveedor
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full border-collapse">
            <thead>
                <tr class="bg-amber-700 text-white">
                    <th class="px-4 py-3 text-center">#</th>
                    <th class="px-4 py-3 text-center">Nombre</th>
                    <th class="px-4 py-3 text-center">Email</th>
                    <th class="px-4 py-3 text-center">Teléfono</th>
                    <th class="px-4 py-3 text-center">Acciones</th>
                </tr>
            </thead>

            <tbody class="bg-white">
                @foreach ($proveedores as $prov)
                <tr class="border-b hover:bg-gray-100">
                    <td class="px-4 py-3 text-center">{{ $prov->id }}</td>
                    <td class="px-4 py-3 text-center">{{ $prov->nombre }}</td>
                    <td class="px-4 py-3 text-center">{{ $prov->email }}</td>
                    <td class="px-4 py-3 text-center">{{ $prov->telefono }}</td>

                    <td class="px-4 py-3 text-center space-x-3">
                        <a href="{{ route('proveedores.show', $prov->id) }}" class="text-blue-600">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('proveedores.edit', $prov->id) }}" class="text-yellow-500">
                            <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route('proveedores.destroy', $prov->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600" onclick="return confirm('¿Eliminar proveedor?')">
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