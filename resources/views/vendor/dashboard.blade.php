@extends('layouts.app')

@section('content')
<!-- Migas de pan -->
<nav class="text-xs text-gray-500 mb-6 flex items-center gap-2">
    <a href="{{ route('home') }}" class="hover:text-brand-green"><i class="fa-solid fa-house"></i> Inicio</a>
    <span>&gt;</span>
    <span class="font-bold text-gray-800">Panel de Proveedor</span>
</nav>

<!-- Encabezado del Negocio -->
<div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex items-center gap-4">
        <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center text-brand-green text-2xl font-bold">
            <i class="fa-solid fa-store"></i>
        </div>
        <div>
            <h1 class="text-xl font-black text-gray-900">{{ $vendor->store_name }}</h1>
            <p class="text-xs text-gray-500">Estado de la cuenta: <span class="font-bold uppercase text-brand-orange">{{ $vendor->status }}</span></p>
        </div>
    </div>

    <a href="{{ route('vendor.products.create') }}" class="bg-brand-green hover:bg-emerald-800 text-white font-bold text-xs px-5 py-3 rounded-xl transition flex items-center justify-center gap-2 shadow-sm">
        <i class="fa-solid fa-plus"></i> Publicar nuevo producto
    </a>
</div>

<!-- BANNERS DE GESTIÓN DE PEDIDOS -->
<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">

    <!-- PEDIDOS RECIBIDOS -->
    <a href="{{ route('vendor.orders.index') }}"
       class="group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-emerald-500">

        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-gray-500">Recibidos</p>
                <h3 class="text-3xl font-black text-gray-900 mt-2">
                    {{ $ordersReceived }}
                </h3>
                <p class="text-xs text-gray-400 mt-1">Todos los pedidos</p>
            </div>

            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl">
                <i class="fa-solid fa-box-open"></i>
            </div>
        </div>

        <p class="text-xs font-bold text-emerald-700 mt-4 group-hover:underline">
            Gestionar pedidos <i class="fa-solid fa-arrow-right ml-1"></i>
        </p>
    </a>


    <!-- PEDIDOS PENDIENTES -->
    <a href="{{ route('vendor.orders.index', ['status' => 'pendiente']) }}"
       class="group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-amber-500">

        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-gray-500">Pendientes</p>
                <h3 class="text-3xl font-black text-amber-600 mt-2">
                    {{ $ordersPending }}
                </h3>
                <p class="text-xs text-gray-400 mt-1">Esperando confirmación</p>
            </div>

            <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-clock"></i>
            </div>
        </div>

        <p class="text-xs font-bold text-amber-700 mt-4 group-hover:underline">
            Revisar pendientes <i class="fa-solid fa-arrow-right ml-1"></i>
        </p>
    </a>


    <!-- PEDIDOS EN PREPARACIÓN -->
    <a href="{{ route('vendor.orders.index', ['status' => 'en_preparacion']) }}"
       class="group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500">

        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-gray-500">En preparación</p>
                <h3 class="text-3xl font-black text-blue-600 mt-2">
                    {{ $ordersPreparing }}
                </h3>
                <p class="text-xs text-gray-400 mt-1">Pedidos activos</p>
            </div>

            <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-gears"></i>
            </div>
        </div>

        <p class="text-xs font-bold text-blue-700 mt-4 group-hover:underline">
            Gestionar preparación <i class="fa-solid fa-arrow-right ml-1"></i>
        </p>
    </a>


    <!-- PEDIDOS COMPLETADOS -->
    <a href="{{ route('vendor.orders.index', ['status' => 'entregado']) }}"
       class="group bg-white border border-gray-200 rounded-2xl p-5 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-green-500">

        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-gray-500">Completados</p>
                <h3 class="text-3xl font-black text-green-600 mt-2">
                    {{ $ordersCompleted }}
                </h3>
                <p class="text-xs text-gray-400 mt-1">Pedidos entregados</p>
            </div>

            <div class="w-12 h-12 rounded-xl bg-green-100 text-green-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>

        <p class="text-xs font-bold text-green-700 mt-4 group-hover:underline">
            Ver completados <i class="fa-solid fa-arrow-right ml-1"></i>
        </p>
    </a>

</section>

<div class="space-y-8">

    <!-- INVENTARIO DE PRODUCTOS -->
    <section class="space-y-4">

        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-gray-900">
                Inventario de productos
            </h2>

            <span class="text-xs text-gray-500">
                {{ $products->total() }} productos
            </span>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

            <div class="overflow-x-auto">
                <table class="w-full min-w-[650px] text-left text-sm">

                    <thead class="bg-gray-50 text-gray-500 uppercase border-b border-gray-200">
                        <tr>
                            <th class="p-4">Producto</th>
                            <th class="p-4">Precio</th>
                            <th class="p-4">Stock</th>
                            <th class="p-4 text-right">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($products as $product)

                            <tr class="hover:bg-gray-50 transition">

                                <td class="p-4">
                                    <div class="flex items-center gap-3">

                                        <div class="w-12 h-12 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0 border flex items-center justify-center">

                                            @if($product->main_image)
                                                <img
                                                    src="{{ asset('storage/' . $product->main_image) }}"
                                                    alt="{{ $product->name }}"
                                                    class="w-full h-full object-cover"
                                                >
                                            @else
                                                <i class="fa-solid fa-image text-gray-300"></i>
                                            @endif

                                        </div>

                                        <span class="font-bold text-gray-800">
                                            {{ $product->name }}
                                        </span>

                                    </div>
                                </td>

                                <td class="p-4 font-bold text-gray-800 whitespace-nowrap">
                                    ${{ number_format($product->price, 2) }}
                                </td>

                                <td class="p-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold whitespace-nowrap
                                        {{ $product->stock > 5 ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                        {{ $product->stock }} pzas
                                    </span>
                                </td>

                                <td class="p-4">
                                    <div class="flex items-center justify-end gap-3">

                                        <a
                                            href="{{ route('vendor.products.edit', $product->id) }}"
                                            class="text-blue-600 hover:text-blue-800 p-2"
                                            title="Editar producto"
                                        >
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <form
                                            action="{{ route('vendor.products.destroy', $product->id) }}"
                                            method="POST"
                                        >
                                            @csrf

                                            <button
                                                type="submit"
                                                onclick="return confirm('¿Estás seguro de eliminar este producto?')"
                                                class="text-red-500 hover:text-red-700 p-2"
                                                title="Eliminar producto"
                                            >
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="p-10 text-center text-gray-400">
                                    <i class="fa-solid fa-box-open text-3xl mb-3"></i>
                                    <p>Aún no has registrado productos.</p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            <div class="p-4 border-t border-gray-100">
                {{ $products->links() }}
            </div>

        </div>

    </section>


    <!-- ÚLTIMOS PEDIDOS RECIBIDOS -->
    <section class="space-y-4">

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">

            <div>
                <h2 class="text-lg font-bold text-gray-900">
                    Últimos pedidos recibidos
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Consulta las compras realizadas en tu negocio.
                </p>
            </div>

            <a
                href="{{ route('vendor.orders.index') }}"
                class="inline-flex items-center justify-center gap-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-bold text-sm px-4 py-3 rounded-xl transition"
            >
                Ver todos los pedidos
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>


        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">

            @forelse($orders as $order)

                <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5 hover:shadow-md transition">

                    <!-- Número y total -->
                    <div class="flex items-start justify-between gap-3 mb-4">

                        <div class="min-w-0">
                            <p class="text-xs text-gray-400 font-semibold">
                                NÚMERO DE PEDIDO
                            </p>

                            <h3 class="font-black text-gray-900 text-sm mt-1 break-words">
                                #{{ $order->order_code }}
                            </h3>
                        </div>

                        <span class="text-emerald-700 font-black whitespace-nowrap">
                            ${{ number_format($order->total, 2) }}
                        </span>

                    </div>


                    <!-- Estado -->
                    @php
                        $statusLabels = [
                            'pendiente' => 'Pendiente',
                            'confirmado' => 'Confirmado',
                            'en_preparacion' => 'En preparación',
                            'en_ruta' => 'En ruta',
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

                    <div class="mb-4">
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold
                            {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ $statusLabels[$order->status] ?? $order->status }}
                        </span>
                    </div>


                    <!-- Entrega -->
                    <div class="space-y-2 text-sm text-gray-600">

                        <p>
                            <i class="fa-solid fa-truck w-5 text-gray-400"></i>

                            {{ $order->delivery_type === 'domicilio'
                                ? 'Entrega a domicilio'
                                : 'Recoger en local' }}
                        </p>

                        <p class="text-xs text-gray-400">
                            <i class="fa-regular fa-clock w-5"></i>
                            {{ $order->created_at->diffForHumans() }}
                        </p>

                    </div>


                    <!-- Ver pedido -->
                    <div class="border-t border-gray-100 mt-4 pt-4">

                        <a
                            href="{{ route('vendor.orders.show', $order->id) }}"
                            class="flex items-center justify-center gap-2 w-full bg-gray-900 hover:bg-gray-800 text-white font-bold text-sm py-3 rounded-xl transition"
                        >
                            Ver detalles del pedido
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </div>

                </div>

            @empty

                <div class="col-span-full bg-white border border-gray-200 rounded-2xl p-10 text-center">

                    <i class="fa-solid fa-box-open text-4xl text-gray-300 mb-3"></i>

                    <h3 class="font-bold text-gray-700">
                        Todavía no tienes pedidos
                    </h3>

                    <p class="text-sm text-gray-400 mt-2">
                        Cuando un cliente realice una compra,
                        aparecerá aquí.
                    </p>

                </div>

            @endforelse

        </div>

    </section>

</div>

</div>
@endsection