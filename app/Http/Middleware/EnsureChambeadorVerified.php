<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureChambeadorVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->id_rol == 2) { // Chambeador
            $verification = $user->kycVerification;

            // If no verification record or status not approved (2)
            if (!$verification || $verification->id_estatus_validacion != 2) {
                return redirect()->route('verification.pending');
            }
        }

        return $next($request);
    }
}
