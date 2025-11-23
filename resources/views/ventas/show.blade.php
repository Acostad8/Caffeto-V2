@extends('layouts.app')

@section('title', 'Detalle de Venta')

@section('content')
<div class="bg-white rounded-lg shadow p-6">

    <div class="flex justify-between mb-4">
        <h2 class="text-2xl font-bold mb-4">Detalle de la Venta #{{ $venta->id }}</h2>

        <a href="{{ route('ventas.index') }}"
            class="px-5 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-800 transition">
            Volver
        </a>
    </div>

    {{-- Información general --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <p><span class="font-semibold">Cliente:</span> {{ $venta->cliente->nombre }} {{ $venta->cliente->apellido }}
            </p>
            <p><span class="font-semibold">Método de Pago:</span> {{ $venta->metodo_pago }}</p>
        </div>

        <div>
            <p><span class="font-semibold">Fecha:</span> {{ $venta->fecha }}</p>
            <p><span class="font-semibold">Total de la Venta:</span> ${{ number_format($venta->total, 2) }}</p>
        </div>
    </div>

    {{-- Tabla de detalles --}}
    <div class="overflow-x-auto mt-6">
        <table class="min-w-full border-collapse">
            <thead>
                <tr class="bg-amber-700 text-white">
                    <th class="px-4 py-3 text-center">Producto</th>
                    <th class="px-4 py-3 text-center">Cantidad</th>
                    <th class="px-4 py-3 text-center">Precio Unitario</th>
                    <th class="px-4 py-3 text-center">Subtotal</th>
                </tr>
            </thead>

            <tbody class="bg-white">
                @foreach ($venta->detalleVentas as $detalle)
                <tr class="border-b hover:bg-gray-100">
                    <td class="px-4 py-3 text-center">{{ $detalle->producto->nombre }}</td>
                    <td class="px-4 py-3 text-center">{{ $detalle->cantidad }}</td>
                    <td class="px-4 py-3 text-center">${{ number_format($detalle->precio_unitario, 2) }}</td>
                    <td class="px-4 py-3 text-center font-semibold">
                        ${{ number_format($detalle->subtotal, 2) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection