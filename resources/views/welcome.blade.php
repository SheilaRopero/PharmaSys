@extends('layouts.app')

@section('content')

<!-- HEADER/NAVBAR -->
<header class="bg-white shadow-md sticky top-0 z-50">
    <nav class="container mx-auto px-4 py-4 flex items-center justify-between">
        <!-- Logo -->
        <div class="flex items-center space-x-2">
            <i class="fas fa-pills text-green-500 text-2xl"></i>
            <span class="text-2xl font-bold text-gray-900">PharmaSys</span>
        </div>
        
        <!-- Menu Desktop -->
        <div class="hidden md:flex space-x-8">
            <a href="#inicio" class="text-gray-700 hover:text-blue-600 transition">Inicio</a>
            <a href="#funciones" class="text-gray-700 hover:text-blue-600 transition">Funciones</a>
            <a href="#nosotros" class="text-gray-700 hover:text-blue-600 transition">Nosotros</a>
            <a href="#contacto" class="text-gray-700 hover:text-blue-600 transition">Contacto</a>
        </div>
        
        <!-- Botón Login -->
        <button class="btn-primary">
            <i class="fas fa-sign-in-alt mr-2"></i> Iniciar Sesión
        </button>
    </nav>
</header>

<!-- HERO SECTION -->
<section id="inicio" class="bg-gradient-to-br from-blue-50 to-white py-20">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <!-- Contenido Izquierdo -->
            <div>
                <h1 class="text-5xl font-bold text-gray-900 mb-6">
                    Gestión Inteligente para Droguerías
                </h1>
                <p class="text-xl text-gray-600 mb-8">
                    Automatiza inventarios, ventas, compras, facturación y control de medicamentos desde una sola plataforma.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    <button class="btn-primary flex items-center justify-center">
                        <i class="fas fa-rocket mr-2"></i> Comenzar Ahora
                    </button>
                    <button class="btn-secondary flex items-center justify-center">
                        <i class="fas fa-star mr-2"></i> Ver Características
                    </button>
                </div>
                
                <!-- Características destacadas -->
                <div class="mt-12 grid grid-cols-3 gap-6">
                    <div class="flex flex-col items-center">
                        <i class="fas fa-shield-alt text-green-500 text-3xl mb-2"></i>
                        <span class="text-sm text-gray-600 text-center">Seguro y Confiable</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <i class="fas fa-cloud text-blue-500 text-3xl mb-2"></i>
                        <span class="text-sm text-gray-600 text-center">En la Nube</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <i class="fas fa-mobile-alt text-purple-500 text-3xl mb-2"></i>
                        <span class="text-sm text-gray-600 text-center">Acceso desde cualquier dispositivo</span>
                    </div>
                </div>
            </div>
            
            <!-- Imagen Derecha (Dashboard Preview) -->
            <div class="hidden md:block">
                <div class="bg-white rounded-lg shadow-2xl overflow-hidden border-8 border-gray-200">
                    <div class="bg-gray-900 text-white p-4">
                        <div class="flex space-x-2">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                        </div>
                    </div>
                    <div class="p-8 bg-gradient-to-br from-blue-50 to-gray-100 h-96 flex items-center justify-center">
                        <div class="text-center">
                            <i class="fas fa-chart-line text-blue-600 text-6xl mb-4"></i>
                            <p class="text-gray-600 font-semibold">Dashboard en tiempo real</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FEATURES SECTION (8 características) -->
<section id="funciones" class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-4 text-gray-900">
            ¿Qué puedes hacer con <span class="text-blue-600">PharmaSys</span>?
        </h2>
        <p class="text-center text-gray-600 mb-16 text-lg">
            Todo lo que necesitas para gestionar tu droguería de manera eficiente
        </p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Feature 1: Inventario -->
            <div class="bg-gradient-to-br from-orange-50 to-white p-8 rounded-lg shadow-md hover:shadow-lg transition text-center border-t-4 border-orange-400">
                <i class="fas fa-box text-4xl text-orange-500 mb-4"></i>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Inventario</h3>
                <p class="text-gray-600">Controla el stock de medicamentos en tiempo real y recibe alertas para evitar pérdidas por vencimientos.</p>
            </div>
            
            <!-- Feature 2: Ventas -->
            <div class="bg-gradient-to-br from-blue-50 to-white p-8 rounded-lg shadow-md hover:shadow-lg transition text-center border-t-4 border-blue-400">
                <i class="fas fa-shopping-cart text-4xl text-blue-500 mb-4"></i>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Ventas</h3>
                <p class="text-gray-600">Realiza ventas rápidas, registra pagos y genera comprobantes de forma sencilla.</p>
            </div>
            
            <!-- Feature 3: Compras -->
            <div class="bg-gradient-to-br from-green-50 to-white p-8 rounded-lg shadow-md hover:shadow-lg transition text-center border-t-4 border-green-400">
                <i class="fas fa-dolly text-4xl text-green-500 mb-4"></i>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Compras</h3>
                <p class="text-gray-600">Gestiona compras a proveedores y controla los costos de tus productos.</p>
            </div>
            
            <!-- Feature 4: Facturación -->
            <div class="bg-gradient-to-br from-purple-50 to-white p-8 rounded-lg shadow-md hover:shadow-lg transition text-center border-t-4 border-purple-400">
                <i class="fas fa-file-invoice text-4xl text-purple-500 mb-4"></i>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Facturación</h3>
                <p class="text-gray-600">Genera facturas electrónicas y lleva el control de documentos automáticamente.</p>
            </div>
            
            <!-- Feature 5: Vencimientos -->
            <div class="bg-gradient-to-br from-red-50 to-white p-8 rounded-lg shadow-md hover:shadow-lg transition text-center border-t-4 border-red-400">
                <i class="fas fa-hourglass-end text-4xl text-red-500 mb-4"></i>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Vencimientos</h3>
                <p class="text-gray-600">Controla los lotes de medicamentos y recibe alertas para evitar pérdidas.</p>
            </div>
            
            <!-- Feature 6: Clientes -->
            <div class="bg-gradient-to-br from-indigo-50 to-white p-8 rounded-lg shadow-md hover:shadow-lg transition text-center border-t-4 border-indigo-400">
                <i class="fas fa-users text-4xl text-indigo-500 mb-4"></i>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Clientes</h3>
                <p class="text-gray-600">Administra la información de tus clientes y su historial de compras.</p>
            </div>
            
            <!-- Feature 7: Proveedores -->
            <div class="bg-gradient-to-br from-cyan-50 to-white p-8 rounded-lg shadow-md hover:shadow-lg transition text-center border-t-4 border-cyan-400">
                <i class="fas fa-truck text-4xl text-cyan-500 mb-4"></i>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Proveedores</h3>
                <p class="text-gray-600">Lleva el registro de proveedores y su información de contacto.</p>
            </div>
            
            <!-- Feature 8: Reportes -->
            <div class="bg-gradient-to-br from-pink-50 to-white p-8 rounded-lg shadow-md hover:shadow-lg transition text-center border-t-4 border-pink-400">
                <i class="fas fa-chart-bar text-4xl text-pink-500 mb-4"></i>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Reportes</h3>
                <p class="text-gray-600">Genera reportes detallados de ventas, compras e inventario.</p>
            </div>
        </div>
    </div>
</section>

<!-- STATS SECTION -->
<section class="bg-gradient-to-r from-blue-600 to-green-500 py-16 text-white">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">
            Plataforma completa para tu droguería
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="text-5xl font-bold mb-2">+1000</div>
                <div class="text-lg opacity-90">Productos registrados</div>
            </div>
            <div class="text-center">
                <div class="text-5xl font-bold mb-2">+500</div>
                <div class="text-lg opacity-90">Clientes activos</div>
            </div>
            <div class="text-center">
                <div class="text-5xl font-bold mb-2">+50</div>
                <div class="text-lg opacity-90">Proveedores</div>
            </div>
            <div class="text-center">
                <div class="text-5xl font-bold mb-2">24/7</div>
                <div class="text-lg opacity-90">Disponible</div>
            </div>
        </div>
    </div>
</section>

<!-- BENEFITS SECTION -->
<section id="nosotros" class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-4 text-gray-900">
            ¿Por qué elegir <span class="text-blue-600">PharmaSys</span>?
        </h2>
        <p class="text-center text-gray-600 mb-16 text-lg">
            Razones por las que confían en nosotros
        </p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- Columna izquierda -->
            <div class="space-y-6">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-500 text-2xl mt-1"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Control total de tu inventario</h3>
                        <p class="text-gray-600 mt-2">Gestiona todos tus productos en un solo lugar</p>
                    </div>
                </div>
                
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-500 text-2xl mt-1"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Ahorra tiempo en procesos administrativos</h3>
                        <p class="text-gray-600 mt-2">Automatiza tareas repetitivas</p>
                    </div>
                </div>
                
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-500 text-2xl mt-1"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Reduce pérdidas por vencimientos</h3>
                        <p class="text-gray-600 mt-2">Recibe alertas automáticas</p>
                    </div>
                </div>
            </div>
            
            <!-- Columna derecha -->
            <div class="space-y-6">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-500 text-2xl mt-1"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Mejora la atención a tus clientes</h3>
                        <p class="text-gray-600 mt-2">Consultas más rápidas y precisas</p>
                    </div>
                </div>
                
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-500 text-2xl mt-1"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Información segura y resguardada</h3>
                        <p class="text-gray-600 mt-2">Cumple con regulaciones sanitarias</p>
                    </div>
                </div>
                
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-500 text-2xl mt-1"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Sistema fácil, moderno y responsivo</h3>
                        <p class="text-gray-600 mt-2">Funciona en cualquier dispositivo</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer id="contacto" class="bg-gray-900 text-white py-16">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
            <!-- Columna 1: Logo y descripción -->
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <i class="fas fa-pills text-green-400 text-2xl"></i>
                    <span class="text-2xl font-bold">PharmaSys</span>
                </div>
                <p class="text-gray-400">Sistema Integral de Gestión para Droguerías</p>
            </div>
            
            <!-- Columna 2: Enlaces rápidos -->
            <div>
                <h4 class="text-lg font-bold mb-4">Enlaces rápidos</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="#" class="hover:text-white transition">Inicio</a></li>
                    <li><a href="#" class="hover:text-white transition">Funciones</a></li>
                    <li><a href="#" class="hover:text-white transition">Nosotros</a></li>
                    <li><a href="#" class="hover:text-white transition">Contacto</a></li>
                </ul>
            </div>
            
            <!-- Columna 3: Contacto -->
            <div>
                <h4 class="text-lg font-bold mb-4">Contacto</h4>
                <ul class="space-y-3 text-gray-400">
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-envelope"></i>
                        <span>contacto@pharmasys.com</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-phone"></i>
                        <span>+57 300 123 4567</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Calle 123 #45-67, Bogotá, Colombia</span>
                    </li>
                </ul>
            </div>
            
            <!-- Columna 4: Newsletter -->
            <div>
                <h4 class="text-lg font-bold mb-4">Newsletter</h4>
                <p class="text-gray-400 mb-4">Recibe novedades y actualizaciones del sistema.</p>
                <div class="flex gap-2">
                    <input type="email" placeholder="Tu correo electrónico" class="flex-1 px-4 py-2 rounded text-gray-900">
                    <button class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded transition">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Copyright -->
        <div class="border-t border-gray-700 pt-8 text-center text-gray-400">
            <p>&copy; 2026 PharmaSys. Todos los derechos reservados.</p>
        </div>
    </div>
</footer>

@endsection