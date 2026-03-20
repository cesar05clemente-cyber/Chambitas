<?php

namespace App\Modules\ServicesAndProposals\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Modules\ServicesAndProposals\Models\SolicitudServicio;
use App\Modules\ServicesAndProposals\Models\CategoriaServicio;
use App\Modules\ServicesAndProposals\Models\EstatusSolicitud;
use Illuminate\Support\Facades\Auth;

class ServiceRequestController extends Controller
{
    /**
     * Muestra el formulario para crear una nueva solicitud de servicio.
     */
    public function create()
    {
        $categorias = CategoriaServicio::all();
        return view('cliente.crear-solicitud', compact('categorias'));
    }

    /**
     * Almacena la nueva solicitud en la base de datos.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:40',
            'categoria' => 'required|exists:catalogo_servicios_oficio,id_categoria',
            'descripcion' => 'required|string',
            'fecha_requerida' => 'required|date_format:Y-m-d H:i',
            'latitud' => 'required|numeric',
            'longitud' => 'required|numeric',
        ]);

        // Formatear fecha requerida en español
        app()->setLocale('es');
        $tz = 'America/Mexico_City';
        $fechaReq = \Carbon\Carbon::parse($validated['fecha_requerida'], $tz);
        $fechaFormat = $fechaReq->format('Y-m-d H:i');

        $descripcionFull = $validated['descripcion'] . "\n\nFecha requerida: " . $fechaFormat;

        // Buscar estatus inicial (asumimos ID 1 o buscamos por nombre 'Pendiente' o 'Abierta')
        // Por robustez, intentamos buscar 'Pendiente', si no, usamos 1.
        $estatus = EstatusSolicitud::where('nombre_estatus', 'LIKE', '%Pendiente%')->first();
        $estatusId = $estatus ? $estatus->id_estatus : 1;

        \Illuminate\Support\Facades\Log::info('Nueva Solicitud Creada:', ['cliente_id' => Auth::id(), 'titulo' => $validated['titulo']]);

        SolicitudServicio::create([
            'id_cliente_usuario' => Auth::id(),
            'id_categoria_servicio' => $validated['categoria'],
            'titulo_problema' => $validated['titulo'],
            'descripcion_detallada' => $descripcionFull,
            'coordenada_latitud' => $validated['latitud'],
            'coordenada_longitud' => $validated['longitud'],
            'id_estatus_solicitud' => $estatusId,
            'fecha_creacion' => now(),
        ]);

        return redirect()->route('cliente.mis-solicitudes')->with('success', '¡Solicitud publicada correctamente!');
    }

    /**
     * Muestra el formulario para editar una solicitud existente.
     */
    public function edit($id)
    {
        $solicitud = SolicitudServicio::findOrFail($id);

        // Ensure only the owner can edit
        if ($solicitud->id_cliente_usuario !== Auth::id()) {
            abort(403, 'No tienes permiso para editar esta solicitud.');
        }

        // Verificar estatus: Solo se puede editar si está Pendiente (1)
        if ($solicitud->id_estatus_solicitud !== 1) {
            return redirect()->route('cliente.mis-solicitudes')
                ->with('error', 'No puedes editar una solicitud que ya ha sido aceptada o procesada.');
        }

        $categorias = CategoriaServicio::all();
        return view('cliente.crear-solicitud', compact('categorias', 'solicitud'));
    }

    /**
     * Actualiza la solicitud en la base de datos.
     */
    public function update(Request $request, $id)
    {
        $solicitud = SolicitudServicio::findOrFail($id);

        if ($solicitud->id_cliente_usuario !== Auth::id()) {
            abort(403, 'No tienes permiso para editar esta solicitud.');
        }

        // Verificar estatus: Solo se puede actualizar si está Pendiente (1)
        if ($solicitud->id_estatus_solicitud !== 1) {
            return redirect()->route('cliente.mis-solicitudes')
                ->with('error', 'No puedes modificar una solicitud que ya ha sido aceptada o procesada.');
        }

        $validated = $request->validate([
            'titulo' => 'required|string|max:40',
            'categoria' => 'required|exists:catalogo_servicios_oficio,id_categoria',
            'descripcion' => 'required|string',
            'fecha_requerida' => 'required|date_format:Y-m-d H:i',
            'latitud' => 'required|numeric',
            'longitud' => 'required|numeric',
        ]);

        // Limpiar descripción vieja de "Fecha requerida" si existe
        $descLimpia = preg_replace('/\n\nFecha requerida: .*$/s', '', $validated['descripcion']);

        // Formatear nueva fecha
        app()->setLocale('es');
        $tz = 'America/Mexico_City';
        $fechaReq = \Carbon\Carbon::parse($validated['fecha_requerida'], $tz);
        $fechaFormat = $fechaReq->format('Y-m-d H:i');

        $descripcionFull = $descLimpia . "\n\nFecha requerida: " . $fechaFormat;

        $solicitud->update([
            'id_categoria_servicio' => $validated['categoria'],
            'titulo_problema' => $validated['titulo'],
            'descripcion_detallada' => $descripcionFull,
            'coordenada_latitud' => $validated['latitud'],
            'coordenada_longitud' => $validated['longitud'],
            // Se asume que no cambiamos el estatus ni la fecha de creación al editar
        ]);

        \Illuminate\Support\Facades\Log::info('Solicitud Editada:', ['solicitud_id' => $id, 'cliente_id' => Auth::id()]);

        return redirect()->route('cliente.mis-solicitudes')->with('success', '¡Solicitud actualizada correctamente!');
    }

    /**
     * Muestra el detalle de una solicitud específica.
     */
    public function show($id)
    {
        $solicitud = SolicitudServicio::with(['cliente', 'categoria', 'estatus'])->findOrFail($id);
        return view('cliente.detalle-solicitud', compact('solicitud'));
    }

    /**
     * Elimina una solicitud de servicio y sus registros relacionados.
     */
    public function destroy($id)
    {
        $solicitud = SolicitudServicio::findOrFail($id);

        // Ensure only the owner can delete the request
        if ($solicitud->id_cliente_usuario !== Auth::id()) {
            abort(403, 'No tienes permiso para eliminar esta solicitud.');
        }

        // Verificar estatus: Solo se puede eliminar/cancelar si está Pendiente (1)
        if ($solicitud->id_estatus_solicitud !== 1) {
            return redirect()->route('cliente.mis-solicitudes')
                ->with('error', 'No puedes eliminar una solicitud que ya tiene un técnico asignado o ha finalizado.');
        }

        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            // Find related channels to delete their messages
            $canales = \App\Models\CanalChat::where('id_solicitud', $id)->get();
            foreach ($canales as $canal) {
                // Delete messages in those channels
                \App\Models\LogMensajeria::where('id_canal', $canal->id_canal)->delete();
                $canal->delete();
            }

            // Delete proposals associated with this request
            \App\Modules\ServicesAndProposals\Models\PropuestaCotizacion::where('id_solicitud', $id)->delete();

            // Finally, delete the request
            $solicitud->delete();

            \Illuminate\Support\Facades\DB::commit();

            \Illuminate\Support\Facades\Log::info('Solicitud Eliminada:', ['solicitud_id' => $id, 'cliente_id' => Auth::id()]);

            return redirect()->route('cliente.mis-solicitudes')->with('success', 'La solicitud y toda su información ha sido eliminada correctamente.');

        }
        catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Error eliminando solicitud:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->route('cliente.mis-solicitudes')->with('error', 'Ocurrió un error al intentar eliminar la solicitud. Por favor intenta más tarde.');
        }
    }
}
