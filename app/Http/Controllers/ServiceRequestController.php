<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\SolicitudServicio;
use App\Models\CategoriaServicio;
use App\Models\EstatusSolicitud;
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
            'titulo' => 'required|string|max:200',
            'categoria' => 'required|exists:catalogo_servicios_oficio,id_categoria',
            'descripcion' => 'required|string',
            'latitud' => 'required|numeric',
            'longitud' => 'required|numeric',
        ]);

        // Buscar estatus inicial (asumimos ID 1 o buscamos por nombre 'Pendiente' o 'Abierta')
        // Por robustez, intentamos buscar 'Pendiente', si no, usamos 1.
        $estatus = EstatusSolicitud::where('nombre_estatus', 'LIKE', '%Pendiente%')->first();
        $estatusId = $estatus ? $estatus->id_estatus : 1;

        SolicitudServicio::create([
            'id_cliente_usuario' => Auth::id(),
            'id_categoria_servicio' => $validated['categoria'],
            'titulo_problema' => $validated['titulo'],
            'descripcion_detallada' => $validated['descripcion'],
            'coordenada_latitud' => $validated['latitud'],
            'coordenada_longitud' => $validated['longitud'],
            'id_estatus_solicitud' => $estatusId,
            'fecha_creacion' => now(),
        ]);

        return redirect()->route('cliente.mis-solicitudes')->with('success', '¡Solicitud publicada correctamente!');
    }

    /**
     * Muestra el detalle de una solicitud específica.
     */
    public function show($id)
    {
        $solicitud = SolicitudServicio::with(['cliente', 'categoria', 'estatus'])->findOrFail($id);
        return view('cliente.detalle-solicitud', compact('solicitud'));
    }
}
