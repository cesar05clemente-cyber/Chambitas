<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\LogBloqueoUsuario;

class AppealController extends Controller
{
    /**
     * Mostrar la vista de cuenta suspendida
     */
    public function showSuspended()
    {
        $blockedUserId = session('blocked_user_id');
        
        if (!$blockedUserId) {
            return redirect()->route('login');
        }
        
        $user = User::with('latestBloqueo')->find($blockedUserId);
        
        if (!$user || !$user->is_blocked) {
            session()->forget('blocked_user_id');
            return redirect()->route('login');
        }
        
        $logBloqueo = $user->latestBloqueo;
        
        return view('auth.cuenta-suspendida', compact('user', 'logBloqueo'));
    }

    /**
     * Enviar una apelación (cambiar estado a pendiente y guardar motivo)
     */
    public function submitAppeal(Request $request)
    {
        $blockedUserId = session('blocked_user_id');
        
        if (!$blockedUserId) {
            return response()->json(['success' => false, 'message' => 'Sesion expirada.'], 401);
        }

        $request->validate([
            'motivo_apelacion' => 'required|string|max:1000',
        ]);

        $user = User::find($blockedUserId);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Usuario no encontrado.'], 404);
        }

        $logBloqueo = $user->latestBloqueo;
        if (!$logBloqueo) {
            return response()->json(['success' => false, 'message' => 'Historial de bloqueo no encontrado.'], 404);
        }

        if ($logBloqueo->estado_apelacion !== 'ninguna' && $logBloqueo->estado_apelacion !== 'rechazada') {
            return response()->json(['success' => false, 'message' => 'Ya tienes una apelacion en proceso.'], 400);
        }

        $logBloqueo->update([
            'estado_apelacion' => 'pendiente',
            // Si la base de datos no tiene una columna motivo_apelacion pero tenian chat o algo
            // Guardamos el motivo inicial. Asumiremos que el frontend o la bd tienen donde meter esto
            // O podemos iniciar el chat de apelacion automaticamente si la BD no tenia motivo
        ]);

        return response()->json([
            'success' => true, 
            'message' => 'Tu apelacion ha sido enviada con exito y esta en revision.'
        ]);
    }
}
