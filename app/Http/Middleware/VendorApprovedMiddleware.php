<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VendorApprovedMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $vendor = Auth::user()->vendorProfile;

        // Comprobar que exista el perfil y esté aprobado.
        if (!$vendor || $vendor->status !== 'aprobado') {

            if (!$vendor) {
                $message = 'No tienes un perfil de proveedor registrado.';
            } elseif ($vendor->status === 'pendiente') {
                $message = 'Tu solicitud de proveedor está pendiente de aprobación por el administrador.';
            } else {
                $message = 'Tu solicitud de proveedor no ha sido aprobada. Contacta con el administrador.';
            }

            return redirect()->route('home')->with('error', $message);
        }

        return $next($request);
    }
}