@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-100">
    <div class="flex flex-col lg:flex-row gap-6">

        @include('admin.partials.sidebar')

        <main class="flex-1 min-w-0 space-y-6">

            <!-- ENCABEZADO -->
            <div class="bg-white rounded-2xl border p-6 shadow-sm">
                <p class="text-xs text-gray-500 mb-2">
                    Administración / Ventas
                </p>

                <h1 class="text-2xl font-black text-gray-900">
                    Gestión de ventas
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Consulta los ingresos y pedidos completados de BENEXPRESS.
                </p>
            </div>

            <!-- FILTRO DE FECHAS -->
            <div class="bg-white rounded-2xl border p-5 shadow-sm">

                <h2 class="font-black text-gray-800 mb-4">
                    Filtrar ventas por periodo
                </h2>

                <form action="{{ route('admin.sales') }}"
                      method="GET"
                      class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-2">
                            Fecha inicial
                        </label>

                        <input type="date"
                               name="start_date"
                               value="{{ $startDate->toDateString() }}"
                               required
                               class="w-full border rounded-xl px-3 py-3 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-2">
                            Fecha final
                        </label>

                        <input type="date"
                               name="end_date"
                               value="{{ $endDate->toDateString() }}"
                               required
                               class="w-full border rounded-xl px-3 py-3 text-sm">
                    </div>

                    <div class="flex items-end">
                        <button type="submit"
                                class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-xl py-3 text-sm">
                            <i class="fa-solid fa-filter mr-2"></i>
                            Aplicar filtro
                        </button>
                    </div>

                </form>
            </div>

            <!-- INDICADORES -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

                <div class="bg-white border rounded-2xl p-5 shadow-sm">
                    <div class="text-xs text-gray-500 font-bold">
                        Ventas de productos
                    </div>

                    <div class="text-2xl font-black text-emerald-700 mt-3">
                        ${{ number_format($totalSales, 2) }}
                    </div>

                    <p class="text-xs text-gray-400 mt-2">
                        Sin incluir gastos de envío
                    </p>
                </div>

                <div class="bg-white border rounded-2xl p-5 shadow-sm">
                    <div class="text-xs text-gray-500 font-bold">
                        Total cobrado
                    </div>

                    <div class="text-2xl font-black text-gray-900 mt-3">
                        ${{ number_format($totalCollected, 2) }}
                    </div>

                    <p class="text-xs text-gray-400 mt-2">
                        Incluye gastos de envío
                    </p>
                </div>

                <div class="bg-white border rounded-2xl p-5 shadow-sm">
                    <div class="text-xs text-gray-500 font-bold">
                        Pedidos entregados
                    </div>

                    <div class="text-2xl font-black text-blue-700 mt-3">
                        {{ number_format($totalOrders) }}
                    </div>

                    <p class="text-xs text-gray-400 mt-2">
                        Pedidos completados
                    </p>
                </div>

                <div class="bg-white border rounded-2xl p-5 shadow-sm">
                    <div class="text-xs text-gray-500 font-bold">
                        Promedio por pedido
                    </div>

                    <div class="text-2xl font-black text-purple-700 mt-3">
                        ${{ number_format($averageTicket, 2) }}
                    </div>

                    <p class="text-xs text-gray-400 mt-2">
                        Importe promedio cobrado
                    </p>
                </div>

            </div>

            <!-- GRÁFICA -->
            <div class="bg-white border rounded-2xl p-6 shadow-sm">

                <h2 class="text-lg font-black text-gray-900">
                    Comportamiento de las ventas
                </h2>

                <p class="text-xs text-gray-400 mt-1 mb-5">
                    Ingresos por productos durante el periodo seleccionado.
                </p>

                <div class="relative h-72">
                    <canvas id="adminSalesChart"></canvas>
                </div>

                @if($salesValues->isEmpty())
                    <p class="text-center text-sm text-gray-400 mt-3">
                        No hay ventas para mostrar en este periodo.
                    </p>
                @endif

            </div>

            <!-- HISTORIAL -->
            <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">

                <div class="p-5 border-b">
                    <h2 class="text-lg font-black text-gray-900">
                        Historial de ventas
                    </h2>

                    <p class="text-xs text-gray-400 mt-1">
                        Pedidos entregados dentro del periodo seleccionado.
                    </p>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left">

                        <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                            <tr>
                                <th class="p-4">Pedido</th>
                                <th class="p-4">Cliente</th>
                                <th class="p-4">Proveedor</th>
                                <th class="p-4">Subtotal</th>
                                <th class="p-4">Total cobrado</th>
                                <th class="p-4">Fecha</th>
                                <th class="p-4">Estado</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y">

                            @forelse($orders as $order)

                                <tr class="hover:bg-gray-50">

                                    <td class="p-4 font-bold text-gray-800">
                                        #{{ $order->order_code }}
                                    </td>

                                    <td class="p-4">
                                        {{ $order->user->name ?? 'Cliente' }}
                                    </td>

                                    <td class="p-4">
                                        {{ $order->vendor->store_name ?? 'Proveedor' }}
                                    </td>

                                    <td class="p-4 font-semibold">
                                        ${{ number_format($order->subtotal, 2) }}
                                    </td>

                                    <td class="p-4 font-bold text-emerald-700">
                                        ${{ number_format($order->total, 2) }}
                                    </td>

                                    <td class="p-4 text-gray-500">
                                        {{ $order->created_at->format('d/m/Y') }}
                                    </td>

                                    <td class="p-4">
                                        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold">
                                            Entregado
                                        </span>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7"
                                        class="p-8 text-center text-gray-400">
                                        No hay ventas registradas en este periodo.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="p-5">
                    {{ $orders->links() }}
                </div>

            </div>

        </main>
    </div>
</div>

<!-- GRÁFICA -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('adminSalesChart');

    if (!canvas || typeof Chart === 'undefined') {
        return;
    }

    const labels = @json($salesLabels);
    const values = @json($salesValues);

    new Chart(canvas, {
        type: 'line',

        data: {
            labels: labels,

            datasets: [{
                label: 'Ventas de productos',

                data: values,

                borderColor: '#059669',
                backgroundColor: 'rgba(5, 150, 105, 0.12)',

                borderWidth: 3,
                fill: true,
                tension: 0.35,
                pointRadius: 4
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                },

                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return '$' + Number(context.raw).toLocaleString('es-MX', {
                                minimumFractionDigits: 2
                            });
                        }
                    }
                }
            },

            scales: {
                y: {
                    beginAtZero: true,

                    ticks: {
                        callback: function(value) {
                            return '$' + value;
                        }
                    }
                }
            }
        }
    });

});
</script>

@endsection