<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ApelacionMensaje;
use App\Models\LogBloqueoUsuario;
use Illuminate\Support\Facades\Auth;

class ApelacionChatController extends Controller
{
    private function validateAccess(Request $request, $id_bloqueo, &$userResponse)
    {
        $bloqueo = LogBloqueoUsuario::find($id_bloqueo);
        if (!$bloqueo) {
            return response()->json(['success' => false, 'message' => 'Bloqueo no encontrado.'], 404);
        }

        // Si es ruta de admin, validar Auth
        if ($request->is('admin/*')) {
            if (!Auth::check() || Auth::user()->id_rol != 1) {
                return response()->json(['success' => false, 'message' => 'No autorizado.'], 403);
            }
            $userResponse = Auth::user();
            return $bloqueo;
        }

        // Si es ruta de usuario, validar sesion
        $blockedUserId = session('blocked_user_id');
        if (!$blockedUserId || $bloqueo->id_usuario != $blockedUserId) {
            return response()->json(['success' => false, 'message' => 'No autorizado para ver esta apelación.'], 403);
        }
        $userResponse = \App\Models\User::find($blockedUserId);
        return $bloqueo;
    }

    public function getMessages(Request $request, $id_bloqueo)
    {
        $user = null;
        $bloqueo = $this->validateAccess($request, $id_bloqueo, $user);
        
        if ($bloqueo instanceof \Illuminate\Http\JsonResponse) {
            return $bloqueo;
        }

        $messages = ApelacionMensaje::with('remitente:id_usuario,nombre_completo,avatar')
            ->where('id_bloqueo', $id_bloqueo)
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'messages' => $messages,
            'current_user_id' => $user->id_usuario,
            'estado_apelacion' => $bloqueo->estado_apelacion
        ]);
    }

    public function sendMessage(Request $request, $id_bloqueo)
    {
        $user = null;
        $bloqueo = $this->validateAccess($request, $id_bloqueo, $user);

        if ($bloqueo instanceof \Illuminate\Http\JsonResponse) {
            return $bloqueo;
        }

        if ($bloqueo->estado_apelacion == 'aprobada' || $bloqueo->estado_apelacion == 'rechazada') {
            return response()->json(['success' => false, 'message' => 'Esta apelación ya fue resuelta y el chat está cerrado.'], 403);
        }

        $request->validate([
            'cuerpo_mensaje' => 'required|string|max:2000'
        ]);

        $isAdmin = $request->is('admin/*');

        $mensaje = ApelacionMensaje::create([
            'id_bloqueo' => $bloqueo->id,
            'id_remitente' => $user->id_usuario,
            'cuerpo_mensaje' => $request->cuerpo_mensaje,
            'is_admin' => $isAdmin
        ]);

        return response()->json([
            'success' => true,
            'message' => $mensaje->load('remitente:id_usuario,nombre_completo,avatar')
        ]);
    }
}
