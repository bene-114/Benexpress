<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
{
    $categories = Category::where('type', 'producto')
        ->take(8)
        ->get();

    $featuredProducts = Product::with('vendor')
        ->take(4)
        ->get();

    $favoriteProductIds = auth()->check()
        ? auth()->user()->favorites()->pluck('product_id')->all()
        : [];

    return view('home', compact(
        'categories',
        'featuredProducts',
        'favoriteProductIds'
    ));
}
}
