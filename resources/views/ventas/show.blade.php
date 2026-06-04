@extends('layouts.app')

@section('title', 'Detalle Venta - PharmaSys')
@section('page-title', 'Detalle de Venta')

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Detalle Principal -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Información de la Venta -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-2xl font-bold text-gray-900">{{ $venta->numero_factura }}</h3>
                @if($venta->estado == 'completada')
                    <span class="bg-green-100 text-green-800 px-4 py-2 rounded-full font-medium">Completada</span>
                @elseif($venta->estado == 'cancelada')
                    <span class="bg-red-100 text-red-800 px-4 py-2 rounded-full font-medium">Cancelada</span>
                @else
                    <span class="bg-yellow-100 text-yellow-800 px-4 py-2 rounded-full font-medium">Pendiente</span>
                @endif
            </div>

            <div class="grid grid-cols-2 gap-6 text-sm">
                <div>
                    <p class="text-gray-600">Fecha:</p>
                    <p class="font-bold text-gray-900">{{ $venta->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Vendedor:</p>
                    <p class="font-bold text-gray-900">{{ $venta->usuario->nombre }} {{ $venta->usuario->apellido }}</p>
                </div>
            </div>
        </div>

        <!-- Datos del Cliente -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-user mr-2 text-blue-600"></i> Información del Cliente
            </h3>

            <div class="grid grid-cols-2 gap-6 text-sm">
                <div>
                    <p class="text-gray-600">Nombre:</p>
                    <p class="font-bold text-gray-900">{{ $venta->cliente_nombre }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Documento:</p>
                    <p class="font-bold text-gray-900">{{ $venta->cliente_documento ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Email:</p>
                    <p class="font-bold text-gray-900">{{ $venta->cliente_email ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Teléfono:</p>
                    <p class="font-bold text-gray-900">{{ $venta->cliente_telefono ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        <!-- Productos -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-shopping-cart mr-2 text-blue-600"></i> Productos
            </h3>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 border-b">
                        <tr>
                            <th class="px-4 py-3 text-left">Producto</th>
                            <th class="px-4 py-3 text-right">Precio Unit.</th>
                            <th class="px-4 py-3 text-right">Cantidad</th>
                            <th class="px-4 py-3 text-right">Descuento</th>
                            <th class="px-4 py-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($venta->detalles as $detalle)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">{{ $detalle->producto->nombre }}</td>
                                <td class="px-4 py-3 text-right">${{ number_format($detalle->precio_unitario, 2) }}</td>
                                <td class="px-4 py-3 text-right">{{ $detalle->cantidad }}</td>
                                <td class="px-4 py-3 text-right">${{ number_format($detalle->descuento_linea, 2) }}</td>
                                <td class="px-4 py-3 text-right font-bold">${{ number_format($detalle->subtotal_linea, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($venta->notas)
                <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded text-sm text-yellow-900">
                    <strong>Notas:</strong> {{ $venta->notas }}
                </div>
            @endif
        </div>
    </div>

    <!-- Resumen Lateral -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow p-6 sticky top-20">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-receipt mr-2 text-blue-600"></i> Resumen
            </h3>

            <div class="space-y-4 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600">Subtotal:</span>
                    <span class="font-bold">${{ number_format($venta->subtotal, 2) }}</span>
                </div>
                
                @if($venta->descuento > 0)
                    <div class="flex justify-between">
                        <span class="text-gray-600">Descuento:</span>
                        <span class="font-bold text-red-600">-${{ number_format($venta->descuento, 2) }}</span>
                    </div>
                @endif

                @if($venta->impuesto > 0)
                    <div class="flex justify-between">
                        <span class="text-gray-600">Impuesto:</span>
                        <span class="font-bold text-blue-600">+${{ number_format($venta->impuesto, 2) }}</span>
                    </div>
                @endif

                <div class="border-t pt-4 flex justify-between">
                    <span class="font-bold text-gray-900">TOTAL:</span>
                    <span class="font-bold text-2xl text-green-600">${{ number_format($venta->total, 2) }}</span>
                </div>

                <div class="border-t pt-4 text-xs">
                    <p class="text-gray-600 mb-2"><strong>Items:</strong> {{ $venta->detalles->count() }}</p>
                </div>
            </div>

            <!-- Botones -->
            <div class="mt-6 space-y-2">
                <button onclick="window.print()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition">
                    <i class="fas fa-print mr-2"></i> Imprimir
                </button>
                
                @if($venta->estado != 'cancelada')
                    <form action="{{ route('ventas.destroy', $venta->id_venta) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg transition" onclick="return confirm('¿Cancelar esta venta?')">
                            <i class="fas fa-times mr-2"></i> Cancelar Venta
                        </button>
                    </form>
                @endif

                <a href="{{ route('ventas.index') }}" class="block text-center bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg transition">
                    <i class="fas fa-arrow-left mr-2"></i> Volver
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        body {
            background: white;
        }
        .sticky {
            position: relative;
        }
    }
</style>

@endsection