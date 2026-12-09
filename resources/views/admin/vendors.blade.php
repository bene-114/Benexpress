@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-100">
    <div class="flex flex-col lg:flex-row gap-6 p-4 lg:p-6">

        @include('admin.partials.sidebar')

        <main class="flex-1 min-w-0 space-y-6">

            <div class="bg-white rounded-2xl border p-6 shadow-sm">
                <p class="text-xs text-gray-500 mb-2">
                    Administración / Proveedores
                </p>

                <h1 class="text-2xl font-black text-gray-900">
                    Gestión de proveedores
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Consulta los negocios registrados y administra sus solicitudes.
                </p>
            </div>

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 text-red-800 p-4 rounded-xl text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 text-red-800 p-4 rounded-xl text-sm">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- BUSCADOR Y FILTROS -->
            <section class="bg-white rounded-2xl border p-5 shadow-sm">

                <form action="{{ route('admin.vendors') }}"
                      method="GET"
                      class="grid grid-cols-1 md:grid-cols-12 gap-3">

                    <div class="md:col-span-7">
                        <label class="block text-xs font-bold mb-2">
                            Buscar proveedor
                        </label>

                        <input type="text"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Nombre del negocio, propietario o correo..."
                               class="w-full border rounded-xl px-4 py-3 text-sm">
                    </div>

                    <div class="md:col-span-3">
                        <label class="block text-xs font-bold mb-2">
                            Estado
                        </label>

                        <select name="status"
                                class="w-full border rounded-xl px-4 py-3 text-sm bg-white">

                            <option value="">Todos</option>

                            <option value="pendiente"
                                {{ $status === 'pendiente' ? 'selected' : '' }}>
                                Pendientes
                            </option>

                            <option value="aprobado"
                                {{ $status === 'aprobado' ? 'selected' : '' }}>
                                Aprobados
                            </option>

                            <option value="rechazado"
                                {{ $status === 'rechazado' ? 'selected' : '' }}>
                                Rechazados
                            </option>

                        </select>
                    </div>

                    <div class="md:col-span-2 flex items-end gap-2">
                        <button type="submit"
                                class="flex-1 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl py-3 text-sm font-bold">
                            Buscar
                        </button>

                        <a href="{{ route('admin.vendors') }}"
                           class="bg-gray-100 rounded-xl py-3 px-4 text-sm">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    </div>

                </form>
            </section>

            <!-- LISTADO -->
            <section class="bg-white rounded-2xl border shadow-sm overflow-hidden">

                <div class="p-5 border-b flex justify-between items-center">
                    <h2 class="font-bold text-gray-900">
                        Proveedores registrados
                    </h2>

                    <span class="text-sm text-gray-500">
                        Total: {{ $vendors->total() }}
                    </span>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left">

                        <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                            <tr>
                                <th class="px-5 py-4">Negocio</th>
                                <th class="px-5 py-4">Propietario</th>
                                <th class="px-5 py-4">Categoría</th>
                                <th class="px-5 py-4">Productos</th>
                                <th class="px-5 py-4">Pedidos</th>
                                <th class="px-5 py-4">Estado</th>
                                <th class="px-5 py-4">Acciones</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse($vendors as $vendor)

                                <tr class="hover:bg-gray-50">

                                    <td class="px-5 py-4">
                                        <p class="font-bold text-gray-900">
                                            {{ $vendor->store_name }}
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            {{ $vendor->description ?: 'Sin descripción' }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="font-semibold">
                                            {{ $vendor->user->name ?? 'No disponible' }}
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            {{ $vendor->user->email ?? '' }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $vendor->category->name ?? 'Sin categoría' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $vendor->products_count }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $vendor->orders_count }}
                                    </td>

                                    <td class="px-5 py-4">
                                        @if($vendor->status === 'aprobado')
                                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">
                                                Aprobado
                                            </span>
                                        @elseif($vendor->status === 'pendiente')
                                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">
                                                Pendiente
                                            </span>
                                        @else
                                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">
                                                Rechazado
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4">
                                        @if($vendor->status === 'pendiente')

                                            <div class="flex flex-col gap-2">

                                                <form action="{{ route('admin.vendors.review', $vendor->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('¿Aprobar este proveedor?')">
                                                    @csrf
                                                    @method('PATCH')

                                                    <input type="hidden"
                                                           name="status"
                                                           value="aprobado">

                                                    <button type="submit"
                                                            class="w-full bg-green-700 text-white rounded-lg px-3 py-2 text-xs font-bold">
                                                        Aprobar
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.vendors.review', $vendor->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('¿Rechazar este proveedor?')">
                                                    @csrf
                                                    @method('PATCH')

                                                    <input type="hidden"
                                                           name="status"
                                                           value="rechazado">

                                                    <button type="submit"
                                                            class="w-full bg-red-600 text-white rounded-lg px-3 py-2 text-xs font-bold">
                                                        Rechazar
                                                    </button>
                                                </form>

                                            </div>

                                        @else
                                            <span class="text-xs text-gray-400">
                                                Sin acciones pendientes
                                            </span>
                                        @endif
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7"
                                        class="text-center py-12 text-gray-400">
                                        No se encontraron proveedores.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="p-5 border-t">
                    {{ $vendors->links() }}
                </div>

            </section>

        </main>

    </div>
</div>

@endsection