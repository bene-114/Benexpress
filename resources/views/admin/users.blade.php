@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-100">
    <div class="flex flex-col lg:flex-row gap-6 p-4 lg:p-6">

        @include('admin.partials.sidebar')

        <main class="flex-1 min-w-0 space-y-6">
            <div class="max-w-7xl mx-auto px-4 py-6">

    <div class="mb-8">
        

        <h1 class="text-2xl font-black text-gray-900 mt-3">
            Gestión de usuarios
        </h1>
        <p class="text-sm text-gray-500">
            Administra cuentas y solicitudes de proveedores.
        </p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded-xl mb-5 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-4 rounded-xl mb-5 text-sm">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-800 p-4 rounded-xl mb-5 text-sm">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- SOLICITUDES DE PROVEEDORES -->
    <section class="bg-white border border-gray-200 rounded-2xl shadow-sm mb-8">

        <div class="p-5 border-b border-gray-100">
            <h2 class="font-bold text-lg text-gray-900">
                <i class="fa-solid fa-store text-green-700 mr-2"></i>
                Solicitudes de proveedores
            </h2>
            <p class="text-xs text-gray-500 mt-1">
                Revisa y responde las solicitudes de nuevos comercios.
            </p>
        </div>

        <div class="p-5 space-y-4">

            @forelse($pendingVendors as $vendor)

                <div class="border border-gray-200 rounded-xl p-4 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                    <div>
                        <h3 class="font-bold text-gray-900">
                            {{ $vendor->store_name }}
                        </h3>

                        <p class="text-sm text-gray-600">
                            {{ $vendor->user->name ?? 'Usuario no disponible' }}
                        </p>

                        <p class="text-xs text-gray-500">
                            {{ $vendor->user->email ?? '' }}
                        </p>

                        <p class="text-xs text-gray-500 mt-2">
                            Categoría: {{ $vendor->category->name ?? 'Sin categoría' }}
                        </p>

                        <p class="text-xs text-gray-500">
                            CLABE: {{ $vendor->clabe }}
                        </p>

                        <p class="text-xs text-gray-600 mt-1">
                            {{ $vendor->description ?? 'Sin descripción.' }}
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-2">

                        <form action="{{ route('admin.vendors.review', $vendor->id) }}"
                              method="POST"
                              onsubmit="return confirm('¿Deseas aprobar esta solicitud?')">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="aprobado">

                            <button type="submit"
                                class="w-full bg-green-700 hover:bg-green-800 text-white px-4 py-2 rounded-lg text-sm font-bold">
                                <i class="fa-solid fa-check mr-1"></i>
                                Aprobar
                            </button>
                        </form>

                        <form action="{{ route('admin.vendors.review', $vendor->id) }}"
                              method="POST"
                              onsubmit="return confirm('¿Deseas rechazar esta solicitud?')">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="rechazado">

                            <button type="submit"
                                class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-bold">
                                <i class="fa-solid fa-xmark mr-1"></i>
                                Rechazar
                            </button>
                        </form>

                    </div>
                </div>

            @empty
                <div class="text-center py-8 text-gray-400">
                    <i class="fa-solid fa-circle-check text-3xl mb-2"></i>
                    <p>No hay solicitudes pendientes.</p>
                </div>
            @endforelse

        </div>
    </section>

    <!-- BUSCADOR -->
    <section class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm mb-6">

        <h2 class="font-bold text-gray-900 mb-4">
            Usuarios registrados
        </h2>

        <form action="{{ route('admin.users') }}" method="GET"
              class="grid grid-cols-1 md:grid-cols-12 gap-3">

            <div class="md:col-span-7">
                <label class="block text-xs font-bold mb-2">Buscar</label>
                <input type="text" name="search"
                       value="{{ $search }}"
                       placeholder="Nombre, correo o teléfono..."
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
            </div>

            <div class="md:col-span-3">
                <label class="block text-xs font-bold mb-2">Tipo de cuenta</label>
                <select name="role"
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm bg-white">
                    <option value="">Todos</option>
                    <option value="cliente" {{ $role === 'cliente' ? 'selected' : '' }}>Clientes</option>
                    <option value="proveedor" {{ $role === 'proveedor' ? 'selected' : '' }}>Proveedores</option>
                    <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Administradores</option>
                </select>
            </div>

            <div class="md:col-span-2 flex items-end gap-2">
                <button type="submit"
                        class="flex-1 bg-green-700 text-white rounded-xl py-3 text-sm font-bold">
                    Buscar
                </button>

                <a href="{{ route('admin.users') }}"
                   class="bg-gray-100 rounded-xl py-3 px-4 text-sm">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </section>

    <!-- TABLA -->
    <section class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

        <div class="p-5 border-b border-gray-100 flex justify-between">
            <h2 class="font-bold text-gray-900">Listado de usuarios</h2>
            <span class="text-sm text-gray-500">
                Total: {{ $users->total() }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-4">Usuario</th>
                        <th class="px-5 py-4">Teléfono</th>
                        <th class="px-5 py-4">Rol</th>
                        <th class="px-5 py-4">Estado proveedor</th>
                        <th class="px-5 py-4">Registro</th>
                        <th class="px-5 py-4">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50">

                            <td class="px-5 py-4">
                                <p class="font-bold text-gray-900">{{ $user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $user->email }}</p>
                            </td>

                            <td class="px-5 py-4">
                                {{ $user->phone ?: 'No registrado' }}
                            </td>

                            <td class="px-5 py-4">
                                <form action="{{ route('admin.users.role', $user->id) }}"
                                      method="POST"
                                      class="flex flex-col gap-2">
                                    @csrf
                                    @method('PATCH')

                                    <select name="role"
                                            class="border border-gray-300 rounded-lg px-2 py-2 text-xs">
                                        <option value="cliente" {{ $user->role === 'cliente' ? 'selected' : '' }}>
                                            Cliente
                                        </option>
                                        <option value="proveedor" {{ $user->role === 'proveedor' ? 'selected' : '' }}>
                                            Proveedor
                                        </option>
                                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>
                                            Administrador
                                        </option>
                                    </select>

                                    <button type="submit"
                                            class="bg-blue-600 hover:bg-blue-700 text-white rounded-lg py-1.5 text-xs font-bold">
                                        Guardar rol
                                    </button>
                                </form>
                            </td>

                            <td class="px-5 py-4">
                                @if($user->vendorProfile)
                                    @if($user->vendorProfile->status === 'aprobado')
                                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">
                                            Aprobado
                                        </span>
                                    @elseif($user->vendorProfile->status === 'pendiente')
                                        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full text-xs">
                                            Pendiente
                                        </span>
                                    @else
                                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs">
                                            Rechazado
                                        </span>
                                    @endif
                                @else
                                    <span class="text-gray-400 text-xs">No aplica</span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $user->created_at ? $user->created_at->format('d/m/Y') : 'Sin fecha' }}
                            </td>

                            <td class="px-5 py-4">
                                <form action="{{ route('admin.users.destroy', $user->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('¿Estás seguro de eliminar esta cuenta? Esta acción no se puede deshacer.')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="bg-red-100 hover:bg-red-200 text-red-700 rounded-lg px-3 py-2 text-xs font-bold">
                                        <i class="fa-solid fa-trash mr-1"></i>
                                        Eliminar
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-gray-400">
                                No se encontraron usuarios.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-gray-100">
            {{ $users->links() }}
        </div>
    </section>

            </div>
        </main>
    </div>
</div>
@endsection