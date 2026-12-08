@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-8">

    <!-- Encabezado -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <a href="{{ route('vendor.dashboard') }}"
               class="text-sm text-gray-500 hover:text-emerald-700">
                <i class="fa-solid fa-arrow-left mr-1"></i>
                Volver al panel
            </a>

            <h1 class="text-2xl font-black text-gray-900 mt-3">
                Gestión de pedidos
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Consulta y administra los pedidos de tu negocio.
            </p>
        </div>

        <div class="bg-emerald-50 text-emerald-800 px-4 py-3 rounded-xl text-sm font-bold">
            <i class="fa-solid fa-box-open mr-2"></i>
            {{ $orders->total() }} pedidos registrados
        </div>
    </div>

    <!-- Mensajes -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 p-4 rounded-xl mb-5">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 p-4 rounded-xl mb-5">
            {{ session('error') }}
        </div>
    @endif

    <!-- FILTROS DE PEDIDOS -->
@php
    $currentStatus = request('status', 'todos');
@endphp

<div class="mb-6">
    <div class="flex flex-wrap gap-2">

        <!-- TODOS -->
        <a href="{{ route('vendor.orders.index') }}"
           class="px-4 py-3 rounded-xl text-sm font-bold transition
           {{ $currentStatus === 'todos'
                ? 'bg-emerald-700 text-white shadow-sm'
                : 'bg-white border border-gray-200 text-gray-600 hover:bg-emerald-50' }}">
            <i class="fa-solid fa-boxes-stacked mr-1"></i>
            Todos
        </a>

        <!-- PENDIENTES -->
        <a href="{{ route('vendor.orders.index', ['status' => 'pendiente']) }}"
           class="px-4 py-3 rounded-xl text-sm font-bold transition
           {{ $currentStatus === 'pendiente'
                ? 'bg-amber-500 text-white shadow-sm'
                : 'bg-white border border-gray-200 text-gray-600 hover:bg-amber-50' }}">
            <i class="fa-solid fa-clock mr-1"></i>
            Pendientes
        </a>

        <!-- EN PREPARACIÓN -->
        <a href="{{ route('vendor.orders.index', ['status' => 'en_preparacion']) }}"
           class="px-4 py-3 rounded-xl text-sm font-bold transition
           {{ $currentStatus === 'en_preparacion'
                ? 'bg-blue-600 text-white shadow-sm'
                : 'bg-white border border-gray-200 text-gray-600 hover:bg-blue-50' }}">
            <i class="fa-solid fa-gears mr-1"></i>
            En preparación
        </a>

        <!-- COMPLETADOS -->
        <a href="{{ route('vendor.orders.index', ['status' => 'entregado']) }}"
           class="px-4 py-3 rounded-xl text-sm font-bold transition
           {{ $currentStatus === 'entregado'
                ? 'bg-green-600 text-white shadow-sm'
                : 'bg-white border border-gray-200 text-gray-600 hover:bg-green-50' }}">
            <i class="fa-solid fa-circle-check mr-1"></i>
            Completados
        </a>

    </div>
</div>

    <!-- Listado -->
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

        @forelse($orders as $order)

            @php
                $statusLabels = [
                    'pendiente' => 'Pendiente',
                    'confirmado' => 'Confirmado',
                    'en_preparacion' => 'En preparación',
                    'en_ruta' => 'En camino',
                    'listo_recoger' => 'Listo para recoger',
                    'entregado' => 'Entregado',
                    'cancelado' => 'Cancelado',
                ];

                $statusColors = [
                    'pendiente' => 'bg-amber-100 text-amber-800',
                    'confirmado' => 'bg-blue-100 text-blue-800',
                    'en_preparacion' => 'bg-indigo-100 text-indigo-800',
                    'en_ruta' => 'bg-purple-100 text-purple-800',
                    'listo_recoger' => 'bg-cyan-100 text-cyan-800',
                    'entregado' => 'bg-green-100 text-green-800',
                    'cancelado' => 'bg-red-100 text-red-800',
                ];
            @endphp

            <div class="p-5 sm:p-6 border-b border-gray-100 last:border-0">

                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">

                    <!-- Información del pedido -->
                    <div class="space-y-2">

                        <div class="flex flex-wrap items-center gap-3">
                            <h2 class="font-black text-gray-900">
                                Pedido #{{ $order->order_code }}
                            </h2>

                            <span class="text-xs px-3 py-1 rounded-full font-bold {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ $statusLabels[$order->status] ?? $order->status }}
                            </span>
                        </div>

                        <p class="text-sm text-gray-600">
                            <i class="fa-solid fa-user mr-2 text-gray-400"></i>
                            {{ $order->user->name ?? 'Cliente no disponible' }}
                        </p>

                        <p class="text-sm text-gray-500">
                            <i class="fa-solid fa-calendar mr-2"></i>
                            {{ $order->created_at->format('d/m/Y H:i') }}
                        </p>

                        <p class="text-sm text-gray-500">
                            <i class="fa-solid fa-truck mr-2"></i>
                            Entrega:
                            <strong>
                                {{ $order->delivery_type === 'domicilio' ? 'A domicilio' : 'Recoger en local' }}
                            </strong>
                        </p>

                        <p class="text-sm text-gray-500">
                            <i class="fa-solid fa-money-bill-transfer mr-2"></i>
                            Pago:
                            {{ ucfirst($order->payment_method) }}
                        </p>

                    </div>

                    <!-- Total y acción -->
                    <div class="flex items-center justify-between lg:justify-end gap-5">

                        <div class="text-right">
                            <p class="text-xs text-gray-400">Total del pedido</p>
                            <p class="text-xl font-black text-emerald-700">
                                ${{ number_format($order->total, 2) }}
                            </p>
                        </div>

                        <a href="{{ route('vendor.orders.show', $order->id) }}"
                           class="bg-emerald-700 hover:bg-emerald-800 text-white px-5 py-3 rounded-xl text-sm font-bold transition">
                            Ver pedido
                            <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="text-center py-16 px-5">
                <i class="fa-solid fa-box-open text-5xl text-gray-300 mb-4"></i>

                <h3 class="font-bold text-gray-700">
                    Todavía no tienes pedidos
                </h3>

                <p class="text-sm text-gray-400 mt-2">
                    Cuando un cliente compre tus productos,
                    aparecerán aquí.
                </p>
            </div>

        @endforelse

        @if($orders->hasPages())
            <div class="p-5 border-t border-gray-100">
                {{ $orders->links() }}
            </div>
        @endif

    </div>

</div>

@endsection