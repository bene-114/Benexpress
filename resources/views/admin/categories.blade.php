@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-100">

    <div class="flex flex-col lg:flex-row gap-6 p-4 lg:p-6">

        {{-- MENÚ LATERAL --}}
        @include('admin.partials.sidebar')

        {{-- CONTENIDO --}}
        <main class="flex-1 min-w-0">

            <div class="mb-6">
                <p class="text-sm text-gray-500">
                    Administración / Categorías
                </p>

                <h1 class="text-2xl font-black text-gray-900 mt-1">
                    Gestión de categorías
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Administra las categorías de tiendas y productos.
                </p>
            </div>

            {{-- MENSAJES --}}
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-5">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-5">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-5">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

                {{-- CATEGORÍAS DE TIENDAS --}}
                <section class="bg-white rounded-2xl shadow-sm border p-5">

                    <div class="flex items-center gap-3 mb-5">
                        <div class="bg-blue-100 text-blue-600 p-3 rounded-xl">
                            <i class="fa-solid fa-store text-xl"></i>
                        </div>

                        <div>
                            <h2 class="font-bold text-gray-900 text-lg">
                                Categorías de tiendas
                            </h2>

                            <p class="text-xs text-gray-500">
                                {{ $storeCategories->count() }} categorías registradas
                            </p>
                        </div>
                    </div>

                    {{-- CREAR CATEGORÍA --}}
                    <form action="{{ route('admin.categories.store') }}"
                          method="POST"
                          class="bg-gray-50 rounded-xl p-4 mb-5">

                        @csrf

                        <input type="hidden" name="type" value="tienda">

                        <label class="block text-sm font-semibold mb-2">
                            Nueva categoría de tienda
                        </label>

                        <div class="flex flex-col sm:flex-row gap-2">
                            <input type="text"
                                   name="name"
                                   required
                                   maxlength="100"
                                   placeholder="Ej. Tecnología"
                                   class="flex-1 min-w-0 border rounded-xl px-3 py-3 text-sm">

                            <button type="submit"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl text-sm font-bold">
                                <i class="fa-solid fa-plus mr-1"></i>
                                Agregar
                            </button>
                        </div>
                    </form>

                    {{-- LISTADO --}}
                    <div class="space-y-3">

                        @forelse($storeCategories as $category)

                            <div class="border rounded-xl p-4">

                                <form action="{{ route('admin.categories.update', $category->id) }}"
                                      method="POST"
                                      class="space-y-3">

                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="type" value="tienda">

                                    <div>
                                        <label class="text-xs text-gray-500 font-semibold">
                                            Nombre de la categoría
                                        </label>

                                        <input type="text"
                                               name="name"
                                               value="{{ $category->name }}"
                                               required
                                               maxlength="100"
                                               class="w-full border rounded-lg px-3 py-2 mt-1 text-sm">
                                    </div>

                                    <div class="flex flex-wrap items-center justify-between gap-2">

                                        <span class="text-xs text-gray-500">
                                            <i class="fa-solid fa-store mr-1"></i>
                                            {{ $category->vendor_profiles_count }}
                                            tiendas asociadas
                                        </span>

                                        <button type="submit"
                                                class="text-blue-600 hover:text-blue-800 text-sm font-bold">
                                            <i class="fa-solid fa-pen mr-1"></i>
                                            Guardar cambios
                                        </button>

                                    </div>
                                </form>

                                <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                      method="POST"
                                      class="mt-3 pt-3 border-t">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            onclick="return confirm('¿Deseas eliminar esta categoría?')"
                                            class="text-red-600 hover:text-red-800 text-sm font-semibold">
                                        <i class="fa-solid fa-trash mr-1"></i>
                                        Eliminar categoría
                                    </button>

                                </form>

                            </div>

                        @empty

                            <div class="text-center py-8 text-gray-400">
                                <i class="fa-solid fa-folder-open text-3xl mb-2"></i>
                                <p>No hay categorías de tiendas.</p>
                            </div>

                        @endforelse

                    </div>

                </section>


                {{-- CATEGORÍAS DE PRODUCTOS --}}
                <section class="bg-white rounded-2xl shadow-sm border p-5">

                    <div class="flex items-center gap-3 mb-5">
                        <div class="bg-emerald-100 text-emerald-600 p-3 rounded-xl">
                            <i class="fa-solid fa-box text-xl"></i>
                        </div>

                        <div>
                            <h2 class="font-bold text-gray-900 text-lg">
                                Categorías de productos
                            </h2>

                            <p class="text-xs text-gray-500">
                                {{ $productCategories->count() }} categorías registradas
                            </p>
                        </div>
                    </div>

                    {{-- CREAR CATEGORÍA --}}
                    <form action="{{ route('admin.categories.store') }}"
                          method="POST"
                          class="bg-gray-50 rounded-xl p-4 mb-5">

                        @csrf

                        <input type="hidden" name="type" value="producto">

                        <label class="block text-sm font-semibold mb-2">
                            Nueva categoría de producto
                        </label>

                        <div class="flex flex-col sm:flex-row gap-2">
                            <input type="text"
                                   name="name"
                                   required
                                   maxlength="100"
                                   placeholder="Ej. Electrónica"
                                   class="flex-1 min-w-0 border rounded-xl px-3 py-3 text-sm">

                            <button type="submit"
                                    class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-3 rounded-xl text-sm font-bold">
                                <i class="fa-solid fa-plus mr-1"></i>
                                Agregar
                            </button>
                        </div>
                    </form>

                    {{-- LISTADO --}}
                    <div class="space-y-3">

                        @forelse($productCategories as $category)

                            <div class="border rounded-xl p-4">

                                <form action="{{ route('admin.categories.update', $category->id) }}"
                                      method="POST"
                                      class="space-y-3">

                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="type" value="producto">

                                    <div>
                                        <label class="text-xs text-gray-500 font-semibold">
                                            Nombre de la categoría
                                        </label>

                                        <input type="text"
                                               name="name"
                                               value="{{ $category->name }}"
                                               required
                                               maxlength="100"
                                               class="w-full border rounded-lg px-3 py-2 mt-1 text-sm">
                                    </div>

                                    <div class="flex flex-wrap items-center justify-between gap-2">

                                        <span class="text-xs text-gray-500">
                                            <i class="fa-solid fa-box mr-1"></i>
                                            {{ $category->products_count }}
                                            productos asociados
                                        </span>

                                        <button type="submit"
                                                class="text-emerald-600 hover:text-emerald-800 text-sm font-bold">
                                            <i class="fa-solid fa-pen mr-1"></i>
                                            Guardar cambios
                                        </button>

                                    </div>
                                </form>

                                <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                      method="POST"
                                      class="mt-3 pt-3 border-t">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            onclick="return confirm('¿Deseas eliminar esta categoría?')"
                                            class="text-red-600 hover:text-red-800 text-sm font-semibold">
                                        <i class="fa-solid fa-trash mr-1"></i>
                                        Eliminar categoría
                                    </button>

                                </form>

                            </div>

                        @empty

                            <div class="text-center py-8 text-gray-400">
                                <i class="fa-solid fa-folder-open text-3xl mb-2"></i>
                                <p>No hay categorías de productos.</p>
                            </div>

                        @endforelse

                    </div>

                </section>

            </div>

        </main>

    </div>

</div>

@endsection