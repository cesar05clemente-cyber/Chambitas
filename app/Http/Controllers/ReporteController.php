<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ReporteUsuario;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ReporteController extends Controller
{
    /**
     * Almacenar un nuevo reporte de usuario en la base de datos enviados desde el Modal Frontend.
     */
    public function store(Request $request)
    {
        try {
            // Validamos que la información del frontend venga completa
            $request->validate([
                'id_reportado' => 'required|integer|exists:usuarios_sistema,id_usuario',
                'categoria' => 'required|string|max:255',
                'descripcion' => 'nullable|string|max:1000',
                'id_solicitud' => 'nullable|integer' // Opcional, dependiendo de si se abre desde un chat vinculado a un trabajo
            ]);

            // No permitir auto-reporte
            if (Auth::id() == $request->id_reportado) {
                return response()->json([
                    'success' => false,
                    'message' => 'No puedes reportarte a ti mismo.'
                ], 400);
            }

            // Evitar spam: Si ya reportó a este usuario y sigue pendiente
            $reporteExistente = ReporteUsuario::where('id_reportador', Auth::id())
                ->where('id_reportado', $request->id_reportado)
                ->where('estado', 'pendiente')
                ->first();

            if ($reporteExistente) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ya tienes un reporte pendiente para este usuario. Nuestro equipo está revisándolo.'
                ], 400);
            }

            // Guarda en la base de datos (se usa para Admin panel / tabla reportes_usuarios)
            ReporteUsuario::create([
                'id_reportador' => Auth::id(),
                'id_reportado'  => $request->id_reportado,
                'id_solicitud'  => $request->id_solicitud ?: null,
                'categoria'     => $request->categoria,
                'descripcion'   => $request->descripcion,
                'estado'        => 'pendiente',
            ]);

            // Respuesta para el modal
            return response()->json([
                'success' => true, 
                'message' => 'Tu reporte se envió confidencialmente y será revisado en menos de 48 hrs.'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación: ' . $e->validator->errors()->first()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error registrando reporte de usuario: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Ha ocurrido un error inesperado al procesar tu reporte. Por favor intenta de nuevo.'
            ], 500);
        }
    }
}
