@if(Auth::check() && Auth::user()->role === 'cliente')

    <form action="{{ route('favorites.toggle', $product->id) }}"
          method="POST"
          class="absolute top-3 right-3 z-10">
        @csrf

        <button type="submit"
                title="{{ $isFavorite ? 'Quitar de favoritos' : 'Agregar a favoritos' }}"
                class="w-9 h-9 bg-white rounded-full flex items-center justify-center shadow-md transition hover:scale-110 {{ $isFavorite ? 'text-red-500' : 'text-gray-400 hover:text-red-500' }}">

            <i class="{{ $isFavorite ? 'fa-solid' : 'fa-regular' }} fa-heart text-lg"></i>

        </button>
    </form>

@else

    <a href="{{ route('login') }}"
       title="Inicia sesión para guardar favoritos"
       class="absolute top-3 right-3 z-10 w-9 h-9 bg-white rounded-full flex items-center justify-center shadow-md text-gray-400 hover:text-red-500">

        <i class="fa-regular fa-heart text-lg"></i>

    </a>

@endif