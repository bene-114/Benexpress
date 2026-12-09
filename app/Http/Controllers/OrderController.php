<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use App\Models\CartItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class OrderController extends Controller
{
    // Mostrar la vista de compras del usuario autenticado (Ventana 10)
    public function index()
    {
        $orders = Order::with(['items.product', 'vendor'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders.index', compact('orders'));
    }

    // Pantalla de Compra Directa (Ventanas 7 y 8)
   public function checkout(Request $request, $productId)
{
    $product = Product::with('vendor')->findOrFail($productId);

    $quantity = max(1, (int) $request->query('quantity', 1));

    $cartItemId = $request->query('cart_item_id');

    // Comprobar que el artículo realmente pertenece al usuario
    if ($cartItemId) {
        $cartItem = \App\Models\CartItem::where('id', $cartItemId)
            ->where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->firstOrFail();
    }

    return view('orders.checkout', compact(
        'product',
        'quantity',
        'cartItemId'
    ));
}

    // Procesar la compra, descontar stock y guardar pedido
   public function store(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'quantity' => 'required|integer|min:1',
        'delivery_type' => 'required|in:recoleccion,domicilio',
        'payment_method' => 'required|in:efectivo,transferencia',
        'delivery_address' => 'required_if:delivery_type,domicilio|nullable|string|max:255',
        'delivery_reference' => 'nullable|string|max:255',
        'delivery_phone' => 'required_if:delivery_type,domicilio|nullable|string|max:20',
        'cart_item_id' => 'nullable|integer',
    ]);

    $quantity = (int) $request->quantity;
    $userId = Auth::id();

    $order = DB::transaction(function () use ($request, $quantity, $userId) {

        // Buscar y bloquear el producto durante la compra
        $product = Product::whereKey($request->product_id)
            ->lockForUpdate()
            ->firstOrFail();

        // Verificar inventario
        if ($product->stock < $quantity) {
            throw ValidationException::withMessages([
                'quantity' => 'No hay suficiente inventario disponible. Stock actual: ' . $product->stock
            ]);
        }

        // Si la compra viene del carrito, comprobar su propietario
        $cartItem = null;

        if ($request->filled('cart_item_id')) {

            $cartItem = CartItem::where('id', $request->cart_item_id)
                ->where('user_id', $userId)
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            if (!$cartItem) {
                throw ValidationException::withMessages([
                    'cart_item_id' => 'El artículo ya no está disponible en tu carrito. Actualiza la página e inténtalo nuevamente.'
                ]);
            }
        }

        $subtotal = $product->price * $quantity;

        $deliveryCost = $request->delivery_type === 'domicilio'
            ? 100.00
            : 0.00;

        $total = $subtotal + $deliveryCost;

        $orderCode = 'BP-' . date('Ymd') . '-' . rand(1000, 9999);

        // Crear pedido
        $order = Order::create([
            'order_code' => $orderCode,
            'user_id' => $userId,
            'vendor_profile_id' => $product->vendor_profile_id,
            'delivery_type' => $request->delivery_type,
            'delivery_address' => $request->delivery_address,
            'delivery_reference' => $request->delivery_reference,
            'delivery_phone' => $request->delivery_phone,
            'delivery_cost' => $deliveryCost,
            'subtotal' => $subtotal,
            'total' => $total,
            'payment_method' => $request->payment_method,
            'status' => 'pendiente',
            'notes' => $request->notes,
        ]);

        // Guardar artículo del pedido
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => $quantity,
            'unit_price' => $product->price,
            'subtotal' => $subtotal,
        ]);

        // Descontar inventario
        $product->decrement('stock', $quantity);

        // ELIMINAR DEL CARRITO SOLO DESPUÉS DE GUARDAR EL PEDIDO
        if ($cartItem) {
            $cartItem->delete();
        }

        return $order;
    });

    return redirect()->route('orders.index')
        ->with(
            'success',
            '¡Compra realizada con éxito! Tu pedido es ' . $order->order_code
        );
}
}