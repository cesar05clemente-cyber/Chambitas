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
            $roleId = $user->id_rol;
            $motivo = $user->motivo_bloqueo;
            
            \Illuminate\Support\Facades\Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $route = $roleId == 3 ? 'login.cliente' : 'login.chambeador';
            $motivoTexto = $motivo ? " Motivo: $motivo." : "";

            return redirect()->route($route)->withErrors([
                'email' => "Tu cuenta ha sido bloqueada.$motivoTexto Por favor, contacta a soporte para más información."
            ]);
        }
        
        return $next($request);
    }
}
