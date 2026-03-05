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
        $solicitudes = SolicitudServicio::with(['categoria', 'propuestas'])
            ->whereIn('id_estatus_solicitud', [1, 2])
            ->orderBy('fecha_creacion', 'desc')
            ->get();

        $categoriaConfig = [
            'Plomería'     => ['border' => '#0284C7', 'bg' => '#e0f2fe', 'text' => '#0369a1', 'icon' => 'droplets'],
            'Electricidad' => ['border' => '#D97706', 'bg' => '#fef3c7', 'text' => '#92400e', 'icon' => 'zap'],
            'Carpintería'  => ['border' => '#92400E', 'bg' => '#fef4e4', 'text' => '#78350f', 'icon' => 'hammer'],
            'Albañilería'  => ['border' => '#475569', 'bg' => '#f1f5f9', 'text' => '#334155', 'icon' => 'layers'],
            'Pintura'      => ['border' => '#7C3AED', 'bg' => '#ede9fe', 'text' => '#5b21b6', 'icon' => 'paintbrush'],
            'Jardinería'   => ['border' => '#16A34A', 'bg' => '#dcfce7', 'text' => '#15803d', 'icon' => 'leaf'],
            'Limpieza'     => ['border' => '#EC4899', 'bg' => '#fce7f3', 'text' => '#9d174d', 'icon' => 'sparkles'],
            'Mecánica'     => ['border' => '#EA580C', 'bg' => '#fff0e6', 'text' => '#c2410c', 'icon' => 'wrench'],
            'Tecnología'   => ['border' => '#0D9488', 'bg' => '#ccfbf1', 'text' => '#0f766e', 'icon' => 'monitor'],
            'Herrería'     => ['border' => '#64748B', 'bg' => '#f8fafc', 'text' => '#475569', 'icon' => 'settings'],
            'Cerrajería'   => ['border' => '#B45309', 'bg' => '#fef9c3', 'text' => '#92400e', 'icon' => 'key-round'],
        ];

        $categoriaDefault = ['border' => '#6B7280', 'bg' => '#F3F4F6', 'text' => '#374151', 'icon' => 'briefcase'];

        return view('chambeador.servicios', compact('solicitudes', 'categoriaConfig', 'categoriaDefault'));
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
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $user->update([
            'nombre_completo' => null,
            'telefono_movil'  => null,
            'oficio'          => null,
            'avatar'          => null,
            'descripcion'     => null,
            'ubicacion_nombre'=> null,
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