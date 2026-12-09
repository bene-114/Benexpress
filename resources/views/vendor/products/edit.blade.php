@extends('layouts.app')

@section('content')

<nav class="text-xs text-gray-500 mb-6 flex items-center gap-2">
    <a href="{{ route('home') }}" class="hover:text-brand-green">
        <i class="fa-solid fa-house"></i> Inicio
    </a>

    <span>&gt;</span>

    <a href="{{ route('vendor.dashboard') }}" class="hover:text-brand-green">
        Panel de Proveedor
    </a>

    <span>&gt;</span>

    <span class="font-bold text-gray-800">Editar producto</span>
</nav>

<div class="max-w-4xl mx-auto bg-white border border-gray-200 rounded-2xl p-6 md:p-8 shadow-sm">

    <h1 class="text-2xl font-black text-gray-900 mb-1">
        Editar producto: {{ $product->name }}
    </h1>

    <p class="text-xs text-gray-500 mb-6">
        Modifica la información, precio, stock, características e imágenes de tu producto.
    </p>

    {{-- MENSAJES DE VALIDACIÓN --}}
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-5 text-xs">
            <strong>Revisa los siguientes errores:</strong>

            <ul class="list-disc ml-5 mt-2 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('vendor.products.update', $product->id) }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-5">

        @csrf

        {{-- NOMBRE --}}
        <div>
            <label class="block text-xs font-bold text-gray-700 mb-1">
                Nombre del producto
            </label>

            <input
                type="text"
                name="name"
                value="{{ old('name', $product->name) }}"
                required
                maxlength="150"
                class="w-full px-3 py-2 border border-gray-300 rounded-xl text-xs focus:outline-none focus:border-brand-green">
        </div>

        {{-- CATEGORÍA Y PRECIO --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">
                    Categoría
                </label>

                <select
                    name="category_id"
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-xl text-xs focus:outline-none focus:border-brand-green">

                    @foreach($categories as $cat)
                        <option
                            value="{{ $cat->id }}"
                            {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">
                    Precio ($ MXN)
                </label>

                <input
                    type="number"
                    step="0.01"
                    min="0"
                    name="price"
                    value="{{ old('price', $product->price) }}"
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-xl text-xs focus:outline-none focus:border-brand-green">
            </div>

        </div>

        {{-- STOCK --}}
        <div>
            <label class="block text-xs font-bold text-gray-700 mb-1">
                Stock (piezas disponibles)
            </label>

            <input
                type="number"
                name="stock"
                value="{{ old('stock', $product->stock) }}"
                required
                min="0"
                class="w-full px-3 py-2 border border-gray-300 rounded-xl text-xs focus:outline-none focus:border-brand-green">
        </div>

        {{-- DESCRIPCIÓN --}}
        <div>
            <label class="block text-xs font-bold text-gray-700 mb-1">
                Descripción del producto
            </label>

            <textarea
                name="description"
                rows="3"
                class="w-full px-3 py-2 border border-gray-300 rounded-xl text-xs focus:outline-none focus:border-brand-green">{{ old('description', $product->description) }}</textarea>
        </div>

        {{-- CARACTERÍSTICAS --}}
        <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">

            <label class="block text-xs font-bold text-gray-800 mb-2">
                Características del producto
            </label>

            <div id="characteristics-container" class="space-y-2">

                @php
                    $characteristics = old(
                        'characteristics',
                        $product->characteristics->pluck('spec_text')->toArray()
                    );
                @endphp

                @forelse($characteristics as $characteristic)

                    <input
                        type="text"
                        name="characteristics[]"
                        value="{{ $characteristic }}"
                        maxlength="255"
                        placeholder="Ej. Presentación: Bolsa 200g"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs">

                @empty

                    <input
                        type="text"
                        name="characteristics[]"
                        placeholder="Ej. Presentación: Bolsa 200g"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs">

                @endforelse

            </div>

            <button
                type="button"
                onclick="addCharacteristicField()"
                class="mt-3 text-xs font-bold text-brand-green hover:underline flex items-center gap-1">

                <i class="fa-solid fa-plus-circle"></i>
                Agregar otra característica

            </button>

        </div>

        {{-- GESTIÓN DE IMÁGENES --}}
        <div class="bg-gray-50 border border-gray-200 rounded-2xl p-4 md:p-5">

            <div class="mb-5">
                <h2 class="text-sm font-black text-gray-900">
                    <i class="fa-solid fa-images text-brand-green mr-2"></i>
                    Imágenes del producto
                </h2>

                <p class="text-xs text-gray-500 mt-1">
                    Consulta, reemplaza o elimina las imágenes de tu producto.
                </p>
            </div>

            {{-- IMAGEN PRINCIPAL ACTUAL --}}
            <div class="mb-6">

                <h3 class="text-xs font-bold text-gray-800 mb-3">
                    Imagen principal
                </h3>

                @if($product->main_image)

                    <div class="bg-white border border-gray-200 rounded-xl p-3">

                        <div class="w-full h-52 sm:h-64 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center">

                            <img
                                src="{{ asset('storage/' . $product->main_image) }}"
                                alt="Imagen principal de {{ $product->name }}"
                                class="w-full h-full object-contain">

                        </div>

                        <label class="flex items-center gap-2 mt-3 text-xs text-red-600 cursor-pointer">

                            <input
                                type="checkbox"
                                name="remove_main_image"
                                value="1"
                                class="rounded accent-red-600">

                            Eliminar imagen principal al guardar

                        </label>

                    </div>

                @else

                    <div class="h-36 bg-white border border-dashed border-gray-300 rounded-xl flex flex-col items-center justify-center text-gray-400">

                        <i class="fa-regular fa-image text-3xl mb-2"></i>

                        <span class="text-xs">
                            No hay imagen principal
                        </span>

                    </div>

                @endif

                <div class="mt-3">

                    <label class="block text-xs font-bold text-gray-700 mb-2">
                        {{ $product->main_image ? 'Reemplazar imagen principal' : 'Subir imagen principal' }}
                    </label>

                    <input
                        type="file"
                        name="main_image"
                        accept="image/*"
                        class="w-full text-xs text-gray-500 file:mr-2 file:py-2 file:px-3 file:rounded-xl file:border-0 file:font-bold file:bg-emerald-50 file:text-brand-green">

                    <p class="text-[10px] text-gray-400 mt-1">
                        Formatos de imagen permitidos. Tamaño máximo: 5 MB.
                    </p>

                </div>

            </div>

            <div class="border-t border-gray-200 my-5"></div>

            {{-- GALERÍA ACTUAL --}}
            <div class="mb-6">

                <h3 class="text-xs font-bold text-gray-800 mb-3">
                    Imágenes secundarias actuales
                </h3>

                @if($product->images->count() > 0)

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">

                        @foreach($product->images as $image)

                            <div class="bg-white border border-gray-200 rounded-xl p-2">

                                <div class="h-32 sm:h-40 bg-gray-100 rounded-lg overflow-hidden">

                                    <img
                                        src="{{ asset('storage/' . $image->image_path) }}"
                                        alt="Imagen secundaria del producto"
                                        class="w-full h-full object-cover">

                                </div>

                                <label class="flex items-start gap-2 mt-3 text-xs text-red-600 cursor-pointer">

                                    <input
                                        type="checkbox"
                                        name="delete_images[]"
                                        value="{{ $image->id }}"
                                        class="mt-0.5 accent-red-600">

                                    <span>
                                        Eliminar esta imagen
                                    </span>

                                </label>

                            </div>

                        @endforeach

                    </div>

                    <p class="text-[10px] text-gray-500 mt-3">
                        Marca solamente las imágenes que deseas eliminar.
                        Las demás se conservarán.
                    </p>

                @else

                    <div class="bg-white border border-dashed border-gray-300 rounded-xl p-6 text-center text-gray-400">

                        <i class="fa-regular fa-images text-3xl mb-2"></i>

                        <p class="text-xs">
                            Todavía no hay imágenes en la galería.
                        </p>

                    </div>

                @endif

            </div>

            <div class="border-t border-gray-200 my-5"></div>

            {{-- SUBIR NUEVAS IMÁGENES --}}
            <div>

                <h3 class="text-xs font-bold text-gray-800 mb-2">
                    Agregar nuevas imágenes a la galería
                </h3>

                <input
                    type="file"
                    name="gallery_images[]"
                    multiple
                    accept="image/*"
                    class="w-full text-xs text-gray-500 file:mr-2 file:py-2 file:px-3 file:rounded-xl file:border-0 file:font-bold file:bg-blue-50 file:text-blue-700">

                <p class="text-[10px] text-gray-400 mt-2">
                    Puedes seleccionar varias imágenes. Las anteriores se conservarán,
                    excepto las que marques para eliminar.
                </p>

            </div>

        </div>

        {{-- BOTONES --}}
        <div class="flex flex-col sm:flex-row items-center gap-3">

            <button
                type="submit"
                class="w-full sm:flex-1 bg-brand-dark hover:bg-gray-800 text-white font-bold py-3 rounded-xl text-xs transition shadow">

                <i class="fa-solid fa-floppy-disk mr-1"></i>
                Guardar cambios

            </button>

            <a
                href="{{ route('vendor.dashboard') }}"
                class="w-full sm:w-auto px-5 py-3 border border-gray-300 text-gray-700 font-bold text-xs rounded-xl hover:bg-gray-50 transition text-center">

                Cancelar

            </a>

        </div>

    </form>

</div>

{{-- SCRIPT PARA AGREGAR CARACTERÍSTICAS --}}
<script>
    function addCharacteristicField() {

        const container = document.getElementById('characteristics-container');

        const input = document.createElement('input');

        input.type = 'text';
        input.name = 'characteristics[]';
        input.placeholder = 'Nueva característica...';
        input.maxLength = 255;

        input.className = 'w-full px-3 py-2 border border-gray-300 rounded-lg text-xs';

        container.appendChild(input);
    }
</script>

@endsection