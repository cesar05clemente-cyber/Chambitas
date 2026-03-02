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
     */
    public function index()
    {
        $userId = Auth::id();
        
        // Obtener canales donde el usuario es Cliente o Técnico en la solicitud asociada
        // Esta consulta puede ser compleja, así que usaremos whereHas
        $chats = CanalChat::whereHas('solicitud', function ($query) use ($userId) {
            $query->where('id_cliente_usuario', $userId)
                  ->orWhere('id_tecnico_usuario', $userId);
        })
        ->with(['solicitud', 'mensajes' => function($q) {
            $q->latest('timestamp_envio')->take(1);
        }])
        ->get()
        ->sortByDesc(function($chat) {
            return $chat->mensajes->first()->timestamp_envio ?? $chat->fecha_creacion;
        });

        return view('chat.index', compact('chats'));
    }

    /**
     * Inicia un chat o redirige al existente para una solicitud.
     */
    public function iniciarChat($idSolicitud)
    {
        $solicitud = SolicitudServicio::findOrFail($idSolicitud);
        
        // Verificar permisos: Cliente, Técnico asignado, O Técnico con propuesta activa/pendiente
        $userId = Auth::id();
        $userRole = Auth::user()->id_rol;

        $hasProposal = \App\Modules\ServicesAndProposals\Models\PropuestaCotizacion::where('id_solicitud', $idSolicitud)
            ->where('id_tecnico_usuario', $userId)
            ->exists();

        // Si es CHAMEBADOR (Rol 2) y NO tiene propuesta, crear una "Pendiente" automáticamente para iniciar negociación
        if (!$hasProposal && $userRole == 2 && $solicitud->id_cliente_usuario != $userId) {
            \App\Modules\ServicesAndProposals\Models\PropuestaCotizacion::create([
                'id_solicitud' => $idSolicitud,
                'id_tecnico_usuario' => $userId,
                'monto_presupuestado' => 0, // Por definir en chat
                'id_estatus_propuesta' => 1, // Pendiente
                'comentario_propuesta' => 'Iniciando chat de negociación'
            ]);
            $hasProposal = true;
        }

        if ($solicitud->id_cliente_usuario != $userId && $solicitud->id_tecnico_usuario != $userId && !$hasProposal) {
            abort(403, 'No tienes permiso para acceder a este chat. Debes enviar una propuesta primero.');
        }

        // Buscar canal existente o crear uno
        $canal = CanalChat::firstOrCreate([
            'id_solicitud' => $idSolicitud
        ]);

        // Determinar prefijo de ruta basado en el nombre actual
        // Si la ruta actual es 'chambeador.chat.iniciar', redirigir a 'chambeador.chat.show'
        $currentRouteName = request()->route()->getName();
        $prefix = str_contains($currentRouteName, 'chambeador.') ? 'chambeador.chat.' : 'cliente.chat.';

        return redirect()->route($prefix . 'show', $canal->id_canal);
    }

    /**
     * Muestra la ventana de chat específica.
     */
    public function show($idCanal)
    {
        $canal = CanalChat::with(['solicitud', 'mensajes.remitente'])->findOrFail($idCanal);
        
        // Verificar permisos nuevamente por seguridad
        // Verificar permisos nuevamente por seguridad
        $solicitud = $canal->solicitud;
        
        $hasProposal = \App\Modules\ServicesAndProposals\Models\PropuestaCotizacion::where('id_solicitud', $solicitud->id_solicitud)
            ->where('id_tecnico_usuario', Auth::id())
            ->exists();

        if ($solicitud->id_cliente_usuario != Auth::id() && $solicitud->id_tecnico_usuario != Auth::id() && !$hasProposal) {
            abort(403, 'No tienes permiso para ver este chat.');
        }

        // Marcar mensajes no leídos del otro usuario como leídos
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
        $request->validate([
            'mensaje' => 'required|string|max:1000',
        ]);

        $canal = CanalChat::findOrFail($idCanal);
        
        // Verificar permisos
        // Verificar permisos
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

        // Cargar relación para devolver nombre del remitente si es necesario
        $mensaje->load('remitente');

        return response()->json([
            'status' => 'success',
            'message' => $mensaje,
        ]);
    }

    /**
     * API: Obtiene mensajes nuevos después de un ID específico (AJAX Polling).
     */
    public function fetchMessages(Request $request, $idCanal)
    {
        $lastId = $request->query('last_id', 0);
        
        $mensajes = LogMensajeria::where('id_canal', $idCanal)
            ->where('id_mensaje', '>', $lastId)
            ->with('remitente')
            ->orderBy('timestamp_envio', 'asc')
            ->get();

        // Marcar como leídos los mensajes que estamos a punto de devolver y que no son nuestros
        LogMensajeria::where('id_canal', $idCanal)
            ->where('id_mensaje', '>', $lastId)
            ->where('id_remitente_usuario', '!=', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        // Para actualizar en el UI los mensajes que nosotros enviamos y el otro usuario ya leyó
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
