@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-100">

    <div class="flex flex-col lg:flex-row gap-6">

        <!-- MENÚ LATERAL -->
        <aside class="lg:w-64 bg-white rounded-2xl border border-gray-200 shadow-sm p-5">

            <div class="mb-8">
                <h2 class="text-xl font-black text-gray-900">BENEXPRESS</h2>
                <p class="text-xs text-gray-500">Panel de administración</p>
            </div>

            <nav class="space-y-2 text-sm">

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-50 text-emerald-700 font-bold">
                    <i class="fa-solid fa-house w-5"></i>
                    Panel principal
                </a>

                <a href="{{route('admin.users')}}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-100">
                    <i class="fa-solid fa-users w-5"></i>
                    Usuarios
                </a>

                <a href="#proveedores"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-100">
                    <i class="fa-solid fa-store w-5"></i>
                    Proveedores
                </a>

                <a href="#productos"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-100">
                    <i class="fa-solid fa-box w-5"></i>
                    Productos
                </a>

                <a href="#pedidos"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-100">
                    <i class="fa-solid fa-cart-shopping w-5"></i>
                    Pedidos
                </a>

                <a href="#envios"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-100">
                    <i class="fa-solid fa-truck w-5"></i>
                    Envíos
                </a>

                <a href="#ventas"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-100">
                    <i class="fa-solid fa-chart-column w-5"></i>
                    Ventas
                </a>

                <a href="#reportes"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-100">
                    <i class="fa-solid fa-file-lines w-5"></i>
                    Reportes
                </a>

                <a href="#configuracion"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-100">
                    <i class="fa-solid fa-gear w-5"></i>
                    Configuración
                </a>

            </nav>

            <div class="border-t border-gray-200 mt-8 pt-5">

                <p class="text-xs text-gray-400 mb-3">
                    Sesión administrativa
                </p>

                <p class="text-sm font-bold text-gray-800 mb-3">
                    {{ Auth::user()->name }}
                </p>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            class="flex items-center gap-3 text-red-600 hover:text-red-800 text-sm font-semibold">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Cerrar sesión
                    </button>
                </form>

            </div>

        </aside>


        <!-- CONTENIDO PRINCIPAL -->
        <main class="flex-1 min-w-0 space-y-6">

            <!-- ENCABEZADO -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">

                <p class="text-xs text-gray-500 mb-2">
                    Inicio / Administración
                </p>

                <h1 class="text-2xl font-black text-gray-900">
                    Panel de administrador
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Resumen general de la plataforma BENEXPRESS.
                </p>

            </div>


            <!-- INDICADORES -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

                <div id="usuarios" class="bg-white p-5 rounded-2xl border shadow-sm">
                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-xs text-gray-500 font-semibold">
                                Usuarios registrados
                            </p>

                            <p class="text-3xl font-black text-gray-900 mt-2">
                                {{ number_format($totalUsers) }}
                            </p>

                            <p class="text-xs text-gray-400 mt-2">
                                Usuarios en la plataforma
                            </p>
                        </div>

                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl">
                            <i class="fa-solid fa-users"></i>
                        </div>

                    </div>
                </div>


                <div class="bg-white p-5 rounded-2xl border shadow-sm">
                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-xs text-gray-500 font-semibold">
                                Proveedores aprobados
                            </p>

                            <p class="text-3xl font-black text-gray-900 mt-2">
                                {{ number_format($totalVendors) }}
                            </p>

                            <p class="text-xs text-gray-400 mt-2">
                                Comercios activos aprobados
                            </p>
                        </div>

                        <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-xl">
                            <i class="fa-solid fa-store"></i>
                        </div>

                    </div>
                </div>


                <div id="productos" class="bg-white p-5 rounded-2xl border shadow-sm">
                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-xs text-gray-500 font-semibold">
                                Productos
                            </p>

                            <p class="text-3xl font-black text-gray-900 mt-2">
                                {{ number_format($totalProducts) }}
                            </p>

                            <p class="text-xs text-gray-400 mt-2">
                                Productos registrados
                            </p>
                        </div>

                        <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center text-xl">
                            <i class="fa-solid fa-box"></i>
                        </div>

                    </div>
                </div>


                <div class="bg-white p-5 rounded-2xl border shadow-sm">
                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-xs text-gray-500 font-semibold">
                                Pedidos totales
                            </p>

                            <p class="text-3xl font-black text-gray-900 mt-2">
                                {{ number_format($totalOrders) }}
                            </p>

                            <p class="text-xs text-gray-400 mt-2">
                                Pedidos registrados
                            </p>
                        </div>

                        <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center text-xl">
                            <i class="fa-solid fa-cart-shopping"></i>
                        </div>

                    </div>
                </div>

            </div>


            <!-- GRÁFICA Y PRODUCTOS MÁS VENDIDOS -->
            <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">

                <!-- GRÁFICA -->
                <div id="ventas" class="xl:col-span-8 bg-white rounded-2xl border shadow-sm p-5">

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">

                        <div>
                            <h2 class="font-black text-gray-900">
                                Ventas de los últimos 7 días
                            </h2>

                            <p class="text-xs text-gray-400 mt-1">
                                Pedidos entregados
                            </p>
                        </div>

                        <span class="text-xs bg-emerald-50 text-emerald-700 px-3 py-2 rounded-lg font-bold">
                            Últimos 7 días
                        </span>

                    </div>

                    <div class="relative w-full" style="height: 300px;">
                        <canvas id="salesChart"></canvas>
                    </div>

                </div>


                <!-- PRODUCTOS MÁS VENDIDOS -->
                <div class="xl:col-span-4 bg-white rounded-2xl border shadow-sm p-5">

                    <h2 class="font-black text-gray-900 mb-1">
                        Productos más vendidos
                    </h2>

                    <p class="text-xs text-gray-400 mb-4">
                        Según unidades de pedidos entregados
                    </p>

                    <div class="space-y-4">

                        @forelse($topProducts as $index => $product)

                            <div class="flex items-center gap-3 border-b border-gray-100 pb-3">

                                <span class="w-7 h-7 rounded-full bg-gray-100 flex items-center justify-center text-xs font-black">
                                    {{ $index + 1 }}
                                </span>

                                <div class="w-12 h-12 rounded-lg bg-gray-100 overflow-hidden flex-shrink-0">

                                    @if($product->main_image)
                                        <img src="{{ asset('storage/' . $product->main_image) }}"
                                             alt="{{ $product->name }}"
                                             class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                                            <i class="fa-solid fa-image"></i>
                                        </div>
                                    @endif

                                </div>

                                <div class="flex-1 min-w-0">

                                    <p class="text-xs font-bold text-gray-800 truncate">
                                        {{ $product->name }}
                                    </p>

                                    <p class="text-xs text-gray-400">
                                        {{ $product->units_sold }} unidades
                                    </p>

                                </div>

                                <div class="text-right">
                                    <p class="text-xs font-black text-gray-800">
                                        ${{ number_format($product->revenue, 2) }}
                                    </p>
                                </div>

                            </div>

                        @empty

                            <div class="text-center py-10">
                                <i class="fa-solid fa-box-open text-3xl text-gray-300"></i>

                                <p class="text-xs text-gray-400 mt-3">
                                    Todavía no hay productos vendidos.
                                </p>
                            </div>

                        @endforelse

                    </div>

                </div>

            </div>


            <!-- PEDIDOS RECIENTES Y NOTIFICACIONES -->
            <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">

                <!-- PEDIDOS RECIENTES -->
                <div id="pedidos" class="xl:col-span-8 bg-white rounded-2xl border shadow-sm p-5">

                    <div class="flex items-center justify-between mb-5">

                        <div>
                            <h2 class="font-black text-gray-900">
                                Pedidos recientes
                            </h2>

                            <p class="text-xs text-gray-400 mt-1">
                                Últimos pedidos registrados
                            </p>
                        </div>

                        <span class="text-xs text-emerald-700 font-bold">
                            {{ $recentOrders->count() }} pedidos
                        </span>

                    </div>

                    <div class="overflow-x-auto">

                        <table class="w-full text-left text-xs min-w-[650px]">

                            <thead>
                                <tr class="bg-gray-50 text-gray-500">
                                    <th class="p-3">Pedido</th>
                                    <th class="p-3">Cliente</th>
                                    <th class="p-3">Proveedor</th>
                                    <th class="p-3">Total</th>
                                    <th class="p-3">Entrega</th>
                                    <th class="p-3">Estado</th>
                                    <th class="p-3">Fecha</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">

                                @forelse($recentOrders as $order)

                                    <tr class="hover:bg-gray-50">

                                        <td class="p-3 font-bold text-gray-800">
                                            #{{ $order->order_code }}
                                        </td>

                                        <td class="p-3">
                                            {{ $order->user->name ?? 'Cliente' }}
                                        </td>

                                        <td class="p-3">
                                            {{ $order->vendor->store_name ?? 'Comercio' }}
                                        </td>

                                        <td class="p-3 font-bold">
                                            ${{ number_format($order->total, 2) }}
                                        </td>

                                        <td class="p-3">
                                            {{ $order->delivery_type === 'domicilio' ? 'A domicilio' : 'Recoger' }}
                                        </td>

                                        <td class="p-3">

                                            @php
                                                $statusClasses = [
                                                    'pendiente' => 'bg-amber-100 text-amber-700',
                                                    'confirmado' => 'bg-blue-100 text-blue-700',
                                                    'en_preparacion' => 'bg-indigo-100 text-indigo-700',
                                                    'en_ruta' => 'bg-purple-100 text-purple-700',
                                                    'listo_recoger' => 'bg-cyan-100 text-cyan-700',
                                                    'entregado' => 'bg-emerald-100 text-emerald-700',
                                                    'cancelado' => 'bg-red-100 text-red-700',
                                                ];

                                                $statusClass = $statusClasses[$order->status] ?? 'bg-gray-100 text-gray-600';

                                                $statusLabels = [
                                                    'en_preparacion' => 'En preparación',
                                                    'listo_recoger' => 'Listo para recoger',
                                                ];

                                                $statusLabel = $statusLabels[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status));
                                            @endphp

                                            <span class="px-2 py-1 rounded-lg font-bold {{ $statusClass }}">
                                                {{ $statusLabel }}
                                            </span>

                                        </td>

                                        <td class="p-3 text-gray-500">
                                            {{ $order->created_at->format('d/m/Y') }}
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="7" class="p-8 text-center text-gray-400">
                                            Todavía no hay pedidos registrados.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>


                <!-- ACTIVIDAD RECIENTE -->
                <div class="xl:col-span-4 bg-white rounded-2xl border shadow-sm p-5">

                    <h2 class="font-black text-gray-900">
                        Actividad reciente
                    </h2>

                    <p class="text-xs text-gray-400 mt-1 mb-5">
                        Movimientos de la plataforma
                    </p>

                    <div class="space-y-4">

                        @if($pendingVendors->count() > 0)

                            <div class="flex gap-3 border-b border-gray-100 pb-4">

                                <div class="w-9 h-9 bg-amber-100 text-amber-700 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-store"></i>
                                </div>

                                <div>
                                    <p class="text-xs font-bold text-gray-800">
                                        Solicitudes de proveedores
                                    </p>

                                    <p class="text-xs text-gray-500">
                                        Tienes {{ $pendingVendors->count() }} solicitudes pendientes de revisión.
                                    </p>
                                </div>

                            </div>

                        @endif


                        @forelse($recentOrders->take(5) as $order)

                            <div class="flex gap-3 border-b border-gray-100 pb-4">

                                <div class="w-9 h-9 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-cart-shopping"></i>
                                </div>

                                <div>
                                    <p class="text-xs font-bold text-gray-800">
                                        Nuevo movimiento de pedido
                                    </p>

                                    <p class="text-xs text-gray-500">
                                        Pedido #{{ $order->order_code }}
                                        de {{ $order->user->name ?? 'Cliente' }}.
                                    </p>

                                    <p class="text-[10px] text-gray-400 mt-1">
                                        {{ $order->created_at->format('d/m/Y H:i') }}
                                    </p>
                                </div>

                            </div>

                        @empty

                            <p class="text-xs text-gray-400">
                                No hay pedidos recientes.
                            </p>

                        @endforelse

                        @if($pendingVendors->count() === 0 && $recentOrders->count() === 0)

                            <p class="text-xs text-gray-400 text-center py-5">
                                No hay actividad reciente.
                            </p>

                        @endif

                    </div>

                </div>

            </div>


            <!-- GESTIÓN DE CATEGORÍAS -->
            <div id="configuracion" class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">

                <h2 class="text-lg font-black text-gray-900 mb-5">
                    <i class="fa-solid fa-folder-open text-orange-500 mr-2"></i>
                    Administración de categorías
                </h2>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    <!-- Crear categoría -->
                    <div class="border rounded-xl p-5">

                        <h3 class="font-bold text-gray-800 mb-4">
                            Crear nueva categoría
                        </h3>

                        <form action="{{ route('admin.categories.store') }}"
                              method="POST"
                              class="space-y-4">

                            @csrf

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">
                                    Nombre de la categoría
                                </label>

                                <input type="text"
                                       name="name"
                                       required
                                       placeholder="Ej. Artesanías"
                                       class="w-full px-3 py-3 border rounded-xl text-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">
                                    Tipo de categoría
                                </label>

                                <select name="type"
                                        required
                                        class="w-full px-3 py-3 border rounded-xl text-sm">

                                    <option value="producto">
                                        Categoría de producto
                                    </option>

                                    <option value="tienda">
                                        Categoría de tienda
                                    </option>

                                </select>
                            </div>

                            <button type="submit"
                                    class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-3 rounded-xl text-sm">
                                Guardar categoría
                            </button>

                        </form>

                    </div>


                    <!-- Categorías existentes -->
                    <div class="border rounded-xl p-5">

                        <h3 class="font-bold text-gray-800 mb-4">
                            Categorías registradas
                        </h3>

                        <div class="divide-y max-h-64 overflow-y-auto">

                            @forelse($categories as $cat)

                                <div class="py-3 flex items-center justify-between">

                                    <div>
                                        <p class="text-sm font-bold text-gray-800">
                                            {{ $cat->name }}
                                        </p>

                                        <p class="text-xs text-gray-400">
                                            {{ ucfirst($cat->type) }}
                                        </p>
                                    </div>

                                    <form action="{{ route('admin.categories.destroy', $cat->id) }}"
                                          method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                onclick="return confirm('¿Deseas eliminar esta categoría?')"
                                                class="text-red-500 hover:text-red-700">

                                            <i class="fa-solid fa-trash-can"></i>

                                        </button>

                                    </form>

                                </div>

                            @empty

                                <p class="text-xs text-gray-400 py-5 text-center">
                                    No hay categorías registradas.
                                </p>

                            @endforelse

                        </div>

                    </div>

                </div>

            </div>


            <!-- SOLICITUDES DE PROVEEDORES -->
            <div id="proveedores" class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">

                <h2 class="text-lg font-black text-gray-900 mb-5">
                    <i class="fa-solid fa-store text-emerald-600 mr-2"></i>
                    Solicitudes de proveedores pendientes
                </h2>

                <div class="space-y-4">

                    @forelse($pendingVendors as $vendor)

                        <div class="border rounded-xl p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">

                            <div>

                                <h3 class="font-bold text-gray-900">
                                    {{ $vendor->store_name }}
                                </h3>

                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $vendor->description ?? 'Sin descripción.' }}
                                </p>

                                <p class="text-xs text-gray-400 mt-1">
                                    Titular: {{ $vendor->user->name ?? 'No disponible' }}
                                </p>

                            </div>

                            <div class="flex gap-2">

                                <form action="{{ route('admin.vendors.status', $vendor->id) }}"
                                      method="POST">

                                    @csrf

                                    <input type="hidden" name="status" value="aprobado">

                                    <button type="submit"
                                            class="bg-emerald-700 hover:bg-emerald-800 text-white px-4 py-2 rounded-lg text-xs font-bold">

                                        <i class="fa-solid fa-check mr-1"></i>
                                        Aprobar

                                    </button>

                                </form>


                                <form action="{{ route('admin.vendors.status', $vendor->id) }}"
                                      method="POST">

                                    @csrf

                                    <input type="hidden" name="status" value="rechazado">

                                    <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-xs font-bold">

                                        <i class="fa-solid fa-xmark mr-1"></i>
                                        Rechazar

                                    </button>

                                </form>

                            </div>

                        </div>

                    @empty

                        <div class="text-center py-8 text-gray-400">

                            <i class="fa-solid fa-circle-check text-3xl text-emerald-500 mb-2"></i>

                            <p class="text-sm">
                                No hay solicitudes pendientes de revisión.
                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

        </main>

    </div>

</div>


<!-- GRÁFICA DE VENTAS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('salesChart');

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
                label: 'Ventas',

                data: values,

                borderColor: '#059669',

                backgroundColor: 'rgba(5, 150, 105, 0.12)',

                borderWidth: 3,

                fill: true,

                tension: 0.35,

                pointRadius: 4,

                pointBackgroundColor: '#059669'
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
