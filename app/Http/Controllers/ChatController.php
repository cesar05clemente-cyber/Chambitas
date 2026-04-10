<?php

namespace App\Http\Controllers;

use App\Models\CanalChat;
use App\Models\LogMensajeria;
use App\Modules\ServicesAndProposals\Models\SolicitudServicio;
use App\Modules\ServicesAndProposals\Models\PropuestaCotizacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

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

        // Canal UNIFICADO: reutiliza el canal existente entre cliente y técnico
        $canal = CanalChat::encontrarOCrear(
            $solicitud->id_cliente_usuario,
            $idTecnico
        );

        $currentRouteName = request()->route()->getName();
        $prefix = str_contains($currentRouteName, 'chambeador.') ? 'chambeador.chat.' : 'cliente.chat.';

        return redirect()->route($prefix . 'show', $canal->id_canal);
    }

    /**
     * Muestra la ventana de chat y marca mensajes como leídos.
     */
    public function show($idCanal)
    {
        $canal  = CanalChat::with(['solicitud.cliente', 'solicitud.tecnico', 'mensajes.remitente'])->findOrFail($idCanal);
        $userId = Auth::id();

        if (!$this->verificarAcceso($canal, $userId)) {
            abort(403, 'No tienes permiso para ver este chat.');
        }

        LogMensajeria::where('id_canal', $idCanal)
            ->where('id_remitente_usuario', '!=', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        // Resolver la solicitud más reciente ACTIVA entre este par de usuarios
        // para determinar qué controles mostrar (Iniciar/Terminar/Confirmar trabajo)
        $clienteId  = $canal->id_cliente_usuario ?? $canal->solicitud?->id_cliente_usuario;
        $tecnicoId  = $canal->id_tecnico_usuario;

        $solicitudActual = null;
        if ($clienteId && $tecnicoId) {
            $solicitudActual = SolicitudServicio::where('id_cliente_usuario', $clienteId)
                ->where('id_tecnico_usuario', $tecnicoId)
                ->whereIn('id_estatus_solicitud', [2, 3, 4]) // Activa, En proceso, Completada por chambeador
                ->orderBy('id_solicitud', 'desc')
                ->first();

            // Si no hay solicitud activa, traer la última finalizada para mostrar el badge de calificar
            if (!$solicitudActual) {
                $solicitudActual = SolicitudServicio::where('id_cliente_usuario', $clienteId)
                    ->where('id_tecnico_usuario', $tecnicoId)
                    ->where('id_estatus_solicitud', 9)
                    ->orderBy('id_solicitud', 'desc')
                    ->first();
            }
        }

        // Verificar si hay una oferta directa pendiente
        $ofertaDirecta = null;
        if ($clienteId && $tecnicoId) {
            $ofertaDirecta = \App\Modules\ServicesAndProposals\Models\PropuestaCotizacion::
                whereHas('solicitud', function ($q) use ($clienteId, $tecnicoId) {
                    $q->where('id_cliente_usuario', $clienteId)
                      ->where('id_tecnico_usuario', $tecnicoId);
                })
                ->where('enviado_por_cliente', true)
                ->where('id_estatus_propuesta', 1)
                ->latest('id_propuesta')
                ->first();
        }

        // Propuesta enviada por el chambeador (para mostrar en el menú hamburguesa)
        $propuestaChambeador = null;
        if ($clienteId && $tecnicoId) {
            $propuestaChambeador = \App\Modules\ServicesAndProposals\Models\PropuestaCotizacion::
                whereHas('solicitud', function ($q) use ($clienteId, $tecnicoId) {
                    $q->where('id_cliente_usuario', $clienteId)
                      ->where('id_tecnico_usuario', $tecnicoId);
                })
                ->where('enviado_por_cliente', false)
                ->where('id_tecnico_usuario', $tecnicoId)
                ->latest('id_propuesta')
                ->first();
        }

        return view('chat.show', compact('canal', 'ofertaDirecta', 'solicitudActual', 'propuestaChambeador'));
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

        // Lógica del "Latido": Mantiene al usuario "En línea" por 1 minuto
        \Illuminate\Support\Facades\Cache::put('user-is-online-' . $userId, true, now()->addMinutes(1));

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

    // Helper privado: obtiene la solicitud más reciente activa del par (cliente, técnico)
    private function resolverSolicitudActiva(CanalChat $canal): ?SolicitudServicio
    {
        $clienteId = $canal->id_cliente_usuario ?? $canal->solicitud?->id_cliente_usuario;
        $tecnicoId = $canal->id_tecnico_usuario;

        if (!$clienteId || !$tecnicoId) return null;

        return SolicitudServicio::where('id_cliente_usuario', $clienteId)
            ->where('id_tecnico_usuario', $tecnicoId)
            ->whereIn('id_estatus_solicitud', [2, 3, 4])
            ->orderBy('id_solicitud', 'desc')
            ->first();
    }

    public function iniciarTrabajo($idCanal)
    {
        $canal   = CanalChat::findOrFail($idCanal);
        $userId  = Auth::id();
        $solicitud = $this->resolverSolicitudActiva($canal);

        if ($canal->id_tecnico_usuario !== $userId) abort(403);
        if (!$solicitud) abort(404, 'No hay trabajo activo en este chat.');

        $solicitud->update(['id_estatus_solicitud' => 3]);

        LogMensajeria::create([
            'id_canal'             => $canal->id_canal,
            'id_remitente_usuario' => $userId,
            'cuerpo_mensaje'       => '🔧 *Trabajo iniciado*' . "\n\n" . 'El chambeador ha comenzado el trabajo.' . "\n\n [SID:{$solicitud->id_solicitud}]",
            'timestamp_envio'      => now(),
            'is_read'              => false,
        ]);

        return redirect()->back()->with('success', '¡Trabajo marcado como iniciado!');
    }

    public function terminarTrabajo($idCanal)
    {
        $canal   = CanalChat::findOrFail($idCanal);
        $userId  = Auth::id();
        $solicitud = $this->resolverSolicitudActiva($canal);

        if ($canal->id_tecnico_usuario !== $userId) abort(403);
        if (!$solicitud) abort(404, 'No hay trabajo activo en este chat.');

        $solicitud->update(['id_estatus_solicitud' => 4]);

        LogMensajeria::create([
            'id_canal'             => $canal->id_canal,
            'id_remitente_usuario' => $userId,
            'cuerpo_mensaje'       => '✅ *Trabajo terminado*' . "\n\n" . 'El chambeador ha marcado el trabajo como terminado. Por favor confírmalo cuando estés listo.' . "\n\n [SID:{$solicitud->id_solicitud}]",
            'timestamp_envio'      => now(),
            'is_read'              => false,
        ]);

        return redirect()->back()->with('success', '¡Trabajo marcado como terminado!');
    }

    public function confirmarTrabajo($idCanal)
    {
        $canal   = CanalChat::findOrFail($idCanal);
        $userId  = Auth::id();
        $solicitud = $this->resolverSolicitudActiva($canal);

        if (!$solicitud) abort(404, 'No hay trabajo activo en este chat.');
        if ($solicitud->id_cliente_usuario !== $userId) abort(403);

        $solicitud->update(['id_estatus_solicitud' => 9]);

        LogMensajeria::create([
            'id_canal'             => $canal->id_canal,
            'id_remitente_usuario' => $userId,
            'cuerpo_mensaje'       => '🎉 *¡Chambita completada!*' . "\n\n" . 'El cliente ha confirmado que el trabajo fue completado satisfactoriamente. ¡Gracias por usar Chambitas!' . "\n\n [SID:{$solicitud->id_solicitud}]",
            'timestamp_envio'      => now(),
            'is_read'              => false,
        ]);

        return redirect()->back()->with('success', '¡Chambita completada!');
    }
}