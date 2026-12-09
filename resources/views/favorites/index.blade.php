@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto">

    <!-- ENCABEZADO -->
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-heart text-red-500 text-xl"></i>
            </div>

            <div>
                <h1 class="text-2xl font-black text-gray-900">
                    Mis favoritos
                </h1>

                <p class="text-sm text-gray-500">
                    Productos que guardaste para consultar después.
                </p>
            </div>
        </div>
    </div>

    <!-- PRODUCTOS FAVORITOS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

        @forelse($favorites as $favorite)

            @if($favorite->product)

                @php
                    $product = $favorite->product;
                @endphp

                <div class="bg-white border rounded-xl shadow-sm hover:shadow-md transition overflow-hidden relative flex flex-col justify-between">

                    <!-- QUITAR DE FAVORITOS -->
                    <div class="relative">

                        <form action="{{ route('favorites.toggle', $product->id) }}"
                              method="POST"
                              class="absolute top-3 right-3 z-10">
                            @csrf

                            <button type="submit"
                                    title="Quitar de favoritos"
                                    class="w-9 h-9 bg-white rounded-full shadow flex items-center justify-center text-red-500 hover:scale-110 transition">

                                <i class="fa-solid fa-heart text-lg"></i>

                            </button>
                        </form>

                        <!-- IMAGEN -->
                        <a href="{{ route('catalog.show', $product->id) }}"
                           class="h-48 bg-gray-100 flex items-center justify-center overflow-hidden">

                            @if($product->main_image)

                                <img src="{{ asset('storage/' . $product->main_image) }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-cover hover:scale-105 transition duration-300">

                            @else

                                <i class="fa-solid fa-image text-4xl text-gray-300"></i>

                            @endif

                        </a>

                        <!-- INFORMACIÓN -->
                        <div class="p-4">

                            <h3 class="font-bold text-gray-800 text-sm mb-2">
                                {{ $product->name }}
                            </h3>

                            <p class="text-xs text-gray-500 mb-3">
                                Tienda:
                                {{ $product->vendor->store_name ?? 'Comercio Local' }}
                            </p>

                            <p class="text-lg font-extrabold text-brand-green">
                                ${{ number_format($product->price, 2) }}
                            </p>

                        </div>

                    </div>

                    <!-- BOTÓN AGREGAR AL CARRITO -->
                    <div class="p-4 pt-0">

                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf

                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">

                            <button type="submit"
                                    class="w-full bg-brand-green hover:bg-emerald-800 text-white font-bold py-2.5 rounded-lg text-xs transition flex items-center justify-center gap-2">

                                <i class="fa-solid fa-cart-shopping"></i>
                                Agregar al carrito

                            </button>
                        </form>

                    </div>

                </div>

            @endif

        @empty

            <div class="col-span-full bg-white border rounded-2xl p-12 text-center">

                <div class="w-20 h-20 mx-auto bg-red-50 rounded-full flex items-center justify-center mb-4">

                    <i class="fa-regular fa-heart text-4xl text-red-400"></i>

                </div>

                <h2 class="text-lg font-bold text-gray-800">
                    Aún no tienes favoritos
                </h2>

                <p class="text-sm text-gray-500 mt-2 mb-6">
                    Explora los productos y guarda los que más te interesen.
                </p>

                <a href="{{ route('catalog.index') }}"
                   class="inline-flex items-center gap-2 bg-brand-green hover:bg-emerald-800 text-white font-bold px-6 py-3 rounded-lg text-sm transition">

                    <i class="fa-solid fa-store"></i>
                    Explorar productos

                </a>

            </div>

        @endforelse

    </div>

    <!-- PAGINACIÓN -->
    <div class="mt-8">
        {{ $favorites->links() }}
    </div>

</div>

@endsection