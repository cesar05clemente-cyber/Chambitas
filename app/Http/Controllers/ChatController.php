<?php

namespace App\Http\Controllers;

use App\Models\CanalChat;
use App\Models\LogMensajeria;
use App\Modules\ServicesAndProposals\Models\SolicitudServicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    /**
     * Muestra la lista de chats activos.
     * Corregido: Los orWhere ahora están agrupados correctamente para evitar
     * que se filtren chats de otros usuarios.
     */
    public function index()
    {
        $userId = Auth::id();
        
        $chats = CanalChat::whereHas('solicitud', function ($query) use ($userId) {
            // ✅ FIX: Agrupamos todas las condiciones OR dentro de un closure
            // para que el SQL genere paréntesis y no contamine la query global
            $query->where(function($q) use ($userId) {
                // 1. El usuario es el cliente de la solicitud
                $q->where('id_cliente_usuario', $userId)
                // 2. O el usuario es el técnico ya asignado oficialmente
                ->orWhere('id_tecnico_usuario', $userId)
                // 3. O el usuario tiene una propuesta enviada para esa solicitud
                ->orWhereHas('propuestas', function($q2) use ($userId) {
                    $q2->where('id_tecnico_usuario', $userId);
                });
            });
        })
        ->with([
            'solicitud.cliente', 
            'solicitud.tecnico', 
            // Cargamos el último mensaje y su remitente para el nombre dinámico
            'mensajes' => function($q) {
                $q->latest('timestamp_envio')->with('remitente')->take(1);
            }
        ])
        ->get()
        ->sortByDesc(function($chat) {
            return $chat->mensajes->first()->timestamp_envio ?? $chat->fecha_creacion;
        });

        return view('chat.index', compact('chats'));
    }

    /**
     * Inicia un chat o redirige al existente.
     * Crea una propuesta automática si el Chambeador inicia el chat.
     */
    public function iniciarChat($idSolicitud)
    {
        $solicitud = SolicitudServicio::findOrFail($idSolicitud);
        $userId = Auth::id();
        $userRole = Auth::user()->id_rol;

        $hasProposal = \App\Modules\ServicesAndProposals\Models\PropuestaCotizacion::where('id_solicitud', $idSolicitud)
            ->where('id_tecnico_usuario', $userId)
            ->exists();

        // Si es Chambeador (Rol 2) y no tiene propuesta, creamos una para permitir el chat
        if (!$hasProposal && $userRole == 2 && $solicitud->id_cliente_usuario != $userId) {
            \App\Modules\ServicesAndProposals\Models\PropuestaCotizacion::create([
                'id_solicitud' => $idSolicitud,
                'id_tecnico_usuario' => $userId,
                'monto_presupuestado' => 0, 
                'id_estatus_propuesta' => 1, 
                'comentario_propuesta' => 'Iniciando chat de negociación'
            ]);
            $hasProposal = true;
        }

        // Verificación de seguridad para acceder al canal
        if ($solicitud->id_cliente_usuario != $userId && $solicitud->id_tecnico_usuario != $userId && !$hasProposal) {
            abort(403, 'No tienes permiso para acceder a este chat.');
        }

        $canal = CanalChat::firstOrCreate(['id_solicitud' => $idSolicitud]);

        $currentRouteName = request()->route()->getName();
        $prefix = str_contains($currentRouteName, 'chambeador.') ? 'chambeador.chat.' : 'cliente.chat.';

        return redirect()->route($prefix . 'show', $canal->id_canal);
    }

    /**
     * Muestra la ventana de chat y marca mensajes como leídos.
     */
    public function show($idCanal)
    {
        $canal = CanalChat::with(['solicitud', 'mensajes.remitente'])->findOrFail($idCanal);
        $solicitud = $canal->solicitud;
        $userId = Auth::id();
        
        $hasProposal = \App\Modules\ServicesAndProposals\Models\PropuestaCotizacion::where('id_solicitud', $solicitud->id_solicitud)
            ->where('id_tecnico_usuario', $userId)
            ->exists();

        if ($solicitud->id_cliente_usuario != $userId && $solicitud->id_tecnico_usuario != $userId && !$hasProposal) {
            abort(403, 'No tienes permiso para ver este chat.');
        }

        // Marcar como leído lo que no es nuestro
        LogMensajeria::where('id_canal', $idCanal)
            ->where('id_remitente_usuario', '!=', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('chat.show', compact('canal'));
    }

    /**
     * API: Envía un mensaje nuevo vía AJAX.
     */
    public function sendMessage(Request $request, $idCanal)
    {
        $request->validate(['mensaje' => 'required|string|max:1000']);

        $canal = CanalChat::findOrFail($idCanal);
        $solicitud = $canal->solicitud;
        $userId = Auth::id();
        
        $hasProposal = \App\Modules\ServicesAndProposals\Models\PropuestaCotizacion::where('id_solicitud', $solicitud->id_solicitud)
            ->where('id_tecnico_usuario', $userId)
            ->exists();

        if ($solicitud->id_cliente_usuario != $userId && $solicitud->id_tecnico_usuario != $userId && !$hasProposal) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $mensaje = LogMensajeria::create([
            'id_canal' => $idCanal,
            'id_remitente_usuario' => $userId,
            'cuerpo_mensaje' => $request->mensaje,
            'timestamp_envio' => now(),
        ]);

        $mensaje->load('remitente');

        return response()->json(['status' => 'success', 'message' => $mensaje]);
    }

    /**
     * API: Polling de mensajes nuevos.
     */
    public function fetchMessages(Request $request, $idCanal)
    {
        $lastId = $request->query('last_id', 0);
        $userId = Auth::id();
        
        $mensajes = LogMensajeria::where('id_canal', $idCanal)
            ->where('id_mensaje', '>', $lastId)
            ->with('remitente')
            ->orderBy('timestamp_envio', 'asc')
            ->get();

        LogMensajeria::where('id_canal', $idCanal)
            ->where('id_mensaje', '>', $lastId)
            ->where('id_remitente_usuario', '!=', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $readMessagesByOther = LogMensajeria::where('id_canal', $idCanal)
            ->where('id_remitente_usuario', $userId)
            ->where('is_read', true)
            ->pluck('id_mensaje');

        return response()->json([
            'mensajes' => $mensajes,
            'read_messages' => $readMessagesByOther
        ]);
    }
}