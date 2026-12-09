<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\VendorProfile;
use App\Models\ProductImage;
use App\Models\ProductCharacteristic;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VendorProductController extends Controller
{
    // PANEL PRINCIPAL DEL PROVEEDOR
    public function index()
    {
        $user = Auth::user();

        $vendor = VendorProfile::where('user_id', $user->id)->first();

        if (!$vendor) {
            return redirect()->route('home')
                ->with('error', 'No cuentas con un perfil de proveedor.');
        }

        $products = Product::where('vendor_profile_id', $vendor->id)
            ->latest()
            ->paginate(10);

        $orders = Order::where('vendor_profile_id', $vendor->id)
            ->latest()
            ->take(5)
            ->get();

        $ordersReceived = Order::where('vendor_profile_id', $vendor->id)
            ->count();

        $ordersPending = Order::where('vendor_profile_id', $vendor->id)
            ->where('status', 'pendiente')
            ->count();

        $ordersPreparing = Order::where('vendor_profile_id', $vendor->id)
            ->whereIn('status', [
                'confirmado',
                'en_preparacion',
                'en_ruta',
                'listo_recoger',
            ])
            ->count();

        $ordersCompleted = Order::where('vendor_profile_id', $vendor->id)
            ->where('status', 'entregado')
            ->count();

        return view('vendor.dashboard', compact(
            'vendor',
            'products',
            'orders',
            'ordersReceived',
            'ordersPending',
            'ordersPreparing',
            'ordersCompleted'
        ));
    }

    // FORMULARIO PARA CREAR PRODUCTO
    public function create()
    {
        $categories = Category::where('type', 'producto')->get();

        return view('vendor.products.create', compact('categories'));
    }

    // GUARDAR NUEVO PRODUCTO
    public function store(Request $request)
    {
        $vendor = VendorProfile::where('user_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',

            'main_image' => 'nullable|image|max:5120',

            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'image|max:5120',

            'characteristics' => 'nullable|array',
            'characteristics.*' => 'nullable|string|max:255',
        ]);

        // Guardar imagen principal
        $mainImagePath = null;

        if ($request->hasFile('main_image')) {
            $mainImagePath = $request->file('main_image')
                ->store('products', 'public');
        }

        // Crear producto
        $product = Product::create([
            'vendor_profile_id' => $vendor->id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'main_image' => $mainImagePath,
        ]);

        // Guardar galería una sola vez
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {

                $path = $file->store('products', 'public');

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                ]);
            }
        }

        // Guardar características
        if ($request->has('characteristics')) {
            foreach ($request->characteristics as $text) {

                if (!empty(trim($text))) {
                    ProductCharacteristic::create([
                        'product_id' => $product->id,
                        'spec_text' => trim($text),
                    ]);
                }
            }
        }

        return redirect()->route('vendor.dashboard')
            ->with('success', 'Producto publicado exitosamente.');
    }

    // FORMULARIO DE EDICIÓN
    public function edit($id)
    {
        $vendor = VendorProfile::where('user_id', Auth::id())
            ->firstOrFail();

        $product = Product::with([
            'images',
            'characteristics'
        ])
            ->where('vendor_profile_id', $vendor->id)
            ->findOrFail($id);

        $categories = Category::where('type', 'producto')->get();

        return view('vendor.products.edit', compact(
            'product',
            'categories'
        ));
    }

    // ACTUALIZAR PRODUCTO E IMÁGENES
    public function update(Request $request, $id)
    {
        $vendor = VendorProfile::where('user_id', Auth::id())
            ->firstOrFail();

        // Verificar que el producto pertenezca al proveedor
        $product = Product::where('vendor_profile_id', $vendor->id)
            ->findOrFail($id);

        // Validaciones
        $request->validate([
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',

            'main_image' => 'nullable|image|max:5120',

            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'image|max:5120',

            'delete_images' => 'nullable|array',
            'delete_images.*' => 'integer',

            'remove_main_image' => 'nullable|boolean',

            'characteristics' => 'nullable|array',
            'characteristics.*' => 'nullable|string|max:255',
        ]);

        /*
         * IMAGEN PRINCIPAL
         *
         * Si se selecciona una imagen nueva,
         * esta reemplaza a la anterior.
         *
         * Si no se selecciona una nueva y se marca
         * eliminar, se elimina la imagen actual.
         */

        if ($request->hasFile('main_image')) {

            if ($product->main_image) {
                Storage::disk('public')->delete($product->main_image);
            }

            $product->main_image = $request->file('main_image')
                ->store('products', 'public');

        } elseif ($request->boolean('remove_main_image')) {

            if ($product->main_image) {
                Storage::disk('public')->delete($product->main_image);
            }

            $product->main_image = null;
        }

        // Actualizar información del producto
        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'main_image' => $product->main_image,
        ]);

        /*
         * ELIMINAR IMÁGENES DE LA GALERÍA
         *
         * Solo permite eliminar imágenes que
         * pertenezcan al producto actual.
         */

        if ($request->filled('delete_images')) {

            foreach ($request->delete_images as $imageId) {

                $image = $product->images()
                    ->where('id', $imageId)
                    ->first();

                if ($image) {

                    Storage::disk('public')
                        ->delete($image->image_path);

                    $image->delete();
                }
            }
        }

        /*
         * AGREGAR NUEVAS IMÁGENES
         *
         * Las imágenes anteriores se conservan,
         * excepto las que se marcaron para eliminar.
         */

        if ($request->hasFile('gallery_images')) {

            foreach ($request->file('gallery_images') as $file) {

                $path = $file->store('products', 'public');

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                ]);
            }
        }

        // ACTUALIZAR CARACTERÍSTICAS
        if ($request->has('characteristics')) {

            $product->characteristics()->delete();

            foreach ($request->characteristics as $text) {

                if (!empty(trim($text))) {

                    ProductCharacteristic::create([
                        'product_id' => $product->id,
                        'spec_text' => trim($text),
                    ]);
                }
            }
        }

        return redirect()->route('vendor.dashboard')
            ->with('success', 'Producto actualizado correctamente.');
    }

    // ELIMINAR PRODUCTO
    public function destroy($id)
    {
        $vendor = VendorProfile::where('user_id', Auth::id())
            ->firstOrFail();

        $product = Product::with('images')
            ->where('vendor_profile_id', $vendor->id)
            ->findOrFail($id);

        // Eliminar imagen principal
        if ($product->main_image) {
            Storage::disk('public')->delete($product->main_image);
        }

        // Eliminar imágenes secundarias
        foreach ($product->images as $image) {

            Storage::disk('public')->delete($image->image_path);

            $image->delete();
        }

        $product->delete();

        return back()->with(
            'success',
            'Producto eliminado correctamente.'
        );
    }
}