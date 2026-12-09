<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    // Mostrar los favoritos del cliente
    public function index()
    {
        $favorites = Auth::user()
            ->favorites()
            ->with('product.vendor')
            ->latest('created_at')
            ->paginate(12);

        return view('favorites.index', compact('favorites'));
    }

    // Agregar o quitar un producto de favoritos
    public function toggle(Product $product)
    {
        $user = Auth::user();

        $favorite = $user->favorites()
            ->where('product_id', $product->id)
            ->first();

        if ($favorite) {
            $favorite->delete();

            return back()->with('success', 'Producto eliminado de favoritos.');
        }

        $user->favorites()->create([
            'product_id' => $product->id,
        ]);

        return back()->with('success', 'Producto agregado a favoritos.');
    }
}