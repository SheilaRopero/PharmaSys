@extends('layouts.app')

@section('title', 'Editar Producto - PharmaSys')
@section('page-title', 'Editar Producto')

@section('content')

<div class="max-w-4xl mx-auto bg-white rounded-lg shadow p-8">
    <form action="{{ route('productos.update', $producto->id_producto) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-2 gap-6">
            <!-- Categoría -->
            <div>
                <label for="id_categoria" class="block text-sm font-medium text-gray-700">Categoría *</label>
                <select 
                    id="id_categoria" 
                    name="id_categoria" 
                    required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('id_categoria') border-red-500 @enderror"
                >
                    <option value="">Selecciona una categoría</option>
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id_categoria }}" {{ old('id_categoria', $producto->id_categoria) == $categoria->id_categoria ? 'selected' : '' }}>
                            {{ $categoria->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('id_categoria')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nombre -->
            <div>
                <label for="nombre" class="block text-sm font-medium text-gray-700">Nombre del Producto *</label>
                <input 
                    type="text" 
                    id="nombre" 
                    name="nombre" 
                    value="{{ old('nombre', $producto->nombre) }}"
                    required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('nombre') border-red-500 @enderror"
                    placeholder="Ej: Ibuprofeno 400mg"
                >
                @error('nombre')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Descripción -->
        <div>
            <label for="descripcion" class="block text-sm font-medium text-gray-700">Descripción</label>
            <textarea 
                id="descripcion" 
                name="descripcion" 
                rows="3"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                placeholder="Descripción del producto"
            >{{ old('descripcion', $producto->descripcion) }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-6">
            <!-- Código de Barras -->
            <div>
                <label for="codigo_barras" class="block text-sm font-medium text-gray-700">Código de Barras *</label>
                <input 
                    type="text" 
                    id="codigo_barras" 
                    name="codigo_barras" 
                    value="{{ old('codigo_barras', $producto->codigo_barras) }}"
                    required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('codigo_barras') border-red-500 @enderror"
                    placeholder="Ej: 7501234567890"
                >
                @error('codigo_barras')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Marca -->
            <div>
                <label for="marca" class="block text-sm font-medium text-gray-700">Marca</label>
                <input 
                    type="text" 
                    id="marca" 
                    name="marca" 
                    value="{{ old('marca', $producto->marca) }}"
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Ej: Bayer"
                >
            </div>
        </div>

        <div class="grid grid-cols-3 gap-6">
            <!-- Presentación -->
            <div>
                <label for="presentacion" class="block text-sm font-medium text-gray-700">Presentación</label>
                <input 
                    type="text" 
                    id="presentacion" 
                    name="presentacion" 
                    value="{{ old('presentacion', $producto->presentacion) }}"
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Ej: 400mg"
                >
            </div>

            <!-- Lote -->
            <div>
                <label for="lote" class="block text-sm font-medium text-gray-700">Lote</label>
                <input 
                    type="text" 
                    id="lote" 
                    name="lote" 
                    value="{{ old('lote', $producto->lote) }}"
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Ej: L12345"
                >
            </div>

            <!-- Fecha de Vencimiento -->
            <div>
                <label for="fecha_vencimiento" class="block text-sm font-medium text-gray-700">Fecha de Vencimiento</label>
                <input 
                    type="date" 
                    id="fecha_vencimiento" 
                    name="fecha_vencimiento" 
                    value="{{ old('fecha_vencimiento', $producto->fecha_vencimiento) }}"
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                >
            </div>
        </div>

        <div class="grid grid-cols-4 gap-6">
            <!-- Precio de Compra -->
            <div>
                <label for="precio_compra" class="block text-sm font-medium text-gray-700">Precio Compra *</label>
                <input 
                    type="number" 
                    id="precio_compra" 
                    name="precio_compra" 
                    value="{{ old('precio_compra', $producto->precio_compra) }}"
                    step="0.01"
                    required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('precio_compra') border-red-500 @enderror"
                    placeholder="0.00"
                >
                @error('precio_compra')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Precio de Venta -->
            <div>
                <label for="precio_venta" class="block text-sm font-medium text-gray-700">Precio Venta *</label>
                <input 
                    type="number" 
                    id="precio_venta" 
                    name="precio_venta" 
                    value="{{ old('precio_venta', $producto->precio_venta) }}"
                    step="0.01"
                    required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('precio_venta') border-red-500 @enderror"
                    placeholder="0.00"
                >
                @error('precio_venta')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Stock -->
            <div>
                <label for="stock" class="block text-sm font-medium text-gray-700">Stock *</label>
                <input 
                    type="number" 
                    id="stock" 
                    name="stock" 
                    value="{{ old('stock', $producto->stock) }}"
                    required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('stock') border-red-500 @enderror"
                    placeholder="0"
                >
                @error('stock')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Stock Mínimo -->
            <div>
                <label for="stock_minimo" class="block text-sm font-medium text-gray-700">Stock Mínimo *</label>
                <input 
                    type="number" 
                    id="stock_minimo" 
                    name="stock_minimo" 
                    value="{{ old('stock_minimo', $producto->stock_minimo) }}"
                    required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('stock_minimo') border-red-500 @enderror"
                    placeholder="10"
                >
                @error('stock_minimo')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Estado -->
        <div>
            <label for="estado" class="block text-sm font-medium text-gray-700">Estado *</label>
            <select 
                id="estado" 
                name="estado" 
                required
                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
            >
                <option value="activo" {{ old('estado', $producto->estado) == 'activo' ? 'selected' : '' }}>Activo</option>
                <option value="inactivo" {{ old('estado', $producto->estado) == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
            </select>
            @error('estado')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Botones -->
        <div class="flex gap-4">
            <button 
                type="submit" 
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition"
            >
                <i class="fas fa-save mr-2"></i> Actualizar
            </button>
            <a href="{{ route('productos.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg transition">
                <i class="fas fa-times mr-2"></i> Cancelar
            </a>
        </div>
    </form>
</div>

@endsection