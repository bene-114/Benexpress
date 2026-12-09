@extends('layouts.app')

@section('content')

<!-- Migas de pan -->
<nav class="text-xs text-gray-500 mb-6 flex items-center gap-2">
    <a href="{{ route('home') }}" class="hover:text-brand-green">
        <i class="fa-solid fa-house"></i> Inicio
    </a>
    <span>&gt;</span>
    <span class="font-bold text-gray-800">
        {{ request('section') === 'datos' ? 'Mis datos' : 'Mis compras' }}
    </span>
</nav>

<div class="grid grid-cols-1 md:grid-cols-12 gap-8">

    <!-- Menú lateral de perfil -->
    <div class="md:col-span-3">
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm text-center">

            <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center text-brand-green text-2xl font-bold mx-auto mb-3">
                <i class="fa-solid fa-user"></i>
            </div>

            <h3 class="font-bold text-gray-900 text-sm">
                {{ Auth::user()->name }}
            </h3>

            <p class="text-xs text-gray-500 mb-4">
                {{ Auth::user()->email }}
            </p>

            <nav class="space-y-1 text-left text-xs font-medium">

                <!-- Mis compras -->
                <a href="{{ route('orders.index') }}"
                   class="flex items-center gap-2 px-3 py-2 rounded-lg
                   {{ !request('section') ? 'bg-emerald-50 text-brand-green font-bold' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fa-solid fa-bag-shopping"></i>
                    Mis compras
                </a>

                <!-- Notificaciones -->
                <a href="#"
                   class="flex items-center gap-2 px-3 py-2 text-gray-600 hover:bg-gray-50 rounded-lg">
                    <i class="fa-solid fa-bell"></i>
                    Notificaciones
                </a>

                <!-- Mis datos -->
                <a href="{{ route('orders.index', ['section' => 'datos']) }}"
                   class="flex items-center gap-2 px-3 py-2 rounded-lg
                   {{ request('section') === 'datos' ? 'bg-emerald-50 text-brand-green font-bold' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fa-solid fa-user-gear"></i>
                    Mis datos
                </a>

            </nav>
        </div>
    </div>

    <!-- Contenido principal -->
    <div class="md:col-span-9 space-y-6">

        @if(request('section') === 'datos')

            <!-- INFORMACIÓN DEL USUARIO -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-6">

                <div class="flex items-center gap-3 border-b border-gray-100 pb-4">

                    <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-user"></i>
                    </div>

                    <div>
                        <h1 class="text-xl font-black text-gray-900">
                            Mis datos
                        </h1>

                        <p class="text-xs text-gray-500">
                            Información de tu cuenta Benexpress.
                        </p>
                    </div>

                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    <!-- Nombre -->
                    <div>
                        <p class="text-xs font-semibold text-gray-400 mb-1">
                            Nombre completo
                        </p>

                        <p class="text-sm font-bold text-gray-800">
                            {{ Auth::user()->name }}
                        </p>
                    </div>

                    <!-- Correo -->
                    <div>
                        <p class="text-xs font-semibold text-gray-400 mb-1">
                            Correo electrónico
                        </p>

                        <p class="text-sm font-bold text-gray-800 break-all">
                            {{ Auth::user()->email }}
                        </p>
                    </div>

                    <!-- Teléfono -->
                    <div>
                        <p class="text-xs font-semibold text-gray-400 mb-1">
                            Teléfono
                        </p>

                        <p class="text-sm font-bold text-gray-800">
                            {{ Auth::user()->phone ?: 'No registrado' }}
                        </p>
                    </div>

                    <!-- Tipo de cuenta -->
                    <div>
                        <p class="text-xs font-semibold text-gray-400 mb-1">
                            Tipo de cuenta
                        </p>

                        <p class="text-sm font-bold text-gray-800">
                            {{ ucfirst(Auth::user()->role) }}
                        </p>
                    </div>

                    <!-- Fecha de registro -->
                    <div>
                        <p class="text-xs font-semibold text-gray-400 mb-1">
                            Fecha de registro
                        </p>

                        <p class="text-sm font-bold text-gray-800">
                            {{ Auth::user()->created_at
                                ? Auth::user()->created_at->format('d/m/Y')
                                : 'No disponible' }}
                        </p>
                    </div>

                </div>

                <!-- Regresar a compras -->
                <div class="pt-4 border-t border-gray-100">

                    <a href="{{ route('orders.index') }}"
                       class="inline-flex items-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white px-5 py-3 rounded-xl text-xs font-bold transition">

                        <i class="fa-solid fa-bag-shopping"></i>
                        Volver a mis compras

                    </a>

                </div>

            </div>

        @else

            <!-- ENCABEZADO DE MIS COMPRAS -->
            <h1 class="text-2xl font-black text-gray-900">
                Mis compras
            </h1>

            <p class="text-xs text-gray-500 -mt-4">
                Aquí puedes ver el estado de tus pedidos.
            </p>

            <!-- LISTADO DE PEDIDOS -->
            @forelse($orders as $order)

                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden p-6 space-y-4">

                    <!-- Encabezado del pedido -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-gray-100 pb-3 text-xs">

                        <div>
                            <span class="font-extrabold text-gray-900 text-sm">
                                Pedido #{{ $order->order_code }}
                            </span>

                            <span class="text-gray-400 mx-2">|</span>

                            <span class="text-gray-500">
                                {{ $order->created_at->format('d M Y') }}
                            </span>

                            <span class="text-gray-400 mx-2">|</span>

                            <span class="text-gray-600 font-semibold">
                                Tienda: {{ $order->vendor->store_name ?? 'Comercio Local' }}
                            </span>
                        </div>

                        <div class="text-right">
                            <span class="font-black text-sm text-brand-dark">
                                Total: ${{ number_format($order->total, 2) }}
                            </span>
                        </div>

                    </div>

                    <!-- Detalle de productos -->
                    @foreach($order->items as $item)

                        <div class="flex items-center gap-4 text-xs">

                            <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center border overflow-hidden">

                                @if($item->product && $item->product->main_image)

                                    <img src="{{ asset('storage/' . $item->product->main_image) }}"
                                         class="w-full h-full object-cover"
                                         alt="Producto">

                                @else

                                    <i class="fa-solid fa-image text-gray-300"></i>

                                @endif

                            </div>

                            <div class="flex-1">

                                <h4 class="font-bold text-gray-800">
                                    {{ $item->product->name ?? 'Producto' }}
                                </h4>

                                <p class="text-gray-500">
                                    {{ $item->quantity }} piezas |
                                    ${{ number_format($item->unit_price, 2) }} c/u
                                </p>

                            </div>

                        </div>

                    @endforeach

                    {{-- INFORMACIÓN DE PAGO Y ENTREGA --}}
<div class="rounded-xl border p-4 space-y-3">

    @if($order->payment_method === 'transferencia')

        {{-- PAGO POR TRANSFERENCIA --}}
        <div class="flex items-center gap-2 text-blue-800 font-bold text-sm">
            <i class="fa-solid fa-building-columns"></i>
            Información para realizar tu pago
        </div>

        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 space-y-3">

            <p class="text-xs text-blue-900">
                Para continuar con tu pedido, realiza una transferencia
                bancaria a la cuenta de la tienda.
            </p>

            <div>
                <p class="text-xs text-gray-600 mb-1">
                    Tienda
                </p>

                <p class="text-sm font-bold text-gray-900">
                    {{ $order->vendor->store_name ?? 'Comercio Local' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-600 mb-1">
                    CLABE interbancaria
                </p>

                @if($order->vendor && $order->vendor->clabe)

                    <div class="flex flex-col sm:flex-row gap-2">

                        <div class="flex-1 bg-white border border-blue-200 rounded-lg p-3 font-mono font-bold text-sm text-center tracking-wider break-all">
                            {{ $order->vendor->clabe }}
                        </div>

                        <button
                            type="button"
                            onclick="navigator.clipboard.writeText('{{ $order->vendor->clabe }}').then(() => alert('CLABE copiada correctamente'))"
                            class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2 rounded-lg text-xs font-bold">

                            <i class="fa-solid fa-copy mr-1"></i>
                            Copiar CLABE

                        </button>

                    </div>

                @else

                    <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 p-3 rounded-lg text-xs">
                        La tienda todavía no ha registrado su CLABE interbancaria.
                        Contacta al proveedor para obtener los datos de pago.
                    </div>

                @endif
            </div>

            <div class="border-t border-blue-200 pt-3">

                <p class="text-xs text-blue-900">
                    <i class="fa-solid fa-circle-info mr-1"></i>

                    Una vez realizado el pago, el proveedor deberá confirmar
                    su recepción para comenzar a preparar tu pedido.
                </p>

            </div>

        </div>

        {{-- MENSAJE SEGÚN LA ENTREGA --}}
        @if($order->delivery_type === 'recoleccion')

            <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-3 text-xs text-emerald-800">
                <i class="fa-solid fa-store mr-1"></i>

                Después de que el proveedor confirme tu pago,
                podrás pasar al local para recoger tu producto.
            </div>

        @else

            <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-3 text-xs text-emerald-800">
                <i class="fa-solid fa-truck mr-1"></i>

                Después de que el proveedor confirme tu pago,
                preparará tu pedido y lo enviará a la dirección que registraste.
            </div>

        @endif

    @elseif($order->payment_method === 'efectivo')

        {{-- PAGO EN EFECTIVO --}}
        <div class="flex items-center gap-2 text-emerald-800 font-bold text-sm">
            <i class="fa-solid fa-money-bill-wave"></i>
            Pago en efectivo
        </div>

        @if($order->delivery_type === 'recoleccion')

            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 text-xs text-emerald-900">

                <p class="font-bold mb-2">
                    <i class="fa-solid fa-store mr-1"></i>
                    Recoge tu pedido en el local
                </p>

                Puedes pasar a la tienda para realizar el pago
                en efectivo y recoger tu producto.

                <p class="mt-2 font-bold">
                    Tienda: {{ $order->vendor->store_name ?? 'Comercio Local' }}
                </p>

            </div>

        @else

            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 text-xs text-emerald-900">

                <p class="font-bold mb-2">
                    <i class="fa-solid fa-truck mr-1"></i>
                    Pago al recibir tu pedido
                </p>

                Tu pedido será enviado a la dirección registrada.
                Podrás realizar el pago en efectivo cuando recibas
                el producto.

            </div>

        @endif

    @endif

</div>
                    <!-- SEGUIMIENTO DEL PEDIDO -->
                    @php

                        $isPickup = $order->delivery_type === 'recoleccion';

                        $steps = [
                            [
                                'status' => 'confirmado',
                                'label' => 'Pedido confirmado',
                                'icon' => 'fa-check',
                            ],
                            [
                                'status' => 'en_preparacion',
                                'label' => 'En preparación',
                                'icon' => 'fa-box',
                            ],
                            [
                                'status' => $isPickup ? 'listo_recoger' : 'en_ruta',
                                'label' => $isPickup ? 'Listo para recoger' : 'En ruta',
                                'icon' => $isPickup ? 'fa-store' : 'fa-truck',
                            ],
                            [
                                'status' => 'entregado',
                                'label' => 'Entregado',
                                'icon' => 'fa-house',
                            ],
                        ];

                        $currentStep = collect($steps)->search(
                            fn($step) => $step['status'] === $order->status
                        );

                        if ($order->status === 'confirmado') {
                            $currentStep = 0;
                        }

                    @endphp

                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">

                        @if($order->status === 'cancelado')

                            <div class="text-center text-red-600 font-bold">
                                <i class="fa-solid fa-circle-xmark mr-2"></i>
                                Pedido cancelado
                            </div>

                        @elseif($order->status === 'pendiente')

                            <div class="text-center">

                                <span class="text-amber-600 font-bold text-sm">
                                    <i class="fa-solid fa-clock mr-2"></i>
                                    Pendiente de confirmación del proveedor
                                </span>

                                <p class="text-xs text-gray-500 mt-1">
                                    El proveedor verificará la recepción del pago.
                                </p>

                            </div>

                        @else

                            <div class="grid grid-cols-4 text-center text-[10px] sm:text-xs font-bold relative">

                                @foreach($steps as $index => $step)

                                    @php
                                        $completed = $currentStep !== false && $index <= $currentStep;
                                    @endphp

                                    <div class="space-y-2">

                                        <div class="w-7 h-7 rounded-full flex items-center justify-center mx-auto
                                            {{ $completed ? 'bg-emerald-600 text-white' : 'bg-gray-200 text-gray-500' }}">

                                            <i class="fa-solid {{ $step['icon'] }}"></i>

                                        </div>

                                        <span class="block {{ $completed ? 'text-emerald-700' : 'text-gray-500' }}">
                                            {{ $step['label'] }}
                                        </span>

                                    </div>

                                @endforeach

                            </div>

                        @endif

                    </div>

                </div>

            @empty

                <!-- Cuando no hay compras -->
                <div class="bg-white p-12 rounded-2xl border text-center">

                    <i class="fa-solid fa-bag-shopping text-5xl text-gray-300 mb-3"></i>

                    <h3 class="text-base font-bold text-gray-700">
                        Aún no tienes compras realizadas
                    </h3>

                    <p class="text-xs text-gray-500 mt-1">
                        Explora nuestro catálogo y apoya a los negocios locales.
                    </p>

                </div>

            @endforelse

        @endif

    </div>

</div>

@endsection