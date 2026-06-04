@extends('layouts.app')

@section('title', 'Categorías - PharmaSys')
@section('page-title', 'Gestión de Categorías')

@section('content')

<div class="mb-6">
    <a href="{{ route('categorias.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition">
        <i class="fas fa-plus mr-2"></i> Nueva Categoría
    </a>
</div>

<!-- Mensajes de éxito -->
@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
    </div>
@endif

<!-- Tabla de Categorías -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Nombre</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Descripción</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Estado</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($categorias as $categoria)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $categoria->id_categoria }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $categoria->nombre }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $categoria->descripcion ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-sm">
                        @if($categoria->estado == 'activo')
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium">Activo</span>
                        @else
                            <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-medium">Inactivo</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm space-x-2">
                        <a href="{{ route('categorias.edit', $categoria->id_categoria) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded transition">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <form action="{{ route('categorias.destroy', $categoria->id_categoria) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded transition" onclick="return confirm('¿Estás seguro?')">
                                <i class="fas fa-trash"></i> Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-3xl mb-2"></i>
                        <p>No hay categorías registradas</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection