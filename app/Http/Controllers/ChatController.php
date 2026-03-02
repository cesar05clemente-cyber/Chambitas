<?php

namespace App\Http\Controllers;

use App\Models\CanalChat;
use App\Models\LogMensajeria;
use App\Modules\ServicesAndProposals\Models\SolicitudServicio;
use App\Modules\ServicesAndProposals\Models\PropuestaCotizacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    /**
     * Muestra la lista de chats activos.
     */
    public function index()
    {
        $userId = Auth::id();
        
        $chats = CanalChat::whereHas('solicitud', function ($query) use ($userId) {
            $query->where(function($q) use ($userId) {
                $q->where('id_cliente_usuario', $userId)
                  ->orWhere('id_tecnico_usuario', $userId)
                  ->orWhereHas('propuestas', function($q2) use ($userId) {
                      $q2->where('id_tecnico_usuario', $userId)
                         ->whereIn('id_estatus_propuesta', [1, 2, 4, 5]); // ✅ FIX: Solo propuestas reales y vigentes
                  });
            });
        })
        ->with([
            'solicitud.cliente', 
            'solicitud.tecnico', 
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
     * 
     * SEGURIDAD CORREGIDA: 
     * - Ya NO se crean propuestas automáticas.
     * - Un Chambeador solo puede iniciar chat si YA envió una propuesta real y vigente.
     * - Un Cliente solo puede iniciar chat en sus propias solicitudes.
     */
    public function iniciarChat($idSolicitud)
    {
        $solicitud = SolicitudServicio::findOrFail($idSolicitud);
        $userId = Auth::id();
        $userRole = Auth::user()->id_rol;

        // ✅ FIX: Solo propuestas reales y vigentes (excluye Rechazada=3 y Expirada=6)
        $hasProposal = PropuestaCotizacion::where('id_solicitud', $idSolicitud)
            ->where('id_tecnico_usuario', $userId)
            ->whereIn('id_estatus_propuesta', [1, 2, 4, 5]) // Pendiente, Aceptada, Modificada, Enviada
            ->exists();

        // Reglas de acceso estrictas:
        // - Cliente: solo puede acceder a sus propias solicitudes
        // - Chambeador asignado oficialmente: puede acceder
        // - Chambeador con propuesta real enviada previamente: puede acceder
        // - Cualquier otro: BLOQUEADO
        $esCliente = $solicitud->id_cliente_usuario == $userId;
        $esTecnicoAsignado = $solicitud->id_tecnico_usuario == $userId;
        $esChambeadorConPropuesta = ($userRole == 2) && $hasProposal;

        if (!$esCliente && !$esTecnicoAsignado && !$esChambeadorConPropuesta) {
            abort(403, 'No tienes permiso para acceder a este chat. Debes enviar una propuesta primero.');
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
        
        // ✅ FIX: Solo propuestas reales y vigentes (excluye Rechazada=3 y Expirada=6)
        $hasProposal = PropuestaCotizacion::where('id_solicitud', $solicitud->id_solicitud)
            ->where('id_tecnico_usuario', $userId)
            ->whereIn('id_estatus_propuesta', [1, 2, 4, 5]) // Pendiente, Aceptada, Modificada, Enviada
            ->exists();

        $esCliente = $solicitud->id_cliente_usuario == $userId;
        $esTecnicoAsignado = $solicitud->id_tecnico_usuario == $userId;
        $esChambeadorConPropuesta = (Auth::user()->id_rol == 2) && $hasProposal;

        if (!$esCliente && !$esTecnicoAsignado && !$esChambeadorConPropuesta) {
            abort(403, 'No tienes permiso para ver este chat.');
        }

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
        
        // ✅ FIX: Solo propuestas reales y vigentes (excluye Rechazada=3 y Expirada=6)
        $hasProposal = PropuestaCotizacion::where('id_solicitud', $solicitud->id_solicitud)
            ->where('id_tecnico_usuario', $userId)
            ->whereIn('id_estatus_propuesta', [1, 2, 4, 5]) // Pendiente, Aceptada, Modificada, Enviada
            ->exists();

        $esCliente = $solicitud->id_cliente_usuario == $userId;
        $esTecnicoAsignado = $solicitud->id_tecnico_usuario == $userId;
        $esChambeadorConPropuesta = (Auth::user()->id_rol == 2) && $hasProposal;

        if (!$esCliente && !$esTecnicoAsignado && !$esChambeadorConPropuesta) {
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