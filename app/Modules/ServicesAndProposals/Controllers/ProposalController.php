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
     * Además crea el canal privado y envía un mensaje automático.
     */
    public function store(Request $request)
    {
        $request->validate([
            'solicitud_id'    => 'required|exists:solicitudes_servicio,id_solicitud',
            'precio'          => 'required|numeric|min:1',
            'tiempo_cantidad' => 'required|integer|min:1',
            'tiempo_unidad'   => 'required|in:horas,dias,semanas',
            'descripcion'     => 'required|string|max:1000',
        ]);

        $userId     = Auth::id();
        $solicitudId = $request->solicitud_id;

        // Verificar que la solicitud existe
        $solicitud = SolicitudServicio::findOrFail($solicitudId);

        // Evitar que el cliente de la solicitud envíe propuesta a su propia solicitud
        if ($solicitud->id_cliente_usuario == $userId) {
            return redirect()->back()->with('error', 'No puedes enviar una propuesta a tu propia solicitud.');
        }

        // Evitar propuestas duplicadas
        $yaEnvio = PropuestaCotizacion::where('id_solicitud', $solicitudId)
            ->where('id_tecnico_usuario', $userId)
            ->whereIn('id_estatus_propuesta', [1, 2, 4, 5])
            ->exists();

        if ($yaEnvio) {
            return redirect()->route('chambeador.propuestas')
                ->with('error', 'Ya enviaste una propuesta para esta solicitud.');
        }

        DB::beginTransaction();
        try {
            // 1. Guardar la propuesta
            $tiempo = $request->tiempo_cantidad . ' ' . $request->tiempo_unidad;
            $comentario = $request->descripcion . "\n\nTiempo estimado: " . $tiempo;

            $propuesta = PropuestaCotizacion::create([
                'id_solicitud'         => $solicitudId,
                'id_tecnico_usuario'   => $userId,
                'monto_presupuestado'  => $request->precio,
                'comentario_propuesta' => $comentario,
                'id_estatus_propuesta' => 1, // Pendiente
            ]);

            // 2. Crear canal privado (id_solicitud + id_tecnico_usuario)
            $canal = CanalChat::firstOrCreate([
                'id_solicitud'       => $solicitudId,
                'id_tecnico_usuario' => $userId,
            ]);

            // 3. Enviar mensaje automático con los detalles de la cotización
            $nombreChambeador = Auth::user()->nombre_completo ?? 'El chambeador';
            $mensajeAuto = "💼 *Nueva cotización recibida*\n\n"
                . "💰 Monto: $" . number_format($request->precio, 2) . "\n"
                . "⏱ Tiempo estimado: {$tiempo}\n\n"
                . "📝 {$request->descripcion}\n\n"
                . "— Puedes responder aquí para negociar o hacer preguntas.";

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
                'id_estatus_solicitud' => 2, // En progreso
            ]);

            // Mensaje automático en el canal privado
            $canal = CanalChat::where('id_solicitud', $solicitud->id_solicitud)
                ->where('id_tecnico_usuario', $propuesta->id_tecnico_usuario)
                ->first();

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
     * Rechaza una propuesta.
     */
    public function reject($id)
    {
        $propuesta = PropuestaCotizacion::findOrFail($id);
        $solicitud = $propuesta->solicitud;

        if ($solicitud->id_cliente_usuario !== Auth::id()) {
            abort(403);
        }

        $propuesta->update(['id_estatus_propuesta' => 3]); // Rechazada

        return redirect()->back()->with('success', 'Propuesta rechazada.');
    }
}