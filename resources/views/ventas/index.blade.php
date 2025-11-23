@extends('layouts.app')

@section('title', 'Ventas')

@section('content')
<div class="bg-white rounded-lg shadow p-6">

    {{-- TÍTULO Y BOTÓN --}}
    <div class="flex justify-between mb-4">
        <h2 class="text-2xl font-bold mb-4">Listado de Ventas</h2>

        <a href="{{ route('ventas.create') }}"
            class="px-5 py-2 bg-amber-700 text-white rounded-lg hover:bg-amber-800 transition">
            Registrar Nueva Venta
        </a>
    </div>

    {{-- MENSAJE FLASH --}}

    {{-- SI NO HAY VENTAS --}}
    @if ($ventas->isEmpty())
    <p class="text-gray-600">No hay ventas registradas aún.</p>
    @else

    <div class="overflow-x-auto">
        <table class="min-w-full border-collapse">
            <thead>
                <tr class="bg-amber-700 text-white">
                    <th class="px-4 py-3 text-center">#</th>
                    <th class="px-4 py-3 text-center">Cliente</th>
                    <th class="px-4 py-3 text-center">Fecha</th>
                    <th class="px-4 py-3 text-center">Método de Pago</th>
                    <th class="px-4 py-3 text-center">Total</th>
                    <th class="px-4 py-3 text-center">Acciones</th>
                </tr>
            </thead>

            <tbody class="bg-white">
                @foreach ($ventas as $venta)
                <tr class="border-b hover:bg-gray-100">
                    <td class="px-4 py-3 text-center">{{ $venta->id }}</td>
                    <td class="px-4 py-3 text-center">{{ $venta->cliente->nombre ?? 'Sin cliente' }}</td>
                    <td class="px-4 py-3 text-center">{{ $venta->fecha }}</td>
                    <td class="px-4 py-3 text-center">{{ $venta->metodo_pago }}</td>
                    <td class="px-4 py-3 text-center">${{ number_format($venta->total, 0, ',', '.') }}</td>

                    <td class="px-4 py-3 text-center space-x-3">
                        <a href="{{ route('ventas.show', $venta->id) }}" class="text-blue-600">
                            <i class="fas fa-eye"></i>
                        </a>

                        <form action="{{ route('ventas.destroy', $venta->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600" onclick="return confirm('¿Eliminar venta?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>

    @endif

</div>
@endsection