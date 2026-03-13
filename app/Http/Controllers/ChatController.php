<?php

namespace App\Http\Controllers;

use App\Models\CanalChat;
use App\Models\LogMensajeria;
use App\Modules\ServicesAndProposals\Models\SolicitudServicio;
use App\Modules\ServicesAndProposals\Models\PropuestaCotizacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /**
     * Determina el id_tecnico para un canal privado.
     * Si el usuario es cliente, el técnico es el otro participante.
     * Si el usuario es chambeador, él mismo es el técnico.
     */
    private function resolverIdTecnico(SolicitudServicio $solicitud, int $userId, int $userRole): int
    {
        if ($userRole == 2) {
            return $userId;
        }
        return $solicitud->id_tecnico_usuario ?? $userId;
    }

    /**
     * Verifica si el usuario tiene acceso al canal.
     * Canal privado = solo cliente de la solicitud + el técnico específico del canal.
     */
    private function verificarAcceso(CanalChat $canal, int $userId): bool
    {
        // Caso 1: Chat directo (sin solicitud)
        if (!$canal->id_solicitud) {
            return $canal->id_cliente_usuario == $userId || $canal->id_tecnico_usuario == $userId;
        }

        // Caso 2: Chat vinculado a una solicitud
        $solicitud = $canal->solicitud;
        $esCliente         = $solicitud->id_cliente_usuario == $userId;
        $esTecnicoDelCanal = $canal->id_tecnico_usuario == $userId;
        return $esCliente || $esTecnicoDelCanal;
    }

    /**
     * Muestra la lista de chats del usuario autenticado.
     * Solo aparecen los canales donde él es participante directo.
     */
    public function index()
    {
        $userId = Auth::id();

        $chats = CanalChat::where(function ($query) use ($userId) {
                $query->where('id_tecnico_usuario', $userId)
                      ->orWhere('id_cliente_usuario', $userId)
                      ->orWhereHas('solicitud', function ($q) use ($userId) {
                          $q->where('id_cliente_usuario', $userId);
                      });
            })
            ->with([
                'cliente',
                'solicitud.cliente',
                'solicitud.tecnico',
                'mensajes' => function ($q) {
                    $q->latest('timestamp_envio')->with('remitente')->take(1);
                }
            ])
            ->get()
            ->sortByDesc(function ($chat) {
                return $chat->mensajes->first()->timestamp_envio ?? $chat->fecha_creacion;
            });

        return view('chat.index', compact('chats'));
    }

    /**
     * Inicia un chat privado o redirige al existente.
     */
    public function iniciarChat($idSolicitud)
    {
        $solicitud = SolicitudServicio::findOrFail($idSolicitud);
        $userId    = Auth::id();
        $userRole  = Auth::user()->id_rol;

        $esCliente         = $solicitud->id_cliente_usuario == $userId;
        $esTecnicoAsignado = $solicitud->id_tecnico_usuario == $userId;

        $hasProposal = false;
        if ($userRole == 2 && !$esTecnicoAsignado) {
            $hasProposal = PropuestaCotizacion::where('id_solicitud', $idSolicitud)
                ->where('id_tecnico_usuario', $userId)
                ->whereIn('id_estatus_propuesta', [1, 2, 4, 5])
                ->exists();
        }

        if (!$esCliente && !$esTecnicoAsignado && !$hasProposal) {
            abort(403, 'No tienes permiso para acceder a este chat. Debes enviar una propuesta primero.');
        }

        $idTecnico = ($userRole == 2) ? $userId : $solicitud->id_tecnico_usuario;

        if (!$idTecnico) {
            abort(400, 'No se puede iniciar el chat: no hay técnico asignado todavía.');
        }

        // Canal PRIVADO único por (id_solicitud + id_tecnico_usuario)
        $canal = CanalChat::firstOrCreate([
            'id_solicitud'       => $idSolicitud,
            'id_tecnico_usuario' => $idTecnico,
        ], [
            'id_cliente_usuario' => $solicitud->id_cliente_usuario,
            'fecha_creacion'     => now(),
        ]);

        $currentRouteName = request()->route()->getName();
        $prefix = str_contains($currentRouteName, 'chambeador.') ? 'chambeador.chat.' : 'cliente.chat.';

        return redirect()->route($prefix . 'show', $canal->id_canal);
    }

    /**
     * Muestra la ventana de chat y marca mensajes como leídos.
     */
    public function show($idCanal)
    {
        $canal  = CanalChat::with(['solicitud', 'mensajes.remitente'])->findOrFail($idCanal);
        $userId = Auth::id();

        if (!$this->verificarAcceso($canal, $userId)) {
            abort(403, 'No tienes permiso para ver este chat.');
        }

        LogMensajeria::where('id_canal', $idCanal)
            ->where('id_remitente_usuario', '!=', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        // Verificar si hay una oferta directa pendiente por parte del cliente
        $ofertaDirecta = null;
        if ($canal->id_solicitud) {
            $ofertaDirecta = \App\Modules\ServicesAndProposals\Models\PropuestaCotizacion::where('id_solicitud', $canal->id_solicitud)
                ->where('enviado_por_cliente', true)
                ->where('id_estatus_propuesta', 1) // Pendiente
                ->first();
        }

        return view('chat.show', compact('canal', 'ofertaDirecta'));
    }

    /**
     * API: Envía un mensaje nuevo vía AJAX.
     */
    public function sendMessage(Request $request, $idCanal)
    {
        $request->validate(['mensaje' => 'required|string|max:1000']);

        $canal  = CanalChat::findOrFail($idCanal);
        $userId = Auth::id();

        if (!$this->verificarAcceso($canal, $userId)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $mensaje = LogMensajeria::create([
            'id_canal'             => $idCanal,
            'id_remitente_usuario' => $userId,
            'cuerpo_mensaje'       => $request->mensaje,
            'timestamp_envio'      => now(),
        ]);

        $mensaje->load('remitente');

        return response()->json(['status' => 'success', 'message' => $mensaje]);
    }

    /**
     * API: Polling de mensajes nuevos.
     */
    public function fetchMessages(Request $request, $idCanal)
    {
        $canal  = CanalChat::findOrFail($idCanal);
        $userId = Auth::id();

        if (!$this->verificarAcceso($canal, $userId)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $lastId = $request->query('last_id', 0);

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
            'mensajes'      => $mensajes,
            'read_messages' => $readMessagesByOther
        ]);
    }

    // ✅ AGREGADO: Chambeador marca el trabajo como iniciado (estatus 3 = En Proceso)
    public function iniciarTrabajo($idCanal)
    {
        $canal    = CanalChat::findOrFail($idCanal);
        $userId   = Auth::id();
        $solicitud = $canal->solicitud;

        // Solo el chambeador del canal puede iniciar
        if ($canal->id_tecnico_usuario !== $userId) {
            abort(403);
        }

        $solicitud->update(['id_estatus_solicitud' => 3]);

        LogMensajeria::create([
            'id_canal'             => $canal->id_canal,
            'id_remitente_usuario' => $userId,
            'cuerpo_mensaje'       => '🔧 *Trabajo iniciado*' . "\n\n" . 'El chambeador ha comenzado el trabajo.',
            'timestamp_envio'      => now(),
            'is_read'              => false,
        ]);

        return redirect()->back()->with('success', '¡Trabajo marcado como iniciado!');
    }

    // ✅ AGREGADO: Chambeador marca el trabajo como terminado (estatus 4 = Completada)
    public function terminarTrabajo($idCanal)
    {
        $canal    = CanalChat::findOrFail($idCanal);
        $userId   = Auth::id();
        $solicitud = $canal->solicitud;

        // Solo el chambeador del canal puede terminar
        if ($canal->id_tecnico_usuario !== $userId) {
            abort(403);
        }

        $solicitud->update(['id_estatus_solicitud' => 4]);

        LogMensajeria::create([
            'id_canal'             => $canal->id_canal,
            'id_remitente_usuario' => $userId,
            'cuerpo_mensaje'       => '✅ *Trabajo terminado*' . "\n\n" . 'El chambeador ha marcado el trabajo como terminado. Por favor confírmalo cuando estés listo.',
            'timestamp_envio'      => now(),
            'is_read'              => false,
        ]);

        return redirect()->back()->with('success', '¡Trabajo marcado como terminado!');
    }

    // ✅ AGREGADO: Cliente confirma que el trabajo está completo (estatus 9 = Finalizada)
    public function confirmarTrabajo($idCanal)
    {
        $canal    = CanalChat::findOrFail($idCanal);
        $userId   = Auth::id();
        $solicitud = $canal->solicitud;

        // Solo el cliente de la solicitud puede confirmar
        if ($solicitud->id_cliente_usuario !== $userId) {
            abort(403);
        }

        $solicitud->update(['id_estatus_solicitud' => 9]);

        LogMensajeria::create([
            'id_canal'             => $canal->id_canal,
            'id_remitente_usuario' => $userId,
            'cuerpo_mensaje'       => '🎉 *¡Chambita completada!*' . "\n\n" . 'El cliente ha confirmado que el trabajo fue completado satisfactoriamente. ¡Gracias por usar Chambitas!',
            'timestamp_envio'      => now(),
            'is_read'              => false,
        ]);

        return redirect()->back()->with('success', '¡Chambita completada!');
    }
}