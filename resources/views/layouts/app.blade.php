<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PharmaSys')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
<script>
    // Forzar compilación de Tailwind
    tailwind.config = {
        theme: {
            extend: {}
        }
    }
</script>   

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js para gráficos -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .sidebar-active {
            background-color: #2563eb;
            color: white;
        }
        
        .transition-all {
            transition: all 0.3s ease;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- SIDEBAR -->
        <aside class="w-64 bg-gray-900 text-white flex flex-col">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-700">
                <div class="flex items-center space-x-2 mb-2">
                    <i class="fas fa-pills text-green-400 text-2xl"></i>
                    <span class="text-2xl font-bold">PharmaSys</span>
                </div>
                <p class="text-sm text-gray-400">Sistema de Gestión</p>
            </div>

            <!-- Menú de navegación -->
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('dashboard') ? 'sidebar-active' : 'hover:bg-gray-800' }}">
                    <i class="fas fa-chart-line w-5"></i>
                    <span>Dashboard</span>
                </a>

                <!-- Inventario -->
                <div class="mt-4">
                    <p class="px-4 py-2 text-xs font-semibold text-gray-400 uppercase">Operaciones</p>
                </div>

                <a href="{{ route('categorias.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('categorias.*') ? 'sidebar-active' : 'hover:bg-gray-800' }}">
                    <i class="fas fa-boxes w-5"></i>
                    <span>Categorías</span>
                </a>

                <a href="{{ route('productos.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('productos.*') ? 'sidebar-active' : 'hover:bg-gray-800' }}">
                    <i class="fas fa-pills w-5"></i>
                    <span>Productos</span>
                </a>

                <a href="{{ route('ventas.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('ventas.*') ? 'sidebar-active' : 'hover:bg-gray-800' }}">
                    <i class="fas fa-receipt w-5"></i>
                    <span>Ventas</span>
                </a>

                <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-all hover:bg-gray-800">
                    <i class="fas fa-shopping-bag w-5"></i>
                    <span>Compras</span>
                </a>

                <!-- Gestión -->
                <div class="mt-4">
                    <p class="px-4 py-2 text-xs font-semibold text-gray-400 uppercase">Gestión</p>
                </div>

                <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-all hover:bg-gray-800">
                    <i class="fas fa-users w-5"></i>
                    <span>Clientes</span>
                </a>

                <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-all hover:bg-gray-800">
                    <i class="fas fa-file-invoice w-5"></i>
                    <span>Facturas</span>
                </a>

                <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-all hover:bg-gray-800">
                    <i class="fas fa-chart-bar w-5"></i>
                    <span>Reportes</span>
                </a>

                <!-- Configuración -->
                <div class="mt-4">
                    <p class="px-4 py-2 text-xs font-semibold text-gray-400 uppercase">Sistema</p>
                </div>

                <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-all hover:bg-gray-800">
                    <i class="fas fa-cog w-5"></i>
                    <span>Configuración</span>
                </a>
            </nav>

            <!-- Footer del Sidebar -->
            <div class="p-4 border-t border-gray-700">
                <div class="flex items-center space-x-3 px-4 py-3 rounded-lg bg-gray-800">
                    <i class="fas fa-user-circle text-2xl"></i>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold truncate">{{ auth()->user()->nombre }}</p>
                        <p class="text-xs text-gray-400 truncate">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                
                <form action="{{ route('logout') }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg transition-all hover:bg-red-600">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span>Cerrar Sesión</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- TOP BAR -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="px-8 py-4 flex items-center justify-between">
                    <h1 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                    
                    <div class="flex items-center space-x-4">
                        <button class="p-2 hover:bg-gray-100 rounded-lg transition">
                            <i class="fas fa-bell text-gray-600"></i>
                        </button>
                        <button class="p-2 hover:bg-gray-100 rounded-lg transition">
                            <i class="fas fa-envelope text-gray-600"></i>
                        </button>
                    </div>
                </div>
            </header>

            <!-- PAGE CONTENT -->
            <main class="flex-1 overflow-y-auto p-8">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>