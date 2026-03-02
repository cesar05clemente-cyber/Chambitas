<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnsureRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // 1 = Admin, 2 = Chambeador, 3 = Cliente
        $roleId = match($role) {
            'admin' => 1,
            'chambeador' => 2,
            'cliente' => 3,
            default => 0
        };

        if ($user->id_rol != $roleId) {
            
            // Lógica Dual Core / Jerarquía
            // Admin (1) puede acceder a todo.
            // Chambeador (2) PUEDE acceder a rutas de Cliente (3).
            
            if ($user->id_rol == 1) {
                return $next($request);
            }

            if ($user->id_rol == 2 && $roleId == 3) {
                 return $next($request);
            }

            // Redirect to appropriate dashboard based on ACTUAL role
            if ($user->id_rol == 2) {
                return redirect()->route('chambeador.dashboard');
            } elseif ($user->id_rol == 3) {
                return redirect()->route('cliente.mis-solicitudes');
            } else {
                return redirect()->route('welcome');
            }
        }

        return $next($request);
    }
}
