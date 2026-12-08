<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\VendorProfile;

class VendorOrderController extends Controller
{
    // Obtener el perfil del proveedor autenticado
    private function getVendor()
    {
        return VendorProfile::where('user_id', Auth::id())
            ->firstOrFail();
    }

    // Mostrar todos los pedidos del proveedor
    public function index(Request $request)
{
    $vendor = $this->getVendor();

    // Consulta inicial: pedidos del proveedor autenticado
    $query = Order::with(['user', 'items.product'])
        ->where('vendor_profile_id', $vendor->id);

    // Aplicar filtro según el banner seleccionado
    $status = $request->query('status');

    switch ($status) {
        case 'pendiente':
            $query->where('status', 'pendiente');
            break;

        case 'en_preparacion':
            $query->whereIn('status', [
                'confirmado',
                'en_preparacion',
                'en_ruta',
                'listo_recoger',
            ]);
            break;

        case 'entregado':
            $query->where('status', 'entregado');
            break;
    }

    $orders = $query
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('vendor.orders.index', compact('orders'));
}

    // Mostrar los detalles de un pedido
    public function show($id)
    {
        $vendor = $this->getVendor();

        $order = Order::with(['user', 'items.product'])
            ->where('vendor_profile_id', $vendor->id)
            ->findOrFail($id);

        return view('vendor.orders.show', compact('order'));
    }

    // Actualizar el estado del pedido
    public function updateStatus(Request $request, $id)
    {
        $vendor = $this->getVendor();

        $order = Order::where('vendor_profile_id', $vendor->id)
            ->findOrFail($id);

        $request->validate([
            'status' => 'required|in:confirmado,en_preparacion,en_ruta,listo_recoger,entregado,cancelado',
        ]);

        $transitions = [
            'pendiente' => ['confirmado', 'cancelado'],
            'confirmado' => ['en_preparacion', 'cancelado'],
            'en_preparacion' => [
                $order->delivery_type === 'domicilio'
                    ? 'en_ruta'
                    : 'listo_recoger'
            ],
            'en_ruta' => ['entregado'],
            'listo_recoger' => ['entregado'],
        ];

        $allowed = $transitions[$order->status] ?? [];

        if (!in_array($request->status, $allowed)) {
            return back()->with('error', 'No puedes realizar ese cambio de estado.');
        }

        $order->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Estado del pedido actualizado correctamente.');
    }
}