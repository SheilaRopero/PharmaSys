@extends('layouts.app')

@section('title', 'Ventas - PharmaSys')
@section('page-title', 'Gestión de Ventas')

@section('content')

<div class="mb-6">
    <a href="{{ route('ventas.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition">
        <i class="fas fa-plus mr-2"></i> Nueva Venta
    </a>
</div>

<!-- Mensajes -->
@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
        <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
    </div>
@endif

<!-- Estadísticas rápidas -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Total Ventas -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total Ventas Hoy</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ count($ventas) }}</p>
            </div>
            <div class="bg-blue-100 p-3 rounded-full">
                <i class="fas fa-shopping-cart text-blue-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Ingresos Hoy -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Ingresos Hoy</p>
                <p class="text-3xl font-bold text-green-600 mt-2">${{ number_format($ventas->sum('total'), 2) }}</p>
            </div>
            <div class="bg-green-100 p-3 rounded-full">
                <i class="fas fa-money-bill text-green-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Tickets Promedio -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Ticket Promedio</p>
                <p class="text-3xl font-bold text-purple-600 mt-2">${{ count($ventas) > 0 ? number_format($ventas->sum('total') / count($ventas), 2) : 0 }}</p>
            </div>
            <div class="bg-purple-100 p-3 rounded-full">
                <i class="fas fa-chart-line text-purple-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Tabla de Ventas -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Factura</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Cliente</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Vendedor</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Items</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Total</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Estado</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Fecha</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($ventas as $venta)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-bold text-blue-600">{{ $venta->numero_factura }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $venta->cliente_nombre }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $venta->usuario->nombre }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $venta->detalles->count() }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-green-600">${{ number_format($venta->total, 2) }}</td>
                    <td class="px-6 py-4 text-sm">
                        @if($venta->estado == 'completada')
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium">Completada</span>
                        @elseif($venta->estado == 'cancelada')
                            <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-medium">Cancelada</span>
                        @else
                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-medium">Pendiente</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $venta->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4 text-sm space-x-2">
                        <a href="{{ route('ventas.show', $venta->id_venta) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded transition text-xs">
                            <i class="fas fa-eye"></i> Ver
                        </a>
                        @if($venta->estado != 'cancelada')
                            <form action="{{ route('ventas.destroy', $venta->id_venta) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded transition text-xs" onclick="return confirm('¿Cancelar esta venta?')">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-3xl mb-2"></i>
                        <p>No hay ventas registradas</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Paginación -->
<div class="mt-6">
    {{ $ventas->links() }}
</div>

@endsection