<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckMaintenanceMode
{
    public function handle(Request $request, Closure $next)
    {
        try {
            $maintenance = DB::table('configuraciones_sistema')
                ->where('clave', 'maintenance_mode')
                ->value('valor');

            // Si está en mantenimiento y el usuario NO es admin (rol 1), bloqueamos
            if ($maintenance === '1') {
                $user = Auth::user();
                if (!$user || $user->id_rol != 1) {
                    return response()->view('errors.maintenance', [], 503);
                }
            }
        } catch (\Exception $e) {
            // Si la tabla no existe aún, dejamos pasar sin error
        }

        return $next($request);
    }
}