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
            'solicitud_id'    => 'required|exists:solicitudes_servicio,id_solicitud',
            'precio'          => 'required|numeric|min:1',
            'tiempo_cantidad' => 'required|integer|min:1',
            'tiempo_unidad'   => 'required|in:horas,dias,semanas,minutos,meses',
            'descripcion'     => 'required|string|max:1000',
        ]);

        $userId      = Auth::id();
        $solicitudId = $request->solicitud_id;

        $solicitud = SolicitudServicio::findOrFail($solicitudId);
        $user = Auth::user();

        // Evitar postulación si no tiene un oficio válido
        if (empty($user->oficio) || strtolower($user->oficio) === 'otro') {
            return redirect()->route('chambeador.miperfil.editar')
                ->with('error', 'Debes configurar un oficio válido en tu perfil antes de poder enviar propuestas.');
        }

        $categoriaAOficio = [
            'Plomería' => 'Plomero',
            'Electricidad' => 'Electricista',
            'Carpintería' => 'Carpintero',
            'Albañilería' => 'Albañil',
            'Pintura' => 'Pintor',
            'Jardinería' => 'Jardinero',
            'Limpieza' => 'Limpieza',
            'Mecánica' => 'Mecánico',
            'Tecnología' => 'Tecnología',
            'Herrería' => 'Herrero',
            'Cerrajería' => 'Cerrajero',
        ];

        $oficioRequerido = $categoriaAOficio[$solicitud->categoria->nombre_servicio ?? ''] ?? null;

        if ($oficioRequerido && $user->oficio !== $oficioRequerido) {
            return redirect()->back()
                ->with('error', 'Tu oficio actual (' . $user->oficio . ') no coincide con el requerido para este trabajo (' . $oficioRequerido . ').');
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
            $tiempo     = $request->tiempo_cantidad . ' ' . $request->tiempo_unidad;
            $comentario = $request->descripcion . "\n\nTiempo estimado: " . $tiempo;

            $propuesta = PropuestaCotizacion::create([
                'id_solicitud'         => $solicitudId,
                'id_tecnico_usuario'   => $userId,
                'monto_presupuestado'  => $request->precio,
                'comentario_propuesta' => $comentario,
                'id_estatus_propuesta' => 1, // Pendiente
            ]);

            // 2. Crear canal unificado (reutiliza el canal existente entre el par)
            $canal = CanalChat::encontrarOCrear($solicitud->id_cliente_usuario, $userId);

            // 3. Mensaje automático — distinto si es reenvío (segunda cotización)
            $esReenvio   = $todasLasPropuestas->count() === 1; // Ya tenía 1 rechazada
            $tiempo      = $request->tiempo_cantidad . ' ' . $request->tiempo_unidad;

            if ($esReenvio) {
                $mensajeAuto = "🔄 *Nueva cotización (2do intento)*\n\n"
                    . "💰 Monto: $" . number_format($request->precio, 2) . "\n"
                    . "⏱ Tiempo estimado: " . $request->tiempo_cantidad . " " . $request->tiempo_unidad . "\n\n"
                    . "📝 {$request->descripcion}\n\n"
                    . "— Esta es mi segunda y última cotización para este trabajo.";
            } else {
                $mensajeAuto = "💼 *Nueva cotización recibida*\n\n"
                    . "💰 Monto: $" . number_format($request->precio, 2) . "\n"
                    . "⏱ Tiempo estimado: " . $request->tiempo_cantidad . " " . $request->tiempo_unidad . "\n\n"
                    . "📝 {$request->descripcion}\n\n"
                    . "— Puedes responder aquí para negociar o hacer preguntas.";
            }

            LogMensajeria::create([
                'id_canal'             => $canal->id_canal,
                'id_remitente_usuario' => $userId,
                'cuerpo_mensaje'       => $mensajeAuto,
                'timestamp_envio'      => now(),
                'is_read'              => false,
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
        $propuesta = PropuestaCotizacion::findOrFail($id);
        $solicitud = $propuesta->solicitud;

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
                'id_tecnico_usuario'   => $propuesta->id_tecnico_usuario,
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
                    'id_canal'             => $canal->id_canal,
                    'id_remitente_usuario' => Auth::id(),
                    'cuerpo_mensaje'       => "✅ *¡Propuesta aceptada!*\n\nHe aceptado tu cotización de $"
                                              . number_format($propuesta->monto_presupuestado, 2)
                                              . ". ¡Podemos coordinar los detalles aquí!",
                    'timestamp_envio'      => now(),
                    'is_read'              => false,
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
        $propuesta = PropuestaCotizacion::findOrFail($id);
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
            // Si ya usó sus 2 intentos, el mensaje cierra la puerta
            if ($totalPropuestas >= 2) {
                $mensaje = "❌ *Cotización rechazada*\n\nEl cliente ha rechazado tu segunda cotización. Has alcanzado el límite de intentos para esta solicitud.";
            } else {
                $mensaje = "❌ *Cotización rechazada*\n\nEl cliente ha rechazado tu cotización. Puedes enviar una nueva propuesta con diferentes condiciones si lo deseas (tienes 1 intento más).";
            }

            LogMensajeria::create([
                'id_canal'             => $canal->id_canal,
                'id_remitente_usuario' => Auth::id(),
                'cuerpo_mensaje'       => $mensaje,
                'timestamp_envio'      => now(),
                'is_read'              => false,
            ]);
        }

        return redirect()->back()->with('success', 'Propuesta rechazada.');
    }

    public function acceptByChambeador($id)
    {
        $propuesta = PropuestaCotizacion::findOrFail($id);
        $solicitud = $propuesta->solicitud;

        if ($propuesta->id_tecnico_usuario !== Auth::id()) {
            abort(403);
        }

        if (!$propuesta->enviado_por_cliente || $propuesta->id_estatus_propuesta != 1) {
            return redirect()->back()->with('error', 'Esta oferta no puede ser aceptada.');
        }

        DB::beginTransaction();
        try {
            $propuesta->update(['id_estatus_propuesta' => 2]);
            $solicitud->update([
                'id_tecnico_usuario'   => Auth::id(),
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
                    'id_canal'             => $canal->id_canal,
                    'id_remitente_usuario' => Auth::id(),
                    'cuerpo_mensaje'       => "✅ *¡He aceptado tu oferta!*\n\nComenzaré a trabajar en tu solicitud pronto. ¡Hablemos por aquí para los detalles!",
                    'timestamp_envio'      => now(),
                    'is_read'              => false,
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

    /**
     * Cancela/Elimina una propuesta por parte del Chambeador.
     */
    public function cancelarPropuesta($id)
    {
        $propuesta = PropuestaCotizacion::findOrFail($id);

        if ($propuesta->id_tecnico_usuario !== Auth::id()) {
            abort(403);
        }

        try {
            // Eliminar la propuesta
            $propuesta->delete();
            return redirect()->route('chambeador.mis-trabajos')->with('success', 'Propuesta cancelada y eliminada exitosamente.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error al cancelar propuesta:', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Ocurrió un error al cancelar la propuesta.');
        }
    }

}