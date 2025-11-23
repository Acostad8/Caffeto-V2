@extends('layouts.app')

@section('title', 'Registrar Venta')

@section('content')
<div class="bg-white rounded-lg shadow p-6">

    <div class="flex justify-between mb-4">
        <h2 class="text-2xl font-bold mb-4">Registrar Nueva Venta</h2>
        <a href="{{ route('ventas.index') }}"
            class="px-5 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
            Volver a Ventas
        </a>
    </div>

    {{-- Mostrar errores --}}
    @if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <strong class="font-bold">Error:</strong>
        <ul class="mt-1">
            @foreach($errors->all() as $error)
            <li>{!! $error !!}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('ventas.store') }}" method="POST" id="ventaForm">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Selección de Cliente -->
            <div>
                <label for="cliente_id" class="block text-sm font-medium text-gray-700 mb-2">Cliente *</label>
                <select name="cliente_id" id="cliente_id" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                    <option value="">Seleccione un cliente</option>
                    @foreach($clientes as $cliente)
                    <option value="{{ $cliente->id }}" {{ old('cliente_id')==$cliente->id ? 'selected' : '' }}>
                        {{ $cliente->nombre }}
                    </option>
                    @endforeach
                </select>
            </div>

            <!-- Método de Pago -->
            <div>
                <label for="metodo_pago" class="block text-sm font-medium text-gray-700 mb-2">Método de Pago *</label>
                <select name="metodo_pago" id="metodo_pago" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                    <option value="">Seleccione método de pago</option>
                    <option value="Efectivo" {{ old('metodo_pago')=='Efectivo' ? 'selected' : '' }}>Efectivo</option>
                    <option value="Tarjeta" {{ old('metodo_pago')=='Tarjeta' ? 'selected' : '' }}>Tarjeta</option>
                    <option value="Transferencia" {{ old('metodo_pago')=='Transferencia' ? 'selected' : '' }}>
                        Transferencia</option>
                </select>
            </div>
        </div>

        <!-- Sección de Productos -->
        <div class="mb-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Productos</h3>
                <button type="button" id="agregarProducto"
                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    Agregar Producto
                </button>
            </div>

            <div id="productos-container" class="space-y-4">
                <!-- Los productos se agregarán dinámicamente aquí -->
            </div>
        </div>

        <!-- Resumen de la Venta -->
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <div class="flex justify-between items-center">
                <span class="text-lg font-semibold">Total:</span>
                <span id="total-venta" class="text-2xl font-bold text-amber-700">$0.00</span>
            </div>
        </div>

        <!-- Botones de acción -->
        <div class="flex justify-end space-x-4">
            <a href="{{ route('ventas.index') }}"
                class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                Cancelar
            </a>
            <button type="submit" class="px-6 py-2 bg-amber-700 text-white rounded-lg hover:bg-amber-800 transition">
                Registrar Venta
            </button>
        </div>
    </form>
</div>

<!-- Template para fila de producto -->
<template id="producto-template">
    <div class="producto-fila border border-gray-200 rounded-lg p-4 bg-white">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">Producto *</label>
                <select name="productos[][id]" required
                    class="select-producto w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                    <option value="">Seleccione un producto</option>
                    @foreach($productos as $producto)
                    <option value="{{ $producto->id }}" data-precio="{{ $producto->precio }}"
                        data-stock="{{ $producto->stock }}" {{ old('productos.0.id')==$producto->id ? 'selected' : ''
                        }}>
                        {{ $producto->nombre }} - ${{ number_format($producto->precio, 2) }} (Stock: {{ $producto->stock
                        }})
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-3">
                <label class="block text-sm font-medium text-gray-700 mb-2">Cantidad *</label>
                <input type="number" name="productos[][cantidad]" min="1" value="1" required
                    class="input-cantidad w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
            </div>

            <div class="md:col-span-3">
                <label class="block text-sm font-medium text-gray-700 mb-2">Subtotal</label>
                <input type="text" readonly
                    class="input-subtotal w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100">
            </div>

            <div class="md:col-span-1">
                <button type="button"
                    class="btn-eliminar px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition w-full">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>

        <div class="mt-2 text-sm text-gray-600">
            <span class="stock-info">Stock disponible: </span>
            <span class="precio-info hidden">Precio unitario: $<span class="precio-valor">0.00</span></span>
        </div>
    </div>
</template>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const productosContainer = document.getElementById('productos-container');
        const agregarBtn = document.getElementById('agregarProducto');
        const productoTemplate = document.getElementById('producto-template');
        const totalElement = document.getElementById('total-venta');
        let productoCount = 0;

        // Agregar primera fila de producto
        agregarFilaProducto();

        // Evento para agregar nueva fila
        agregarBtn.addEventListener('click', agregarFilaProducto);

        // Delegación de eventos para elementos dinámicos
        productosContainer.addEventListener('change', function (e) {
            if (e.target.classList.contains('select-producto')) {
                actualizarPrecioYStock(e.target);
                validarStockEnTiempoReal(e.target);
            }
            if (e.target.classList.contains('input-cantidad')) {
                actualizarSubtotal(e.target);
                // Validar el stock del producto seleccionado
                const fila = e.target.closest('.producto-fila');
                const select = fila.querySelector('.select-producto');
                if (select.value) {
                    validarStockEnTiempoReal(select);
                }
            }
            calcularTotal();
        });

        productosContainer.addEventListener('input', function (e) {
            if (e.target.classList.contains('input-cantidad')) {
                actualizarSubtotal(e.target);
                const fila = e.target.closest('.producto-fila');
                const select = fila.querySelector('.select-producto');
                if (select.value) {
                    validarStockEnTiempoReal(select);
                }
            }
            calcularTotal();
        });

        productosContainer.addEventListener('click', function (e) {
            if (e.target.classList.contains('btn-eliminar') || e.target.closest('.btn-eliminar')) {
                const fila = e.target.closest('.producto-fila');
                if (document.querySelectorAll('.producto-fila').length > 1) {
                    fila.remove();
                    calcularTotal();
                } else {
                    alert('Debe haber al menos un producto en la venta');
                }
            }
        });

        function agregarFilaProducto() {
            const clone = productoTemplate.content.cloneNode(true);
            const selects = clone.querySelectorAll('select, input');

            selects.forEach(select => {
                const name = select.getAttribute('name');
                if (name) {
                    select.setAttribute('name', name.replace('[]', `[${productoCount}]`));
                }
            });

            productosContainer.appendChild(clone);
            productoCount++;
        }

        function actualizarPrecioYStock(select) {
            const fila = select.closest('.producto-fila');
            const selectedOption = select.options[select.selectedIndex];
            const precio = selectedOption.getAttribute('data-precio') || 0;
            const stock = selectedOption.getAttribute('data-stock') || 0;

            const precioInfo = fila.querySelector('.precio-info');
            const precioValor = fila.querySelector('.precio-valor');
            const stockInfo = fila.querySelector('.stock-info');
            const cantidadInput = fila.querySelector('.input-cantidad');

            precioValor.textContent = parseFloat(precio).toFixed(2);
            precioInfo.classList.remove('hidden');
            stockInfo.textContent = `Stock disponible: ${stock}`;

            // Establecer máximo según stock
            cantidadInput.setAttribute('max', stock);

            // Resetear cantidad si excede el nuevo stock
            if (parseInt(cantidadInput.value) > stock) {
                cantidadInput.value = stock;
            }

            actualizarSubtotal(cantidadInput);
        }

        function actualizarSubtotal(input) {
            const fila = input.closest('.producto-fila');
            const select = fila.querySelector('.select-producto');
            const selectedOption = select.options[select.selectedIndex];
            const precio = parseFloat(selectedOption.getAttribute('data-precio')) || 0;
            const cantidad = parseInt(input.value) || 0;
            const subtotalInput = fila.querySelector('.input-subtotal');

            const subtotal = precio * cantidad;
            subtotalInput.value = `$${subtotal.toFixed(2)}`;
        }

        function calcularTotal() {
            let total = 0;
            const filas = document.querySelectorAll('.producto-fila');

            filas.forEach(fila => {
                const subtotalInput = fila.querySelector('.input-subtotal');
                const valor = subtotalInput.value.replace('$', '');
                total += parseFloat(valor) || 0;
            });

            totalElement.textContent = `$${total.toFixed(2)}`;
        }

        function validarStockEnTiempoReal(select) {
            const fila = select.closest('.producto-fila');
            const cantidadInput = fila.querySelector('.input-cantidad');
            const selectedOption = select.options[select.selectedIndex];

            if (select.value && cantidadInput.value) {
                const stock = parseInt(selectedOption.getAttribute('data-stock')) || 0;
                const cantidad = parseInt(cantidadInput.value) || 0;

                if (cantidad > stock) {
                    fila.classList.add('border-red-500', 'bg-red-50');
                    cantidadInput.setCustomValidity(`Stock insuficiente. Máximo: ${stock}`);
                } else {
                    fila.classList.remove('border-red-500', 'bg-red-50');
                    cantidadInput.setCustomValidity('');
                }
            }
        }

        function validarStockAntesDeEnviar() {
            let stockValido = true;
            const errores = [];

            document.querySelectorAll('.producto-fila').forEach(fila => {
                const select = fila.querySelector('.select-producto');
                const cantidadInput = fila.querySelector('.input-cantidad');

                if (select.value && cantidadInput.value) {
                    const selectedOption = select.options[select.selectedIndex];
                    const stock = parseInt(selectedOption.getAttribute('data-stock')) || 0;
                    const cantidad = parseInt(cantidadInput.value) || 0;
                    const productoNombre = selectedOption.text.split(' - ')[0];

                    if (cantidad > stock) {
                        stockValido = false;
                        errores.push(`${productoNombre}: Stock ${stock}, solicitado ${cantidad}`);
                        fila.classList.add('border-red-500', 'bg-red-50');
                    } else {
                        fila.classList.remove('border-red-500', 'bg-red-50');
                    }
                }
            });

            if (!stockValido) {
                alert('Error de stock:\n' + errores.join('\n'));
                return false;
            }

            return true;
        }

        // Validación antes de enviar el formulario
        document.getElementById('ventaForm').addEventListener('submit', function (e) {
            const productosSeleccionados = document.querySelectorAll('.select-producto');
            let productosValidos = true;

            productosSeleccionados.forEach(select => {
                if (!select.value) {
                    productosValidos = false;
                    select.classList.add('border-red-500');
                } else {
                    select.classList.remove('border-red-500');
                }
            });

            if (!productosValidos) {
                e.preventDefault();
                alert('Por favor, seleccione un producto para todas las filas');
                return;
            }

            if (!validarStockAntesDeEnviar()) {
                e.preventDefault();
                return false;
            }
        });

        // Restaurar datos del formulario si hay error (para productos)
        @if (old('productos'))
            // Limpiar filas existentes
            productosContainer.innerHTML = '';
        productoCount = 0;

        // Recrear filas con datos antiguos
        @foreach(old('productos') as $index => $producto)
        agregarFilaProducto();
        const ultimaFila = productosContainer.lastElementChild;
        const select = ultimaFila.querySelector('.select-producto');
        const cantidadInput = ultimaFila.querySelector('.input-cantidad');

        // Establecer valores
        select.value = '{{ $producto["id"] }}';
        cantidadInput.value = '{{ $producto["cantidad"] }}';

        // Actualizar UI
        actualizarPrecioYStock(select);
        actualizarSubtotal(cantidadInput);
        @endforeach
        calcularTotal();
        @endif
    });
</script>

<style>
    .select-producto:invalid {
        border-color: #ef4444;
    }

    .border-red-500 {
        border-color: #ef4444;
    }

    .bg-red-50 {
        background-color: #fef2f2;
    }
</style>
@endsection