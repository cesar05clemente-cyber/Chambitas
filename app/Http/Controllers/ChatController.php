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
     * Muestra la lista de chats activos del usuario.
     * Optimizada para identificar al remitente real.
     */
    public function index()
    {
        $userId = Auth::id();
        
        $chats = CanalChat::whereHas('solicitud', function ($query) use ($userId) {
            $query->where('id_cliente_usuario', $userId)
                  ->orWhere('id_tecnico_usuario', $userId);
        })
        ->with([
            'solicitud.cliente', 
            'solicitud.tecnico', 
            // Cargamos el último mensaje con su remitente para la lista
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
     * Mantiene tu lógica de creación automática de propuestas.
     */
    public function iniciarChat($idSolicitud)
    {
        $solicitud = SolicitudServicio::findOrFail($idSolicitud);
        $userId = Auth::id();
        $userRole = Auth::user()->id_rol;

        $hasProposal = \App\Modules\ServicesAndProposals\Models\PropuestaCotizacion::where('id_solicitud', $idSolicitud)
            ->where('id_tecnico_usuario', $userId)
            ->exists();

        // Lógica para Chambeadores (Rol 2) sin propuesta previa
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

        if ($solicitud->id_cliente_usuario != $userId && $solicitud->id_tecnico_usuario != $userId && !$hasProposal) {
            abort(403, 'No tienes permiso para acceder a este chat.');
        }

        $canal = CanalChat::firstOrCreate(['id_solicitud' => $idSolicitud]);

        $currentRouteName = request()->route()->getName();
        $prefix = str_contains($currentRouteName, 'chambeador.') ? 'chambeador.chat.' : 'cliente.chat.';

        return redirect()->route($prefix . 'show', $canal->id_canal);
    }

    /**
     * Muestra la ventana de chat específica y marca como leído.
     */
    public function show($idCanal)
    {
        $canal = CanalChat::with(['solicitud', 'mensajes.remitente'])->findOrFail($idCanal);
        $solicitud = $canal->solicitud;
        
        $hasProposal = \App\Modules\ServicesAndProposals\Models\PropuestaCotizacion::where('id_solicitud', $solicitud->id_solicitud)
            ->where('id_tecnico_usuario', Auth::id())
            ->exists();

        if ($solicitud->id_cliente_usuario != Auth::id() && $solicitud->id_tecnico_usuario != Auth::id() && !$hasProposal) {
            abort(403, 'No tienes permiso para ver este chat.');
        }

        // Marcar mensajes ajenos como leídos
        LogMensajeria::where('id_canal', $idCanal)
            ->where('id_remitente_usuario', '!=', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('chat.show', compact('canal'));
    }

    /**
     * API: Envía un mensaje nuevo (AJAX).
     */
    public function sendMessage(Request $request, $idCanal)
    {
        $request->validate(['mensaje' => 'required|string|max:1000']);

        $canal = CanalChat::findOrFail($idCanal);
        $solicitud = $canal->solicitud;
        
        $hasProposal = \App\Modules\ServicesAndProposals\Models\PropuestaCotizacion::where('id_solicitud', $solicitud->id_solicitud)
            ->where('id_tecnico_usuario', Auth::id())
            ->exists();

        if ($solicitud->id_cliente_usuario != Auth::id() && $solicitud->id_tecnico_usuario != Auth::id() && !$hasProposal) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $mensaje = LogMensajeria::create([
            'id_canal' => $idCanal,
            'id_remitente_usuario' => Auth::id(),
            'cuerpo_mensaje' => $request->mensaje,
            'timestamp_envio' => now(),
        ]);

        $mensaje->load('remitente');

        return response()->json(['status' => 'success', 'message' => $mensaje]);
    }

    /**
     * API: Obtiene mensajes nuevos (Polling).
     */
    public function fetchMessages(Request $request, $idCanal)
    {
        $lastId = $request->query('last_id', 0);
        
        $mensajes = LogMensajeria::where('id_canal', $idCanal)
            ->where('id_mensaje', '>', $lastId)
            ->with('remitente')
            ->orderBy('timestamp_envio', 'asc')
            ->get();

        LogMensajeria::where('id_canal', $idCanal)
            ->where('id_mensaje', '>', $lastId)
            ->where('id_remitente_usuario', '!=', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $readMessagesByOther = LogMensajeria::where('id_canal', $idCanal)
            ->where('id_remitente_usuario', Auth::id())
            ->where('is_read', true)
            ->pluck('id_mensaje');

        return response()->json([
            'mensajes' => $mensajes,
            'read_messages' => $readMessagesByOther
        ]);
    }
}