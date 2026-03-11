<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ResenaValoracion;
use App\Modules\ServicesAndProposals\Models\SolicitudServicio;

class CalificacionController extends Controller
{
    /**
     * Muestra el formulario de calificación.
     * Accesible para cliente (califica al chambeador) Y chambeador (califica al cliente).
     * Solo disponible cuando la chambita está finalizada (estatus 9).
     */
    public function create($idSolicitud)
    {
        $solicitud = SolicitudServicio::with(['tecnico', 'cliente'])->findOrFail($idSolicitud);
        $userId    = Auth::id();
        $userRole  = Auth::user()->id_rol; // 2 = chambeador, 3 = cliente

        // Verificar que el usuario es parte de esta chambita
        $esCliente     = $solicitud->id_cliente_usuario === $userId;
        $esChambeador  = $solicitud->id_tecnico_usuario === $userId;

        if (!$esCliente && !$esChambeador) {
            abort(403, 'No tienes permiso para calificar esta chambita.');
        }

        // Solo se puede calificar cuando está finalizada (estatus 9)
        if ($solicitud->id_estatus_solicitud !== 9) {
            return redirect()->back()->with('error', 'Solo puedes calificar cuando la chambita está finalizada.');
        }

        // Determinar el tipo_evaluador según el rol
        $tipoEvaluador = $esCliente ? 'cliente' : 'chambeador';

        // Verificar que no haya calificado ya con este rol
        $yaCalifico = ResenaValoracion::where('id_solicitud', $idSolicitud)
            ->where('tipo_evaluador', $tipoEvaluador)
            ->exists();

        if ($yaCalifico) {
            return redirect()->back()->with('error', 'Ya calificaste esta chambita.');
        }

        // El evaluado depende del rol:
        // - Cliente evalúa → al técnico
        // - Chambeador evalúa → al cliente
        $evaluado = $esCliente ? $solicitud->tecnico : $solicitud->cliente;

        return view('compartido.calificar', compact('solicitud', 'evaluado', 'esCliente', 'tipoEvaluador'));
    }

    /**
     * Guarda la calificación — funciona para ambos roles.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_solicitud'         => 'required|exists:solicitudes_servicio,id_solicitud',
            'id_tecnico_usuario'   => 'required|exists:usuarios_sistema,id_usuario',
            'id_cliente_evaluador' => 'required|exists:usuarios_sistema,id_usuario',
            'tipo_evaluador'       => 'required|in:cliente,chambeador',
            'puntuacion_estrellas' => 'required|integer|min:1|max:5',
            'comentario_feedback'  => 'nullable|string|max:500',
        ], [
            'puntuacion_estrellas.min'      => 'Debes seleccionar al menos 1 estrella.',
            'puntuacion_estrellas.required' => 'Por favor selecciona una puntuación.',
        ]);

        $solicitud = SolicitudServicio::findOrFail($request->id_solicitud);
        $userId    = Auth::id();

        // Verificar que el usuario es parte de esta chambita
        $esCliente    = $solicitud->id_cliente_usuario === $userId;
        $esChambeador = $solicitud->id_tecnico_usuario === $userId;

        if (!$esCliente && !$esChambeador) {
            abort(403);
        }

        // Verificar que el tipo_evaluador coincide con el rol real del usuario
        $tipoEsperado = $esCliente ? 'cliente' : 'chambeador';
        if ($request->tipo_evaluador !== $tipoEsperado) {
            abort(403, 'Tipo de evaluador no válido.');
        }

        // Evitar duplicados por rol
        $yaCalifico = ResenaValoracion::where('id_solicitud', $request->id_solicitud)
            ->where('tipo_evaluador', $request->tipo_evaluador)
            ->exists();

        if ($yaCalifico) {
            return redirect()->back()->with('error', 'Ya calificaste esta chambita.');
        }

        ResenaValoracion::create([
            'id_solicitud'         => $request->id_solicitud,
            'id_tecnico_usuario'   => $request->id_tecnico_usuario,
            'id_cliente_evaluador' => $request->id_cliente_evaluador,
            'tipo_evaluador'       => $request->tipo_evaluador,
            'puntuacion_estrellas' => $request->puntuacion_estrellas,
            'comentario_feedback'  => $request->comentario_feedback,
        ]);

        // Redirigir según rol
        if ($esCliente) {
            return redirect()->route('cliente.mis-solicitudes')
                ->with('success', '¡Gracias por tu calificación!');
        } else {
            return redirect()->route('chambeador.dashboard')
                ->with('success', '¡Gracias por tu calificación!');
        }
    }
}