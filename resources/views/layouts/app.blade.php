<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Caffeto')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <nav class="bg-purple-600 p-4 text-white">
        <div class="container mx-auto flex justify-between">
            <h1 class="font-bold text-xl">Caffeto</h1>
            <div class="space-x-4">
                <a href="{{ route('clientes.index') }}">Clientes</a>
                <a href="{{ route('proveedores.index') }}">Proveedores</a>
                <a href="{{ route('productos.index') }}">Productos</a>
                <a href="{{ route('inventario.index') }}">Inventario</a>
                <a href="{{ route('ventas.index') }}">Ventas</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto p-6">
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif

        @yield('content')
    </main>
</body>

</html>