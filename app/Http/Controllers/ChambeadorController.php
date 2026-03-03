<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
// Importamos los modelos necesarios para que las consultas funcionen
use App\Modules\ServicesAndProposals\Models\SolicitudServicio;
use App\Modules\ServicesAndProposals\Models\PropuestaCotizacion;

class ChambeadorController extends Controller
{
    public function dashboard()
    {
        return view('chambeador.dashboard');
    }

    /**
     * Muestra los servicios disponibles (general).
     */
    public function servicios()
    {
        // Obtener solicitudes con estatus 1 (Pendiente) o 2 (Activa/Abierta)
        $solicitudes = SolicitudServicio::with('categoria')
                        ->whereIn('id_estatus_solicitud', [1, 2])
                        ->orderBy('fecha_creacion', 'desc')
                        ->get();

        return view('chambeador.servicios', compact('solicitudes'));
    }

    /**
     * Muestra el detalle real de una solicitud.
     */
    public function mostrarDetalle($id)
    {
        $solicitud = SolicitudServicio::with(['categoria', 'cliente'])->findOrFail($id);
        return view('chambeador.detalle-servicio', compact('solicitud'));
    }

    /**
     * Limpia el perfil del usuario (Corregido con Auth).
     */
    public function resetProfile()
    {
        $user = Auth::user();
        $user->update([
            'nombre' => null,
            'apellidos' => null,
            'telefono' => null,
            'biografia' => null,
            'ubicacion' => null,
        ]);

        return back()->with('success', 'Perfil vaciado. Ahora puedes rellenarlo manualmente.');
    }

    public function propuestas()
    {
        return view('chambeador.propuestas');
    }

    public function mensajes()
    {
        return view('chambeador.mensajes');
    }

    public function miPerfil()
    {
        return view('chambeador.miperfil');
    }

    public function editarPerfil()
    {
        return view('chambeador.miperfiledit');
    }

    /**
     * Carga los datos reales para modificar una propuesta existente.
     */
    public function modificarPropuesta($id)
    {
        // Buscamos la propuesta real en la base de datos
        $propuestaObj = PropuestaCotizacion::with('solicitud')->findOrFail($id);

        // Mantenemos la estructura que esperaba tu vista pero con datos reales
        $propuesta = [
            'id' => $propuestaObj->id_propuesta,
            'precio' => $propuestaObj->monto_presupuestado,
            'descripcion' => $propuestaObj->comentario_propuesta,
            'solicitud' => [
                'id' => $propuestaObj->solicitud->id_solicitud,
                'titulo' => $propuestaObj->solicitud->titulo_problema,
                'presupuesto' => $propuestaObj->solicitud->presupuesto_estimado ?? 0
            ]
        ];

        return view('chambeador.modificarpropuesta', compact('propuesta'));
    }

    public function aceptarChambero()
    {
        // TODO: Validar si esto pertenece aquí o al ClienteController
        return view('chambeador.aceptarchambero');
    }

    /**
     * Prepara el formulario de propuesta con los datos reales de la solicitud.
     */
    public function generarPropuesta($id)
    {
        // IMPORTANTE: Ya no es Mock, ahora busca la solicitud real para que el ID sea correcto
        $solicitudReal = SolicitudServicio::findOrFail($id);
        
        $solicitud = [
            'id' => $solicitudReal->id_solicitud,
            'titulo' => $solicitudReal->titulo_problema,
            'categoria' => $solicitudReal->categoria->nombre_servicio ?? 'General',
            'presupuesto' => $solicitudReal->presupuesto_estimado ?? 0
        ];

        return view('chambeador.generarpropuesta', compact('solicitud'));
    }

    /**
     * Vista principal de búsqueda de trabajo (Usada en buscar.blade.php).
     */
    public function buscarChamba()
    {
        // Cargamos las solicitudes con sus propuestas para que el Blade pueda verificar si ya participamos
        $solicitudes = SolicitudServicio::with(['categoria', 'propuestas'])
                        ->whereIn('id_estatus_solicitud', [1, 2])
                        ->orderBy('fecha_creacion', 'desc')
                        ->get();

        return view('chambeador.buscar', compact('solicitudes'));
    }
}