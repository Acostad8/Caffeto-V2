<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema Cafetería')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- AlpineJS -->
    <script src="//unpkg.com/alpinejs" defer></script>

    <style>
        .sidebar-transition {
            transition: all 0.3s ease-in-out;
        }

        .active-nav-item {
            background-color: #fef7ed;
            border-right: 4px solid #c2410c;
            color: #7c2d12;
        }

        .active-nav-item i {
            color: #c2410c;
        }

        .logo-text {
            font-family: 'Georgia', serif;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .coffee-gradient {
            background: linear-gradient(135deg, #8B4513 0%, #D2691E 100%);
        }

        .coffee-light {
            background-color: #fef7ed;
        }

        .coffee-medium {
            background-color: #fed7aa;
        }

        .coffee-dark {
            background-color: #7c2d12;
        }

        .text-coffee-dark {
            color: #7c2d12;
        }

        .text-coffee-medium {
            color: #c2410c;
        }

        .border-coffee {
            border-color: #fed7aa;
        }
    </style>
</head>

<body class="bg-amber-50">
    <!-- Contenedor principal -->
    <div class="flex h-screen" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">

        <!-- Sidebar para móvil (overlay) -->
        <div x-show="sidebarOpen" class="fixed inset-0 z-40 bg-gray-900 bg-opacity-50 lg:hidden"
            @click="sidebarOpen = false">
        </div>

        <!-- Sidebar -->
        <div x-show="sidebarOpen"
            class="fixed inset-y-0 left-0 z-50 w-64 coffee-gradient shadow-lg lg:static lg:inset-0 lg:translate-x-0 sidebar-transition">

            <!-- Logo -->
            <!-- <div class="flex items-center justify-center py-6 border-b border-amber-300">
                <div class="flex flex-col items-center">
                    <div class="h-40 w-40 bg-[url('/img/logo2.1.png')] bg-cover bg-center rounded-full"></div>

                    <span class="logo-text text-2xl text-amber-100">Caffeto</span>
                </div>
                <button @click="sidebarOpen = false"
                    class="lg:hidden text-amber-200 hover:text-white absolute top-4 right-4">
                    <i class="fas fa-times"></i>
                </button>
            </div> -->

            <!-- Logo -->
            <div class="flex items-center justify-center border-b border-gray-200">
                <div class="flex items-center px-2">
                    <div class="h-40 w-40 bg-[url('/img/logo2.1.png')] bg-cover bg-center rounded-full"></div>
                    <!-- <span class="text-xl font-bold text-white">Cafetería</span> -->
                </div>
                <button @click="sidebarOpen = false" class="lg:hidden text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Navegación -->
            <nav class="mt-6 px-4">
                <div class="space-y-2">
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center px-4 py-3 rounded-lg hover:bg-amber-700 transition-colors {{ request()->routeIs('dashboard') ? 'active-nav-item' : 'text-amber-100' }}">
                        <i class="fas fa-chart-pie w-5 mr-3"></i>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    <!-- Clientes -->
                    <a href="{{ route('clientes.index') }}"
                        class="flex items-center px-4 py-3 rounded-lg hover:bg-amber-700 transition-colors {{ request()->routeIs('clientes.*') ? 'active-nav-item' : 'text-amber-100' }}">
                        <i class="fas fa-users w-5 mr-3"></i>
                        <span class="font-medium">Clientes</span>
                    </a>

                    <!-- Proveedores -->
                    <a href="{{ route('proveedores.index') }}"
                        class="flex items-center px-4 py-3 rounded-lg hover:bg-amber-700 transition-colors {{ request()->routeIs('proveedores.*') ? 'active-nav-item' : 'text-amber-100' }}">
                        <i class="fas fa-truck w-5 mr-3"></i>
                        <span class="font-medium">Proveedores</span>
                    </a>

                    <!-- Productos -->
                    <a href="{{ route('productos.index') }}"
                        class="flex items-center px-4 py-3 rounded-lg hover:bg-amber-700 transition-colors {{ request()->routeIs('productos.*') ? 'active-nav-item' : 'text-amber-100' }}">
                        <i class="fas fa-coffee w-5 mr-3"></i>
                        <span class="font-medium">Productos</span>
                        @if(isset($productosBajoStock) && $productosBajoStock->count() > 0)
                        <span class="ml-auto px-2 py-1 text-xs bg-red-500 text-white rounded-full">
                            {{ $productosBajoStock->count() }}
                        </span>
                        @endif
                    </a>

                    <!-- Inventario -->
                    <a href="{{ route('inventario.index') }}"
                        class="flex items-center px-4 py-3 rounded-lg hover:bg-amber-700 transition-colors {{ request()->routeIs('inventario.*') ? 'active-nav-item' : 'text-amber-100' }}">
                        <i class="fas fa-warehouse w-5 mr-3"></i>
                        <span class="font-medium">Inventario</span>
                    </a>

                    <!-- Ventas -->
                    <a href="{{ route('ventas.index') }}"
                        class="flex items-center px-4 py-3 rounded-lg hover:bg-amber-700 transition-colors {{ request()->routeIs('ventas.*') ? 'active-nav-item' : 'text-amber-100' }}">
                        <i class="fas fa-cash-register w-5 mr-3"></i>
                        <span class="font-medium">Ventas</span>
                    </a>

                </div>
            </nav>

            <!-- Información del día -->
            <!-- <div class="mt-8 mx-4 p-4 bg-amber-800 bg-opacity-50 rounded-lg">
                <div class="text-amber-100 text-sm">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-mug-hot mr-2"></i>
                        <span class="font-medium">Especial del día</span>
                    </div>
                    <p class="text-xs">Cappuccino con canela</p>
                </div>
            </div> -->
        </div>

        <!-- Contenido principal -->
        <div class="flex-1 flex flex-col overflow-hidden">

            <!-- Header -->
            <header class="bg-white shadow-sm border-b border-coffee">
                <div class="flex items-center justify-between px-6 py-4">
                    <!-- Botón menú móvil y breadcrumbs -->
                    <div class="flex items-center">
                        <button @click="sidebarOpen = true"
                            class="lg:hidden text-coffee-dark hover:text-coffee-medium mr-4">
                            <i class="fas fa-bars text-lg"></i>
                        </button>

                        <!-- Breadcrumbs -->
                        <nav class="flex" aria-label="Breadcrumb">
                            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                                <li class="inline-flex items-center">
                                    <a href="{{ route('dashboard') }}"
                                        class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-coffee-medium">
                                        <i class="fas fa-home mr-2"></i>
                                        Inicio
                                    </a>
                                </li>
                                @yield('breadcrumbs')
                            </ol>
                        </nav>
                    </div>

                    <!-- Usuario -->
                    <div class="flex items-center space-x-4">
                        <!-- Notificaciones -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="text-coffee-dark hover:text-coffee-medium">
                                <i class="fas fa-bell text-xl"></i>
                                <span
                                    class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
                            </button>

                            <!-- Dropdown Notificaciones -->
                            <div x-show="open" @click.away="open = false"
                                class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 py-2 z-50">
                                <div class="px-4 py-2 border-b border-gray-100">
                                    <p class="text-sm font-medium text-gray-900">Notificaciones</p>
                                </div>
                                <div class="max-h-60 overflow-y-auto">
                                    <a href="#"
                                        class="flex items-start px-4 py-3 hover:bg-amber-50 border-b border-gray-100">
                                        <div class="flex-shrink-0 bg-amber-100 rounded-full p-2 mr-3">
                                            <i class="fas fa-coffee text-amber-600"></i>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-sm text-gray-800">Stock bajo de café colombiano</p>
                                            <p class="text-xs text-gray-500 mt-1">Hace 2 horas</p>
                                        </div>
                                    </a>
                                    <a href="#"
                                        class="flex items-start px-4 py-3 hover:bg-amber-50 border-b border-gray-100">
                                        <div class="flex-shrink-0 bg-green-100 rounded-full p-2 mr-3">
                                            <i class="fas fa-shopping-cart text-green-600"></i>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-sm text-gray-800">Nuevo pedido #1245</p>
                                            <p class="text-xs text-gray-500 mt-1">Hace 4 horas</p>
                                        </div>
                                    </a>
                                    <a href="#" class="flex items-start px-4 py-3 hover:bg-amber-50">
                                        <div class="flex-shrink-0 bg-blue-100 rounded-full p-2 mr-3">
                                            <i class="fas fa-truck text-blue-600"></i>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-sm text-gray-800">Entrega de proveedor programada</p>
                                            <p class="text-xs text-gray-500 mt-1">Ayer</p>
                                        </div>
                                    </a>
                                </div>
                                <div class="px-4 py-2 border-t border-gray-100">
                                    <a href="#" class="text-xs text-coffee-medium font-medium hover:text-coffee-dark">
                                        Ver todas las notificaciones
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Perfil de usuario -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open"
                                class="flex items-center space-x-3 text-gray-700 hover:text-gray-900 focus:outline-none">
                                <div
                                    class="w-10 h-10 coffee-gradient rounded-full flex items-center justify-center text-white font-semibold shadow-sm">
                                    {{ Auth::user() ? substr(Auth::user()->name, 0, 1) : 'U' }}
                                </div>
                                <div class="hidden md:block text-left">
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ Auth::user()->name ?? 'Usuario' }}
                                    </p>
                                    <p class="text-xs text-gray-500">Administrador</p>
                                </div>
                                <i class="fas fa-chevron-down text-xs text-gray-400 hidden md:block"></i>
                            </button>

                            <!-- Dropdown Perfil -->
                            <div x-show="open" @click.away="open = false"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">

                                @if(Auth::check())
                                <div class="px-4 py-2 border-b border-gray-100">
                                    <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                                </div>

                                <a href="#"
                                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-amber-50 transition-colors">
                                    <i class="fas fa-user w-4 mr-3 text-gray-400"></i>
                                    Mi Perfil
                                </a>

                                <a href="#"
                                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-amber-50 transition-colors">
                                    <i class="fas fa-cog w-4 mr-3 text-gray-400"></i>
                                    Configuración
                                </a>

                                <div class="border-t border-gray-100 mt-1"></div>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                        <i class="fas fa-sign-out-alt w-4 mr-3"></i>
                                        Cerrar Sesión
                                    </button>
                                </form>
                                @else
                                <a href="{{ route('login') }}"
                                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-amber-50 transition-colors">
                                    <i class="fas fa-sign-in-alt w-4 mr-3 text-gray-400"></i>
                                    Iniciar Sesión
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Contenido de la página -->
            <main class="flex-1 overflow-y-auto coffee-light p-6">
                <!-- Alertas -->
                @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        <p class="text-green-800 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
                @endif

                @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                        <p class="text-red-800 font-medium">{{ session('error') }}</p>
                    </div>
                </div>
                @endif

                @if($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-red-500 mr-3"></i>
                        <div>
                            <p class="text-red-800 font-medium">Por favor corrige los siguientes errores:</p>
                            <ul class="text-red-700 text-sm mt-1 list-disc list-inside">
                                @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Contenido específico de cada página -->
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-white border-t border-coffee py-4 px-6">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="text-sm text-gray-600">
                        &copy; {{ date('Y') }} Caffeto "Lo Mejor"
                        @if(Auth::check())
                        - <span class="text-coffee-medium font-medium">Bienvenido, {{ Auth::user()->name }}!</span>
                        @endif
                    </div>
                    <div class="flex items-center space-x-4 mt-2 md:mt-0">
                        <span class="text-xs text-gray-500">
                            <i class="fas fa-clock mr-1"></i>
                            {{ now()->format('d/m/Y H:i') }}
                        </span>
                        <span class="text-xs text-coffee-medium">
                            <i class="fas fa-mug-hot mr-1"></i>
                            Serviendo felicidad desde 2010
                        </span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Scripts adicionales -->
    @yield('scripts')
</body>

</html>