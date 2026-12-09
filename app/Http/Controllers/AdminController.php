<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\VendorProfile;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    // Panel principal del administrador
    public function index()
    {
        // INDICADORES GENERALES
        $totalUsers = User::count();

        $totalVendors = VendorProfile::where('status', 'aprobado')
            ->count();

        $pendingVendors = VendorProfile::where('status', 'pendiente')
            ->with('user')
            ->latest()
            ->get();

        $totalProducts = Product::count();

        $totalOrders = Order::count();

        // CATEGORÍAS
        $categories = Category::latest()->get();

        // PEDIDOS RECIENTES
        $recentOrders = Order::with(['user', 'vendor'])
            ->latest()
            ->take(5)
            ->get();

        // VENTAS DE LOS ÚLTIMOS 7 DÍAS
        $salesStart = now()->subDays(6)->startOfDay();

        $salesByDay = Order::select(
                DB::raw('DATE(created_at) as sale_date'),
                DB::raw('SUM(total) as total_sales')
            )
            ->where('status', 'entregado')
            ->where('created_at', '>=', $salesStart)
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('sale_date')
            ->get()
            ->keyBy('sale_date');

        $salesLabels = [];
        $salesValues = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();

            $salesLabels[] = now()
                ->subDays($i)
                ->format('d/m');

            $salesValues[] = (float) (
                $salesByDay[$date]->total_sales ?? 0
            );
        }

        // PRODUCTOS MÁS VENDIDOS
        $topProducts = OrderItem::select(
                'products.id',
                'products.name',
                'products.main_image',
                DB::raw('SUM(order_items.quantity) as units_sold'),
                DB::raw('SUM(order_items.subtotal) as revenue')
            )
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'entregado')
            ->groupBy(
                'products.id',
                'products.name',
                'products.main_image'
            )
            ->orderByDesc('units_sold')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalVendors',
            'pendingVendors',
            'totalProducts',
            'totalOrders',
            'categories',
            'recentOrders',
            'salesLabels',
            'salesValues',
            'topProducts'
        ));
    }

    // Crear categoría
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')
                    ->where(fn ($query) => $query->where('type', $request->type)),
            ],
            'type' => 'required|in:producto,tienda',
        ]);

        Category::create([
            'name' => $request->name,
            'type' => $request->type,
        ]);

        return back()->with('success',
            'Categoría creada correctamente.');
    }

    // Eliminar categoría
    public function destroyCategory($id)
    {
        $category = Category::findOrFail($id);

        if (
            $category->vendorProfiles()->exists() ||
            $category->products()->exists()
        ) {
            return back()->with('error',
                'No puedes eliminar esta categoría porque está siendo utilizada por una tienda o producto.');
        }

        $category->delete();

        return back()->with('success',
            'Categoría eliminada correctamente.');
    }

    // Aprobar o rechazar proveedores
    public function updateVendorStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:aprobado,rechazado',
        ]);

        $vendor = VendorProfile::findOrFail($id);

        $vendor->update([
            'status' => $request->status
        ]);

        return back()->with(
            'success',
            "Estado del proveedor de '{$vendor->store_name}' actualizado a " .
            strtoupper($request->status) . "."
        );
    }

    // Mostrar usuarios registrados
public function users(Request $request)
{
    $search = $request->input('search');
    $role = $request->input('role');

    $users = User::query()
        ->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        })
        ->when(in_array($role, ['cliente', 'proveedor', 'admin']), function ($query) use ($role) {
            $query->where('role', $role);
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        $pendingVendors = VendorProfile::with('user')
        ->where('status','pendiente')
        ->latest()
        ->get();
    
        return view('admin.users', compact('users', 'search', 'role','pendingVendors'));
}

// Actualizar el rol de un usuario
public function updateUserRole(Request $request, $id)
{
    $request->validate([
        'role' => 'required|in:cliente,proveedor,admin',
    ]);

    $user = User::findOrFail($id);

    // Evitar cambiar el rol de una cuenta que tiene una solicitud
    // de proveedor pendiente sin revisar primero su solicitud.
    if (
        $request->role === 'cliente' &&
        $user->vendorProfile &&
        $user->vendorProfile->status === 'pendiente'
    ) {
        return back()->with('error',
            'Primero debes aprobar o rechazar la solicitud de proveedor.');
    }

    $user->update([
        'role' => $request->role,
    ]);

    return back()->with('success', 'Rol del usuario actualizado correctamente.');
}


// Aprobar o rechazar solicitud de proveedor
public function reviewVendorRequest(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:aprobado,rechazado',
    ]);

    $vendor = VendorProfile::findOrFail($id);

    $vendor->update([
        'status' => $request->status,
    ]);

    // Mantener el rol de proveedor al aprobar o rechazar.
    $vendor->user->update([
        'role' => 'proveedor',
    ]);

    $message = $request->status === 'aprobado'
        ? 'Solicitud de proveedor aprobada correctamente.'
        : 'Solicitud de proveedor rechazada.';

    return back()->with('success', $message);
}


// Eliminar usuario
public function destroyUser($id)
{
    $user = User::with('vendorProfile')->findOrFail($id);

    // No permitir eliminar usuarios que tengan pedidos.
    if ($user->orders()->exists()) {
        return back()->with('error',
            'No se puede eliminar este usuario porque tiene pedidos registrados.');
    }

    // Si tiene perfil de proveedor, comprobar sus productos y pedidos.
    if ($user->vendorProfile) {
        $vendor = $user->vendorProfile;

        if ($vendor->products()->exists() || $vendor->orders()->exists()) {
            return back()->with('error',
                'No se puede eliminar este usuario porque su negocio tiene productos o pedidos registrados.');
        }

        $vendor->delete();
    }

    $user->delete();

    return redirect()->route('admin.users')
        ->with('success', 'Usuario eliminado correctamente.');
}

// Gestión de proveedores
public function vendors(Request $request)
{
    $search = $request->input('search');
    $status = $request->input('status');

    $vendors = VendorProfile::with(['user', 'category'])
        ->withCount(['products', 'orders'])
        ->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('store_name', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        })
        ->when(
            in_array($status, ['pendiente', 'aprobado', 'rechazado']),
            function ($query) use ($status) {
                $query->where('status', $status);
            }
        )
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('admin.vendors', compact(
        'vendors',
        'search',
        'status'
    ));
}

// Gestión de productos
public function products(Request $request)
{
    $search = $request->input('search');
    $category = $request->input('category');

    $products = Product::with(['vendor.user', 'category'])
        ->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('vendor', function ($vendorQuery) use ($search) {
                      $vendorQuery->where('store_name', 'like', "%{$search}%");
                  });
            });
        })
        ->when($category, function ($query) use ($category) {
            $query->where('category_id', $category);
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

    $categories = Category::where('type', 'producto')
        ->orderBy('name')
        ->get();

    return view('admin.products', compact(
        'products',
        'categories',
        'search',
        'category'
    ));
}

// Gestión de categorías
public function categories()
{
    $storeCategories = Category::withCount('vendorProfiles')
        ->where('type', 'tienda')
        ->orderBy('name')
        ->get();

    $productCategories = Category::withCount('products')
        ->where('type', 'producto')
        ->orderBy('name')
        ->get();

    return view('admin.categories', compact(
        'storeCategories',
        'productCategories'
    ));
}

public function updateCategory(Request $request, $id)
{
    $category = Category::findOrFail($id);

    $request->validate([
        'name' => [
            'required',
            'string',
            'max:100',
            Rule::unique('categories', 'name')
                ->where(fn ($query) => $query->where('type', $request->type))
                ->ignore($category->id),
        ],
        'type' => 'required|in:tienda,producto',
    ]);

    // Evitar cambiar el tipo si ya está siendo utilizada.
    if (
        $request->type !== $category->type &&
        ($category->vendorProfiles()->exists() || $category->products()->exists())
    ) {
        return back()->with('error',
            'No puedes cambiar el tipo de una categoría que ya está en uso.');
    }

    $category->update([
        'name' => $request->name,
        'type' => $request->type,
    ]);

    return back()->with('success',
        'Categoría actualizada correctamente.');
}

// Gestión de ventas
public function sales(Request $request)
{
    $request->validate([
        'start_date' => 'nullable|date',
        'end_date' => 'nullable|date|after_or_equal:start_date',
    ]);

    // Periodo seleccionado; por defecto, el mes actual.
    $startDate = $request->filled('start_date')
        ? \Carbon\Carbon::parse($request->start_date)
        : now()->startOfMonth();

    $endDate = $request->filled('end_date')
        ? \Carbon\Carbon::parse($request->end_date)
        : now();

    $start = $startDate->copy()->startOfDay();
    $end = $endDate->copy()->endOfDay();

    // Solo se consideran pedidos entregados.
    $salesQuery = Order::where('status', 'entregado')
        ->whereBetween('created_at', [$start, $end]);

    // Indicadores.
    $totalSales = (clone $salesQuery)->sum('subtotal');
    $totalCollected = (clone $salesQuery)->sum('total');
    $totalOrders = (clone $salesQuery)->count();

    $averageTicket = $totalOrders > 0
        ? $totalCollected / $totalOrders
        : 0;

    // Ventas agrupadas por día.
    $salesByDay = (clone $salesQuery)
        ->selectRaw('DATE(created_at) as sale_date, SUM(subtotal) as total_sales')
        ->groupByRaw('DATE(created_at)')
        ->orderBy('sale_date')
        ->get();

    $salesLabels = $salesByDay->map(function ($sale) {
        return \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y');
    })->values();

    $salesValues = $salesByDay->map(function ($sale) {
        return (float) $sale->total_sales;
    })->values();

    // Historial de ventas.
    $orders = (clone $salesQuery)
        ->with(['user', 'vendor'])
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('admin.sales', compact(
        'totalSales',
        'totalCollected',
        'totalOrders',
        'averageTicket',
        'salesLabels',
        'salesValues',
        'orders',
        'startDate',
        'endDate'
    ));
}
}