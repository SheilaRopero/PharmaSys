@extends('layouts.app')

@section('title', 'Nueva Venta - PharmaSys')
@section('page-title', 'Nueva Venta')

@section('content')

<!-- Mensajes de error -->
@if($errors->any())
    <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
        <h4 class="font-bold mb-2">Errores encontrados:</h4>
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Contenedor Principal -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <!-- Columna Izquierda (Formulario) -->
    <div class="lg:col-span-2">
        <form action="{{ route('ventas.store') }}" method="POST" id="formVenta" class="space-y-6">
            @csrf

            <!-- Datos del Cliente -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-user mr-2 text-blue-600"></i> Datos del Cliente
                </h3>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="cliente_nombre" class="block text-sm font-medium text-gray-700">Nombre *</label>
                        <input 
                            type="text" 
                            id="cliente_nombre" 
                            name="cliente_nombre" 
                            value="{{ old('cliente_nombre') }}"
                            required
                            class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('cliente_nombre') border-red-500 @enderror"
                            placeholder="Nombre del cliente"
                        >
                        @error('cliente_nombre')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="cliente_documento" class="block text-sm font-medium text-gray-700">Documento</label>
                        <input 
                            type="text" 
                            id="cliente_documento" 
                            name="cliente_documento" 
                            value="{{ old('cliente_documento') }}"
                            class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            placeholder="CC, NIT, etc."
                        >
                    </div>

                    <div>
                        <label for="cliente_email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input 
                            type="email" 
                            id="cliente_email" 
                            name="cliente_email" 
                            value="{{ old('cliente_email') }}"
                            class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            placeholder="correo@ejemplo.com"
                        >
                    </div>

                    <div>
                        <label for="cliente_telefono" class="block text-sm font-medium text-gray-700">Teléfono</label>
                        <input 
                            type="tel" 
                            id="cliente_telefono" 
                            name="cliente_telefono" 
                            value="{{ old('cliente_telefono') }}"
                            class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            placeholder="+57 300 123 4567"
                        >
                    </div>
                </div>
            </div>

            <!-- Carrito de Compra -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-shopping-cart mr-2 text-blue-600"></i> Productos
                </h3>

                <div class="mb-4">
                    <label for="producto_select" class="block text-sm font-medium text-gray-700 mb-2">Seleccionar Producto</label>
                    <select id="producto_select" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Selecciona un producto --</option>
                        @foreach($productos as $producto)
                            <option value="{{ $producto->id_producto }}" data-nombre="{{ $producto->nombre }}" data-precio="{{ $producto->precio_venta }}" data-stock="{{ $producto->stock }}">
                                {{ $producto->nombre }} - Stock: {{ $producto->stock }} - ${{ number_format($producto->precio_venta, 2) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tabla del Carrito -->
                <div class="overflow-x-auto mb-4">
                    <table class="w-full text-sm border">
                        <thead class="bg-gray-100 border-b">
                            <tr>
                                <th class="px-4 py-2 text-left">Producto</th>
                                <th class="px-4 py-2 text-right">Precio</th>
                                <th class="px-4 py-2 text-right">Cant.</th>
                                <th class="px-4 py-2 text-right">Desc.</th>
                                <th class="px-4 py-2 text-right">Subtotal</th>
                                <th class="px-4 py-2 text-center">Acción</th>
                            </tr>
                        </thead>
                        <tbody id="carritoItems">
                            <!-- Los items se agregan aquí -->
                        </tbody>
                    </table>
                </div>

                <input type="hidden" id="productosJSON" name="productos" value="[]">
            </div>

            <!-- Descuentos y Impuestos -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-percentage mr-2 text-blue-600"></i> Descuentos e Impuestos
                </h3>

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label for="descuento_general" class="block text-sm font-medium text-gray-700">Descuento General ($)</label>
                        <input 
                            type="number" 
                            id="descuento_general" 
                            name="descuento_general" 
                            value="{{ old('descuento_general', 0) }}"
                            step="0.01"
                            min="0"
                            class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            placeholder="0.00"
                            onchange="actualizarTotales()"
                        >
                    </div>

                    <div>
                        <label for="impuesto" class="block text-sm font-medium text-gray-700">Impuesto/IVA ($)</label>
                        <input 
                            type="number" 
                            id="impuesto" 
                            name="impuesto" 
                            value="{{ old('impuesto', 0) }}"
                            step="0.01"
                            min="0"
                            class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            placeholder="0.00"
                            onchange="actualizarTotales()"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Total a Pagar</label>
                        <div class="mt-1 text-3xl font-bold text-green-600" id="totalAPagar">$0.00</div>
                    </div>
                </div>
            </div>

            <!-- Notas -->
            <div class="bg-white rounded-lg shadow p-6">
                <label for="notas" class="block text-sm font-medium text-gray-700">Notas (Opcional)</label>
                <textarea 
                    id="notas" 
                    name="notas" 
                    rows="*
