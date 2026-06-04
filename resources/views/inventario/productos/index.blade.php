@extends('layouts.app')

@section('title', 'Productos - PharmaSys')
@section('page-title', 'Gestión de Productos')

@section('content')

<div class="mb-6">
    <a href="{{ route('productos.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition">
        <i class="fas fa-plus mr-2"></i> Nuevo Producto
    </a>
</div>

<!-- Mensajes de éxito -->
@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
    </div>
@endif

<!-- Tabla de Productos -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Código</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Nombre</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Categoría</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Marca</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Precio Venta</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Stock</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Estado</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($productos as $producto)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $producto->codigo_barras }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $producto->nombre }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $producto->categoria->nombre }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $producto->marca ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-green-600">${{ number_format($producto->precio_venta, 2) }}</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="@if($producto->stock < $producto->stock_minimo) bg-red-100 text-red-800 @else bg-green-100 text-green-800 @endif px-3 py-1 rounded-full text-xs font-medium">
                            {{ $producto->stock }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        @if($producto->estado == 'activo')
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium">Activo</span>
                        @else
                            <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-medium">Inactivo</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm space-x-2">
                        <a href="{{ route('productos.edit', $producto->id_producto) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded transition text-xs">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('productos.destroy', $producto->id_producto) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded transition text-xs" onclick="return confirm('¿Estás seguro?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-3xl mb-2"></i>
                        <p>No hay productos registrados</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Paginación -->
<div class="mt-6">
    {{ $productos->links() }}
</div>

@endsection