@extends('layouts.app')

@section('content')

<div class="max-w-5xl mx-auto px-4 py-8">

    <!-- Regresar -->
    <a href="{{ route('vendor.orders.index') }}"
       class="text-sm text-gray-500 hover:text-emerald-700">
        <i class="fa-solid fa-arrow-left mr-2"></i>
        Volver a pedidos
    </a>

    <!-- Encabezado -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mt-5 mb-7">

        <div>
            <h1 class="text-2xl font-black text-gray-900">
                Pedido #{{ $order->order_code }}
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Recibido el {{ $order->created_at->format('d/m/Y H:i') }}
            </p>
        </div>

        <span class="bg-amber-100 text-amber-800 px-4 py-2 rounded-full text-sm font-bold">
            {{ str_replace('_', ' ', ucfirst($order->status)) }}
        </span>

    </div>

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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Información principal -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Cliente -->
            <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">

                <h2 class="font-bold text-gray-900 mb-4">
                    <i class="fa-solid fa-user text-emerald-700 mr-2"></i>
                    Información del cliente
                </h2>

                <p class="text-sm text-gray-700 mb-2">
                    <strong>Nombre:</strong>
                    {{ $order->user->name ?? 'No disponible' }}
                </p>

                <p class="text-sm text-gray-700">
                    <strong>Teléfono:</strong>
                    {{ $order->delivery_phone ?: ($order->user->phone ?? 'No disponible') }}
                </p>

            </div>

            <!-- Entrega -->
            <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">

                <h2 class="font-bold text-gray-900 mb-4">
                    <i class="fa-solid fa-truck text-emerald-700 mr-2"></i>
                    Información de entrega
                </h2>

                @if($order->delivery_type === 'domicilio')

                    <span class="inline-block bg-blue-50 text-blue-700 text-xs font-bold px-3 py-1 rounded-full mb-4">
                        Entrega a domicilio
                    </span>

                    <p class="text-sm text-gray-700 mb-2">
                        <strong>Dirección:</strong>
                        {{ $order->delivery_address ?: 'No especificada' }}
                    </p>

                    <p class="text-sm text-gray-700 mb-2">
                        <strong>Referencias:</strong>
                        {{ $order->delivery_reference ?: 'Sin referencias' }}
                    </p>

                    <p class="text-sm text-gray-700">
                        <strong>Teléfono de entrega:</strong>
                        {{ $order->delivery_phone ?: 'No disponible' }}
                    </p>

                @else

                    <span class="inline-block bg-emerald-50 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full">
                        Recoger en el local
                    </span>

                    <p class="text-sm text-gray-600 mt-3">
                        El cliente recogerá el pedido en el establecimiento.
                    </p>

                @endif

            </div>

            <!-- Productos -->
            <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">

                <h2 class="font-bold text-gray-900 mb-5">
                    <i class="fa-solid fa-basket-shopping text-emerald-700 mr-2"></i>
                    Productos del pedido
                </h2>

                <div class="space-y-5">

                    @foreach($order->items as $item)

                        <div class="flex items-center gap-4 border-b border-gray-100 pb-4 last:border-0">

                            <div class="w-16 h-16 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0">

                                @if($item->product && $item->product->main_image)

                                    <img
                                        src="{{ asset('storage/' . $item->product->main_image) }}"
                                        alt="{{ $item->product->name }}"
                                        class="w-full h-full object-cover"
                                    >

                                @else

                                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                                        <i class="fa-solid fa-image text-xl"></i>
                                    </div>

                                @endif

                            </div>

                            <div class="flex-1 min-w-0">

                                <h3 class="font-bold text-sm text-gray-800">
                                    {{ $item->product->name ?? 'Producto no disponible' }}
                                </h3>

                                <p class="text-xs text-gray-500 mt-1">
                                    Cantidad: {{ $item->quantity }}
                                </p>

                                <p class="text-xs text-gray-500">
                                    Precio unitario:
                                    ${{ number_format($item->unit_price, 2) }}
                                </p>

                            </div>

                            <p class="font-bold text-sm text-gray-900">
                                ${{ number_format($item->subtotal, 2) }}
                            </p>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

        <!-- Resumen y gestión -->
        <div class="space-y-6">

            <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">

                <h2 class="font-bold text-gray-900 mb-4">
                    Resumen del pago
                </h2>

                <div class="flex justify-between text-sm mb-3">
                    <span class="text-gray-500">Subtotal</span>
                    <span>${{ number_format($order->subtotal, 2) }}</span>
                </div>

                <div class="flex justify-between text-sm mb-3">
                    <span class="text-gray-500">Costo de entrega</span>
                    <span>${{ number_format($order->delivery_cost, 2) }}</span>
                </div>

                <div class="border-t border-gray-100 pt-4 mt-4 flex justify-between">
                    <span class="font-bold">Total</span>
                    <span class="text-xl font-black text-emerald-700">
                        ${{ number_format($order->total, 2) }}
                    </span>
                </div>

                <div class="mt-5 bg-gray-50 rounded-xl p-4">

                    <p class="text-xs text-gray-500 mb-1">
                        Método de pago
                    </p>

                    <p class="font-bold text-gray-800">
                        {{ ucfirst($order->payment_method) }}
                    </p>

                    @if($order->payment_method === 'transferencia' && $order->status === 'pendiente')

                        <p class="text-xs text-amber-700 mt-3">
                            Verifica en tu cuenta bancaria que recibiste
                            la transferencia antes de confirmar el pedido.
                        </p>

                    @endif

                </div>

            </div>

            <!-- Acciones -->
            <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">

                <h2 class="font-bold text-gray-900 mb-4">
                    Gestionar pedido
                </h2>

                @php
                    $nextStatus = match($order->status) {
                        'pendiente' => 'confirmado',
                        'confirmado' => 'en_preparacion',
                        'en_preparacion' => $order->delivery_type === 'domicilio'
                            ? 'en_ruta'
                            : 'listo_recoger',
                        'en_ruta', 'listo_recoger' => 'entregado',
                        default => null,
                    };

                    $nextLabels = [
                        'confirmado' => 'Confirmar pago y aceptar pedido',
                        'en_preparacion' => 'Comenzar preparación',
                        'en_ruta' => 'Marcar como enviado',
                        'listo_recoger' => 'Marcar listo para recoger',
                        'entregado' => 'Marcar como entregado',
                    ];
                @endphp

                @if($nextStatus)

                    <form action="{{ route('vendor.orders.status', $order->id) }}"
                          method="POST">

                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="status" value="{{ $nextStatus }}">

                        <button type="submit"
                                onclick="return confirm('¿Confirmas este cambio de estado?')"
                                class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm p-3 rounded-xl transition">

                            {{ $nextLabels[$nextStatus] }}

                        </button>

                    </form>

                    @if($order->status === 'pendiente')

                        <form action="{{ route('vendor.orders.status', $order->id) }}"
                              method="POST"
                              class="mt-3">

                            @csrf
                            @method('PATCH')

                            <input type="hidden" name="status" value="cancelado">

                            <button type="submit"
                                    onclick="return confirm('¿Seguro que deseas cancelar este pedido?')"
                                    class="w-full border border-red-200 text-red-600 hover:bg-red-50 font-bold text-sm p-3 rounded-xl transition">

                                Rechazar pedido

                            </button>

                        </form>

                    @endif

                @else

                    <p class="text-sm text-gray-500 text-center">
                        Este pedido ya no tiene acciones pendientes.
                    </p>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection