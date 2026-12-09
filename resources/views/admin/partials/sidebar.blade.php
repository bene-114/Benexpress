<aside class="lg:w-64 w-full flex-shrink-0 bg-white rounded-2xl border border-gray-200 shadow-sm p-5
              lg:sticky lg:top-24 lg:self-start
              lg:h-[calc(100vh-7rem)] lg:overflow-y-auto">

    <div class="mb-8">
        <h2 class="text-xl font-black text-gray-900">BENEXPRESS</h2>
        <p class="text-xs text-gray-500">Panel de administración</p>
    </div>

    <nav class="space-y-2 text-sm">

        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-gray-600 hover:bg-gray-100' }}">
            <i class="fa-solid fa-house w-5"></i>
            Panel principal
        </a>

        <a href="{{ route('admin.users') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.users') ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-gray-600 hover:bg-gray-100' }}">
            <i class="fa-solid fa-users w-5"></i>
            Usuarios
        </a>

        <a href="{{ route('admin.vendors') }}"
    class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.vendors') ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-gray-600 hover:bg-gray-100' }}">
        <i class="fa-solid fa-store w-5"></i>
        Proveedores
        </a>
        <a href="{{ route('admin.products') }}"
    class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.products') ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-gray-600 hover:bg-gray-100' }}">
        <i class="fa-solid fa-box w-5"></i>
        Productos
        </a>

        <a href="{{ route('admin.categories') }}"
        class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.categories') ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-gray-600 hover:bg-gray-100' }}">

            <i class="fa-solid fa-tags w-5"></i>
            Gestión de categorías

        </a>
        <a href="{{ route('admin.dashboard') }}#envios"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-100">
            <i class="fa-solid fa-truck w-5"></i>
            Envíos
        </a>

        <a href="{{ route('admin.sales') }}"
        class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.sales') ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-gray-600 hover:bg-gray-100' }}">
            <i class="fa-solid fa-chart-column w-5"></i>
            Ventas
        </a>

        <a href="{{ route('admin.dashboard') }}#reportes"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-100">
            <i class="fa-solid fa-file-lines w-5"></i>
            Reportes
        </a>

        <a href="{{ route('admin.dashboard') }}#configuracion"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-100">
            <i class="fa-solid fa-gear w-5"></i>
            Configuración
        </a>

    </nav>

    <div class="border-t border-gray-200 mt-8 pt-5">
        <p class="text-xs text-gray-400 mb-3">
            Sesión administrativa
        </p>

        <p class="text-sm font-bold text-gray-800 mb-3">
            {{ Auth::user()->name }}
        </p>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                    class="flex items-center gap-3 text-red-600 hover:text-red-800 text-sm font-semibold">
                <i class="fa-solid fa-right-from-bracket"></i>
                Cerrar sesión
            </button>
        </form>
    </div>

</aside>