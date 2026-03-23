<?php

namespace App\Modules\ServicesAndProposals\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Modules\ServicesAndProposals\Models\PropuestaCotizacion;
use App\Modules\ServicesAndProposals\Models\SolicitudServicio;
use App\Models\CanalChat;
use App\Models\LogMensajeria;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\TecnicoOficio;

class ProposalController extends Controller
{
    /**
     * Almacena una propuesta enviada por un chambeador a una solicitud.
     * Límite: máximo 2 cotizaciones por chambeador por solicitud.
     * La segunda solo se permite si la primera fue rechazada.
     */
    public function store(Request $request)
    {
        $request->validate([
            'solicitud_id' => 'required|exists:solicitudes_servicio,id_solicitud',
            'precio' => 'required|numeric|min:1',
            'fecha_llegada' => 'required|date_format:Y-m-d H:i',
            'descripcion' => 'required|string|max:1000',
        ]);

        $userId = Auth::id();
        $solicitudId = $request->solicitud_id;

        $solicitud = SolicitudServicio::find($solicitudId);

        if (!$solicitud) {
            return redirect()->route('chambeador.servicios')
                ->with('error', 'La solicitud de trabajo que buscas ya no existe o fue eliminada.');
        }

        // Verificar si la solicitud aún está abierta para recibir propuestas
        // 1: Pendiente, 2: Cotizada (Abiertas)
        // 3: Aceptada, 4: En Progreso, 5: Finalizada, 6: Cancelada (Cerradas/No disponibles)
        if ($solicitud->id_estatus_solicitud == 6) {
            return redirect()->route('chambeador.servicios')
                ->with('error', 'Esta solicitud de trabajo ha sido cancelada por el cliente.');
        }

        if (in_array($solicitud->id_estatus_solicitud, [3, 4, 5, 9])) { // Incluimos el 9 por si acaso (Finalizada en otra parte del código)
            return redirect()->route('chambeador.servicios')
                ->with('error', 'Este trabajo ya ha sido asignado a otro profesional o ya ha finalizado.');
        }

        $user = Auth::user();

        // Evitar postulación si no tiene un oficio válido
        if (empty($user->oficio) || strtolower($user->oficio) === 'otro') {
            return redirect()->route('chambeador.miperfiledit')
                ->with('error', 'Debes configurar un oficio válido en tu perfil antes de poder enviar propuestas.');
        }

        // Verificar si tiene oficios múltiples en el pivot
        $userOficioIds = TecnicoOficio::where('id_usuario', $userId)
            ->pluck('id_categoria')
            ->toArray();

        // Fallback a campo oficio si el pivot está vacío
        if (empty($userOficioIds) && !empty($user->oficio)) {
            $categoriaAOficio = [
                'Plomeria' => ['Plomeria', 'Plomero'],
                'Plomería' => ['Plomeria', 'Plomero'],
                'Electricidad' => ['Electricidad', 'Electricista'],
                'Carpinteria' => ['Carpinteria', 'Carpintero'],
                'Carpintería' => ['Carpinteria', 'Carpintero'],
                'Albañileria' => ['Albañileria', 'Albañil'],
                'Albañilería' => ['Albañileria', 'Albañil'],
                'Pintura' => ['Pintura', 'Pintor'],
                'Jardineria' => ['Jardineria', 'Jardinero'],
                'Jardinería' => ['Jardineria', 'Jardinero'],
                'Limpieza' => ['Limpieza', 'Limpiador', 'Limpiadora'],
                'Mecanica' => ['Mecanica', 'Mecanico', 'Mecánica', 'Mecánico'],
                'Tecnologia' => ['Tecnologia', 'Tecnología', 'Tecnico', 'Técnico'],
                'Herreria' => ['Herreria', 'Herrería', 'Herrero'],
                'Cerrajeria' => ['Cerrajeria', 'Cerrajería', 'Cerrajero'],
            ];

            $oficiosValidos = $categoriaAOficio[$solicitud->categoria->nombre_servicio ?? ''] ?? null;

            if ($oficiosValidos && !in_array($user->oficio, (array) $oficiosValidos)) {
                $primerOficio = is_array($oficiosValidos) ? $oficiosValidos[0] : $oficiosValidos;
                return redirect()->back()
                    ->with('error', 'Tu oficio actual (' . $user->oficio . ') no coincide con el requerido para este trabajo (' . $primerOficio . ').');
            }
        } elseif (!empty($userOficioIds)) {
            // Multi-oficio: check if the job's category is one of the user's oficios
            $catReq = $solicitud->id_categoria_servicio;
            if (!in_array($catReq, $userOficioIds)) {
                $nombreCat = $solicitud->categoria->nombre_servicio ?? 'desconocida';
                return redirect()->back()
                    ->with('error', 'No tienes el oficio requerido para este trabajo (' . $nombreCat . '). Actualiza tu perfil para agregarlo.');
            }
        }

        // Evitar que el cliente envíe propuesta a su propia solicitud
        if ($solicitud->id_cliente_usuario == $userId) {
            return redirect()->back()->with('error', 'No puedes enviar una propuesta a tu propia solicitud.');
        }

        // Contar todas las propuestas que este chambeador ha enviado a esta solicitud
        $todasLasPropuestas = PropuestaCotizacion::where('id_solicitud', $solicitudId)
            ->where('id_tecnico_usuario', $userId)
            ->get();

        // ✅ Bloquear si ya tiene 2 o más intentos (sin importar el estatus)
        if ($todasLasPropuestas->count() >= 2) {
            return redirect()->route('chambeador.propuestas')
                ->with('error', 'Ya alcanzaste el límite de 2 cotizaciones para esta solicitud.');
        }

        // ✅ Bloquear si tiene una propuesta activa (pendiente o aceptada)
        $propuestaActiva = $todasLasPropuestas->whereIn('id_estatus_propuesta', [1, 2, 4, 5])->first();
        if ($propuestaActiva) {
            return redirect()->route('chambeador.propuestas')
                ->with('error', 'Ya tienes una propuesta activa para esta solicitud.');
        }

        DB::beginTransaction();
        try {
            // 1. Guardar la propuesta
            app()->setLocale('es');
            $tz = 'America/Mexico_City';
            $fechaLlegada = \Carbon\Carbon::parse($request->fecha_llegada, $tz);
            $fechaFormat = $fechaLlegada->translatedFormat('l d \d\e F, h:i A');

            // Calcular cuánto tardará
            $diff = now($tz)->diff($fechaLlegada);
            $tardaraParts = [];
            if ($diff->invert) {
                $tardaraMsg = "Inmediatamente";
            } else {
                if ($diff->d > 0)
                    $tardaraParts[] = $diff->d . ($diff->d == 1 ? ' día' : ' días');
                if ($diff->h > 0)
                    $tardaraParts[] = $diff->h . ($diff->h == 1 ? ' hora' : ' horas');
                if (empty($tardaraParts))
                    $tardaraParts[] = $diff->i . ($diff->i == 1 ? ' minuto' : ' minutos');
                $tardaraMsg = implode(' y ', $tardaraParts);
            }

            $comentario = $request->descripcion . "\n\nLlegada programada: " . $fechaFormat . " (Tardará: " . $tardaraMsg . ")";

            $propuesta = PropuestaCotizacion::create([
                'id_solicitud' => $solicitudId,
                'id_tecnico_usuario' => $userId,
                'monto_presupuestado' => $request->precio,
                'comentario_propuesta' => $comentario,
                'id_estatus_propuesta' => 1, // Pendiente
            ]);

            // 2. Crear canal unificado (reutiliza el canal existente entre el par)
            $canal = CanalChat::encontrarOCrear($solicitud->id_cliente_usuario, $userId);

            // 3. Mensaje automático — distinto si es reenvío (segunda cotización)
            $esReenvio = $todasLasPropuestas->count() === 1; // Ya tenía 1 rechazada
            $tiempo = $request->tiempo_cantidad . ' ' . $request->tiempo_unidad;

            if ($esReenvio) {
                $mensajeAuto = "🔄 *Nueva cotización (2do intento)*\n\n"
                    . "💰 Monto: $" . number_format($request->precio, 2) . "\n"
                    . "⏱ Llegada: " . $fechaFormat . "\n"
                    . "⏳ Tardará: " . $tardaraMsg . "\n\n"
                    . "📝 {$request->descripcion}\n\n"
                    . "— Esta es mi segunda y última cotización para este trabajo.";
            } else {
                $mensajeAuto = "💼 *Nueva cotización recibida*\n\n"
                    . "💰 Monto: $" . number_format($request->precio, 2) . "\n"
                    . "⏱ Llegada: " . $fechaFormat . "\n"
                    . "⏳ Tardará: " . $tardaraMsg . "\n\n"
                    . "📝 {$request->descripcion}\n\n"
                    . "— Puedes responder aquí para negociar o hacer preguntas.";
            }

            LogMensajeria::create([
                'id_canal' => $canal->id_canal,
                'id_remitente_usuario' => $userId,
                'cuerpo_mensaje' => $mensajeAuto . "\n\n [SID:{$solicitudId}]",
                'timestamp_envio' => now(),
                'is_read' => false,
            ]);

            DB::commit();

            return redirect()->route('chambeador.chat.show', $canal->id_canal)
                ->with('success', '¡Propuesta enviada! Ya puedes chatear con el cliente.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Error al guardar propuesta:', [
                'error' => $e->getMessage()
            ]);
            return redirect()->back()->with('error', 'Ocurrió un error al enviar la propuesta. Intenta de nuevo.');
        }
    }

    /**
     * Acepta una propuesta (Acción del Cliente).
     */
    public function accept($id)
    {
        $propuesta = PropuestaCotizacion::find($id);

        if (!$propuesta) {
            return redirect()->back()->with('error', 'Esta propuesta ya no está disponible.');
        }

        $solicitud = $propuesta->solicitud;
        if (!$solicitud) {
            return redirect()->back()->with('error', 'La solicitud de trabajo asociada ya no existe.');
        }

        // Verificar si la solicitud ya está asignada o cancelada
        // 2, 3, 4: Activa/En proceso/Terminada por tecnico. 5, 9: Finalizada. 6: Cancelada.
        if (in_array($solicitud->id_estatus_solicitud, [2, 3, 4, 5, 6, 9])) {
            $motivo = ($solicitud->id_estatus_solicitud == 6) ? 'fue cancelada.' : 'ya tiene un técnico asignado o ha finalizado.';
            return redirect()->back()->with('error', 'No puedes aceptar esta propuesta porque la solicitud ' . $motivo);
        }

        // ✅ Bloquear si es una oferta directa enviada por el cliente (no puede aceptarse a sí mismo)
        if ($propuesta->enviado_por_cliente) {
            return redirect()->back()->with('error', 'No puedes aceptar una oferta directa que tú mismo generaste. Debes esperar a que el chambeador la acepte.');
        }

        if ($propuesta->id_estatus_propuesta == 2) {
            $canal = CanalChat::where('id_cliente_usuario', $solicitud->id_cliente_usuario)
                ->where('id_tecnico_usuario', $propuesta->id_tecnico_usuario)
                ->first();
            return redirect()->route('cliente.chat.show', $canal->id_canal)->with('info', 'Esta propuesta ya había sido aceptada.');
        }

        // Solo el cliente dueño puede aceptar
        if ($solicitud->id_cliente_usuario !== Auth::id()) {
            abort(403);
        }

        DB::beginTransaction();
        try {
            // Marcar esta propuesta como aceptada (id_estatus = 2)
            $propuesta->update(['id_estatus_propuesta' => 2]);

            // Rechazar las demás propuestas de la misma solicitud
            PropuestaCotizacion::where('id_solicitud', $solicitud->id_solicitud)
                ->where('id_propuesta', '!=', $id)
                ->whereIn('id_estatus_propuesta', [1, 4, 5])
                ->update(['id_estatus_propuesta' => 3]); // Rechazada

            // Asignar el técnico a la solicitud
            $solicitud->update([
                'id_tecnico_usuario' => $propuesta->id_tecnico_usuario,
                'id_estatus_solicitud' => 2, // Activa
            ]);

            // Mensaje automático en el canal unificado del par
            $canal = CanalChat::where('id_cliente_usuario', $solicitud->id_cliente_usuario)
                ->where('id_tecnico_usuario', $propuesta->id_tecnico_usuario)
                ->first();

            if (!$canal) {
                $canal = CanalChat::whereHas('solicitud', function ($q) use ($solicitud) {
                    $q->where('id_cliente_usuario', $solicitud->id_cliente_usuario);
                })->where('id_tecnico_usuario', $propuesta->id_tecnico_usuario)->first();
            }

            if ($canal) {
                LogMensajeria::create([
                    'id_canal' => $canal->id_canal,
                    'id_remitente_usuario' => Auth::id(),
                    'cuerpo_mensaje' => "✅ *¡Propuesta aceptada!*\n\nHe aceptado tu cotización de $"
                        . number_format($propuesta->monto_presupuestado, 2)
                        . ". ¡Podemos coordinar los detalles aquí!\n\n [SID:{$solicitud->id_solicitud}]",
                    'timestamp_envio' => now(),
                    'is_read' => false,
                ]);
            }

            DB::commit();

            return redirect()->route('cliente.chat.show', $canal->id_canal)
                ->with('success', '¡Propuesta aceptada! Ya puedes coordinar con el chambeador.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error al aceptar la propuesta.');
        }
    }

    /**
     * Rechaza una propuesta (Acción del Cliente).
     * ✅ Envía mensaje automático al chambeador en el chat.
     */
    public function reject($id)
    {
        $propuesta = PropuestaCotizacion::find($id);

        if (!$propuesta) {
            return redirect()->back()->with('error', 'La propuesta ya no existe o fue cancelada por el chambeador.');
        }

        $solicitud = $propuesta->solicitud;

        if ($solicitud->id_cliente_usuario !== Auth::id()) {
            abort(403);
        }

        // Contar cuántas propuestas tiene este chambeador para esta solicitud
        $totalPropuestas = PropuestaCotizacion::where('id_solicitud', $solicitud->id_solicitud)
            ->where('id_tecnico_usuario', $propuesta->id_tecnico_usuario)
            ->count();

        // Marcar como rechazada
        $propuesta->update(['id_estatus_propuesta' => 3]);

        // ✅ Mensaje automático en el chat avisando al chambeador
        // Buscar el canal unificado del par
        $canal = CanalChat::where('id_cliente_usuario', $solicitud->id_cliente_usuario)
            ->where('id_tecnico_usuario', $propuesta->id_tecnico_usuario)
            ->first();

        if (!$canal) {
            $canal = CanalChat::whereHas('solicitud', function ($q) use ($solicitud) {
                $q->where('id_cliente_usuario', $solicitud->id_cliente_usuario);
            })->where('id_tecnico_usuario', $propuesta->id_tecnico_usuario)->first();
        }

        if ($canal) {
            // ✅ Si es una oferta directa del cliente, el mensaje es de "Cancelación"
            if ($propuesta->enviado_por_cliente) {
                $mensaje = "🚫 *Cancelado por el cliente*\n\nEl cliente ha retirado su oferta directa. Esto no afecta tus oportunidades de enviar una propuesta propia para este trabajo.";
            } else {
                // Si ya usó sus 2 intentos, el mensaje cierra la puerta
                if ($totalPropuestas >= 2) {
                    $mensaje = "❌ *Cotización rechazada*\n\nEl cliente ha rechazado tu segunda cotización. Has alcanzado el límite de intentos para esta solicitud.";
                } else {
                    $mensaje = "❌ *Cotización rechazada*\n\nEl cliente ha rechazado tu cotización. Puedes enviar una nueva propuesta con diferentes condiciones si lo deseas (tienes 1 intento más).";
                }
            }

            LogMensajeria::create([
                'id_canal' => $canal->id_canal,
                'id_remitente_usuario' => Auth::id(),
                'cuerpo_mensaje' => $mensaje . "\n\n [SID:{$solicitud->id_solicitud}]",
                'timestamp_envio' => now(),
                'is_read' => false,
            ]);
        }

        return redirect()->back()->with('success', $propuesta->enviado_por_cliente ? 'Oferta cancelada correctamente.' : 'Propuesta rechazada.');
    }

    public function acceptByChambeador($id)
    {
        $propuesta = PropuestaCotizacion::find($id);

        if (!$propuesta) {
            return redirect()->route('chambeador.mis-trabajos')
                ->with('error', 'La oferta directa ya no existe o fue retirada por el cliente.');
        }

        if ($propuesta->id_estatus_propuesta != 1) {
            $msg = ($propuesta->id_estatus_propuesta == 2) ? 'Esta oferta ya había sido aceptada.' : 'Esta oferta ya no está disponible (fue rechazada o expiró).';
            return redirect()->route('chambeador.mis-trabajos')->with('error', $msg);
        }

        $solicitud = $propuesta->solicitud;
        if (!$solicitud) {
            return redirect()->route('chambeador.mis-trabajos')
                ->with('error', 'La solicitud de trabajo asociada ya no existe.');
        }

        // Verificar si la solicitud ya fue asignada a alguien más o cancelada
        if (in_array($solicitud->id_estatus_solicitud, [3, 4, 5, 6, 9])) {
            $motivo = ($solicitud->id_estatus_solicitud == 6) ? 'ha sido cancelada.' : 'ya fue asignada a otro profesional o ha finalizado.';
            return redirect()->route('chambeador.mis-trabajos')
                ->with('error', 'Esta solicitud ' . $motivo);
        }

        if ($propuesta->id_tecnico_usuario !== Auth::id()) {
            abort(403);
        }

        if (!$propuesta->enviado_por_cliente) {
            return redirect()->back()->with('error', 'Esta acción solo es para ofertas directas del cliente.');
        }

        DB::beginTransaction();
        try {
            $propuesta->update(['id_estatus_propuesta' => 2]);
            $solicitud->update([
                'id_tecnico_usuario' => Auth::id(),
                'id_estatus_solicitud' => 2,
            ]);

            // Buscar el canal unificado del par
            $canal = CanalChat::where('id_cliente_usuario', $solicitud->id_cliente_usuario)
                ->where('id_tecnico_usuario', Auth::id())
                ->first();

            if (!$canal) {
                $canal = CanalChat::whereHas('solicitud', function ($q) use ($solicitud) {
                    $q->where('id_cliente_usuario', $solicitud->id_cliente_usuario);
                })->where('id_tecnico_usuario', Auth::id())->first();
            }

            if ($canal) {
                LogMensajeria::create([
                    'id_canal' => $canal->id_canal,
                    'id_remitente_usuario' => Auth::id(),
                    'cuerpo_mensaje' => "✅ *¡He aceptado tu oferta!*\n\nComenzaré a trabajar en tu solicitud pronto. ¡Hablemos por aquí para los detalles!\n\n [SID:{$solicitud->id_solicitud}]",
                    'timestamp_envio' => now(),
                    'is_read' => false,
                ]);
            }

            DB::commit();

            return redirect()->route('chambeador.chat.show', $canal->id_canal)
                ->with('success', '¡Has aceptado la oferta! El trabajo ahora está activo.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Error al aceptar oferta del cliente:', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Ocurrió un error al aceptar la oferta.');
        }
    }

    public function rejectByChambeador($id)
    {
        $propuesta = PropuestaCotizacion::find($id);

        if (!$propuesta) {
            return redirect()->route('chambeador.mis-trabajos')
                ->with('error', 'La oferta que intentas rechazar ya no existe.');
        }

        if ($propuesta->id_estatus_propuesta != 1) {
            return redirect()->route('chambeador.mis-trabajos')
                ->with('error', 'Esta oferta ya no puede ser rechazada (puede que ya haya sido procesada).');
        }

        $solicitud = $propuesta->solicitud;

        if ($propuesta->id_tecnico_usuario !== Auth::id()) {
            abort(403);
        }

        if (!$propuesta->enviado_por_cliente) {
            return redirect()->back()->with('error', 'Esta acción solo es para ofertas directas del cliente.');
        }

        DB::beginTransaction();
        try {
            $propuesta->update(['id_estatus_propuesta' => 3]); // Rechazada

            // Buscar el canal unificado del par
            $canal = CanalChat::where('id_cliente_usuario', $solicitud->id_cliente_usuario)
                ->where('id_tecnico_usuario', Auth::id())
                ->first();

            if (!$canal) {
                $canal = CanalChat::whereHas('solicitud', function ($q) use ($solicitud) {
                    $q->where('id_cliente_usuario', $solicitud->id_cliente_usuario);
                })->where('id_tecnico_usuario', Auth::id())->first();
            }

            if ($canal) {
                LogMensajeria::create([
                    'id_canal' => $canal->id_canal,
                    'id_remitente_usuario' => Auth::id(),
                    'cuerpo_mensaje' => "❌ *He rechazado tu oferta*\n\nGracias por considerarme, pero no puedo aceptar este trabajo en este momento.\n\n [SID:{$solicitud->id_solicitud}]",
                    'timestamp_envio' => now(),
                    'is_read' => false,
                ]);
            }

            DB::commit();

            return redirect()->route('chambeador.chat.show', $canal->id_canal)
                ->with('success', 'Has rechazado la oferta correctamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Error al rechazar oferta del cliente:', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Ocurrió un error al rechazar la oferta.');
        }
    }

    /**
     * Cancela/Elimina una propuesta por parte del Chambeador.
     */
    public function cancelarPropuesta($id)
    {
        $propuesta = PropuestaCotizacion::find($id);

        if (!$propuesta) {
            return redirect()->route('chambeador.mis-trabajos')->with('info', 'La propuesta ya había sido cancelada.');
        }

        if ($propuesta->id_tecnico_usuario !== Auth::id()) {
            abort(403);
        }

        if ($propuesta->id_estatus_propuesta == 2) {
            return redirect()->back()->with('error', 'No puedes cancelar una propuesta que el cliente ya aceptó. Si necesitas cancelar el trabajo, contacta al cliente o a soporte.');
        }

        try {
            // ✅ Caso Especial: Si es una oferta directa DEL CLIENTE, cancelar desde aquí equivale a "Rechazar"
            if ($propuesta->enviado_por_cliente) {
                $propuesta->update(['id_estatus_propuesta' => 3]); // Rechazada

                $solicitud = $propuesta->solicitud;

                // Buscar o crear el canal unificado del par (cliente, técnico)
                $canal = CanalChat::encontrarOCrear($solicitud->id_cliente_usuario, Auth::id());

                if ($canal) {
                    LogMensajeria::create([
                        'id_canal' => $canal->id_canal,
                        'id_remitente_usuario' => Auth::id(),
                        'cuerpo_mensaje' => "❌ *He rechazado tu oferta*\n\nGracias por considerarme, pero no puedo aceptar este trabajo en este momento (cancelado desde detalles).\n\n [SID:{$solicitud->id_solicitud}]",
                        'timestamp_envio' => now(),
                        'is_read' => false,
                    ]);
                } else {
                    \Illuminate\Support\Facades\Log::warning('No se pudo encontrar o crear canal para rechazo directo:', [
                        'solicitud_id' => $solicitud->id_solicitud,
                        'cliente_id' => $solicitud->id_cliente_usuario,
                        'tecnico_id' => Auth::id()
                    ]);
                }

                return redirect()->route('chambeador.mis-trabajos')->with('success', 'Has rechazado la oferta directa del cliente.');
            }

            // Caso Normal: Es una propuesta que el chambeador hizo (eliminarla)
            $solicitud = $propuesta->solicitud;
            
            if ($solicitud) {
                // Notificar al cliente via Chat
                $canal = \App\Models\CanalChat::encontrarOCrear($solicitud->id_cliente_usuario, Auth::id());
                
                if ($canal) {
                    $mensajeRetirada = "🚫 *Propuesta retirada*\n\n"
                        . "El chambeador ha retirado su propuesta para el trabajo: *{$solicitud->titulo_problema}*.\n\n"
                        . " [SID:{$solicitud->id_solicitud}]";

                    \App\Models\LogMensajeria::create([
                        'id_canal'             => $canal->id_canal,
                        'id_remitente_usuario' => Auth::id(),
                        'cuerpo_mensaje'       => $mensajeRetirada,
                        'timestamp_envio'      => now(),
                        'is_read'              => false,
                    ]);
                }
            }

            $propuesta->delete();
            return redirect()->route('chambeador.mis-trabajos')->with('success', 'Propuesta cancelada y eliminada exitosamente.');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error al cancelar/rechazar propuesta:', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Ocurrió un error al procesar la solicitud.');
        }
    }

}

