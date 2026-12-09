@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-100">
    <div class="flex flex-col lg:flex-row gap-6 p-4 lg:p-6">

        @include('admin.partials.sidebar')

        <main class="flex-1 min-w-0 space-y-6">

            <div class="bg-white rounded-2xl border p-6 shadow-sm">
                <p class="text-xs text-gray-500 mb-2">
                    Administración / Productos
                </p>

                <h1 class="text-2xl font-black text-gray-900">
                    Gestión de productos
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Consulta los productos publicados por los proveedores.
                </p>
            </div>

            <!-- BUSCADOR -->
            <section class="bg-white rounded-2xl border p-5 shadow-sm">

                <form action="{{ route('admin.products') }}"
                      method="GET"
                      class="grid grid-cols-1 md:grid-cols-12 gap-3">

                    <div class="md:col-span-7">
                        <label class="block text-xs font-bold mb-2">
                            Buscar producto o negocio
                        </label>

                        <input type="text"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Nombre del producto o proveedor..."
                               class="w-full border rounded-xl px-4 py-3 text-sm">
                    </div>

                    <div class="md:col-span-3">
                        <label class="block text-xs font-bold mb-2">
                            Categoría
                        </label>

                        <select name="category"
                                class="w-full border rounded-xl px-4 py-3 text-sm bg-white">

                            <option value="">Todas las categorías</option>

                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ (string)$category === (string)$cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="md:col-span-2 flex items-end gap-2">
                        <button type="submit"
                                class="flex-1 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl py-3 text-sm font-bold">
                            Buscar
                        </button>

                        <a href="{{ route('admin.products') }}"
                           class="bg-gray-100 rounded-xl py-3 px-4 text-sm">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    </div>

                </form>
            </section>

            <!-- TABLA DE PRODUCTOS -->
            <section class="bg-white rounded-2xl border shadow-sm overflow-hidden">

                <div class="p-5 border-b flex justify-between items-center">
                    <h2 class="font-bold text-gray-900">
                        Productos registrados
                    </h2>

                    <span class="text-sm text-gray-500">
                        Total: {{ $products->total() }}
                    </span>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left">

                        <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                            <tr>
                                <th class="px-5 py-4">Producto</th>
                                <th class="px-5 py-4">Proveedor</th>
                                <th class="px-5 py-4">Categoría</th>
                                <th class="px-5 py-4">Precio</th>
                                <th class="px-5 py-4">Existencias</th>
                                <th class="px-5 py-4">Estado de stock</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse($products as $product)

                                <tr class="hover:bg-gray-50">

                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">

                                            @if($product->main_image)
                                                <img src="{{ asset('storage/' . $product->main_image) }}"
                                                     alt="{{ $product->name }}"
                                                     class="w-14 h-14 rounded-lg object-cover border">
                                            @else
                                                <div class="w-14 h-14 rounded-lg bg-gray-100 flex items-center justify-center">
                                                    <i class="fa-solid fa-image text-gray-400"></i>
                                                </div>
                                            @endif

                                            <div>
                                                <p class="font-bold text-gray-900">
                                                    {{ $product->name }}
                                                </p>

                                                <p class="text-xs text-gray-500">
                                                    ID: {{ $product->id }}
                                                </p>
                                            </div>

                                        </div>
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $product->vendor->store_name ?? 'Sin proveedor' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $product->category->name ?? 'Sin categoría' }}
                                    </td>

                                    <td class="px-5 py-4 font-bold text-gray-900">
                                        ${{ number_format($product->price, 2) }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $product->stock }}
                                    </td>

                                    <td class="px-5 py-4">
                                        @if($product->stock <= 0)
                                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">
                                                Agotado
                                            </span>
                                        @elseif($product->stock <= 5)
                                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">
                                                Stock bajo
                                            </span>
                                        @else
                                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">
                                                Disponible
                                            </span>
                                        @endif
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6"
                                        class="text-center py-12 text-gray-400">
                                        No se encontraron productos.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="p-5 border-t">
                    {{ $products->links() }}
                </div>

            </section>

        </main>

    </div>
</div>

@endsection