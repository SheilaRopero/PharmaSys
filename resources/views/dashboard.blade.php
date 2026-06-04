@extends('layouts.app')

@section('title', 'Dashboard - PharmaSys')
@section('page-title', 'Dashboard')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Card: Total Productos -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total Productos</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">1,250</p>
                <p class="text-green-600 text-sm mt-2"><i class="fas fa-arrow-up"></i> +5% este mes</p>
            </div>
            <div class="bg-blue-100 p-3 rounded-full">
                <i class="fas fa-boxes text-blue-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Card: Ventas Hoy -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Ventas Hoy</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">$45,320</p>
                <p class="text-green-600 text-sm mt-2"><i class="fas fa-arrow-up"></i> +12% vs ayer</p>
            </div>
            <div class="bg-green-100 p-3 rounded-full">
                <i class="fas fa-shopping-cart text-green-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Card: Clientes -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Clientes Activos</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">856</p>
                <p class="text-green-600 text-sm mt-2"><i class="fas fa-arrow-up"></i> +3% nuevos</p>
            </div>
            <div class="bg-purple-100 p-3 rounded-full">
                <i class="fas fa-users text-purple-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Card: Órdenes Pendientes -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Órdenes Pendientes</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">23</p>
                <p class="text-red-600 text-sm mt-2"><i class="fas fa-exclamation-circle"></i> Requieren atención</p>
            </div>
            <div class="bg-red-100 p-3 rounded-full">
                <i class="fas fa-clock text-red-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Gráfico: Ventas por Mes -->
    <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Ventas de los últimos 6 meses</h3>
        <canvas id="ventasChart"></canvas>
    </div>

    <!-- Productos más vendidos -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Productos</h3>
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-900">Ibuprofeno 400mg</p>
                    <p class="text-xs text-gray-500">125 vendidos</p>
                </div>
                <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">85%</span>
            </div>
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-900">Paracetamol 500mg</p>
                    <p class="text-xs text-gray-500">98 vendidos</p>
                </div>
                <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded">72%</span>
            </div>
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-900">Amoxicilina 500mg</p>
                    <p class="text-xs text-gray-500">87 vendidos</p>
                </div>
                <span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded">64%</span>
            </div>
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-900">Vitamina C 1000mg</p>
                    <p class="text-xs text-gray-500">65 vendidos</p>
                </div>
                <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded">48%</span>
            </div>
        </div>
    </div>
</div>

<!-- Transacciones recientes -->
<div class="mt-6 bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Transacciones Recientes</h3>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Cliente</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Monto</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Fecha</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Estado</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-900">#1001</td>
                    <td class="px-6 py-4 text-sm text-gray-900">Juan Pérez</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">$125,400</td>
                    <td class="px-6 py-4 text-sm text-gray-600">Hoy 10:30 AM</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium">Completado</span>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-900">#1000</td>
                    <td class="px-6 py-4 text-sm text-gray-900">María García</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">$89,200</td>
                    <td class="px-6 py-4 text-sm text-gray-600">Hoy 09:15 AM</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium">Completado</span>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-900">#999</td>
                    <td class="px-6 py-4 text-sm text-gray-900">Carlos López</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">$156,300</td>
                    <td class="px-6 py-4 text-sm text-gray-600">Ayer 14:45 PM</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-medium">Pendiente</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
    // Gráfico de ventas
    const ctx = document.getElementById('ventasChart').getContext('2d');
    const ventasChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio'],
            datasets: [{
                label: 'Ventas ($)',
                data: [45000, 52000, 48000, 61000, 55000, 65000],
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#2563eb',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
</script>

@endsection