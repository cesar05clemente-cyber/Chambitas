<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckIfBlocked
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (\Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Auth::user()->is_blocked) {
            $user = \Illuminate\Support\Facades\Auth::user();
            
            // Si ya estamos en la ruta de cuenta suspendida o sus derivadas, permitimos el paso
            if ($request->routeIs('cuenta.suspendida*') || $request->routeIs('logout')) {
                return $next($request);
            }

            // En lugar de cerrar sesión completamente, redirigimos a la vista de suspensión
            session(['blocked_user_id' => $user->id_usuario]);
            return redirect()->route('cuenta.suspendida');
        }
        
        return $next($request);
    }
}
