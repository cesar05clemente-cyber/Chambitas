<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChambeadorController extends Controller
{
    public function dashboard()
    {
        return view('chambeador.dashboard');
    }

    public function servicios()
    {
        // Obtener solicitudes con estatus 1 (Pendiente) o 2 (Activa/Abierta)
        $solicitudes = \App\Modules\ServicesAndProposals\Models\SolicitudServicio::with('categoria')
                        ->where('id_estatus_solicitud', 1) 
                        ->orWhere('id_estatus_solicitud', 2)
                        ->orderBy('fecha_creacion', 'desc')
                        ->get();

        return view('chambeador.servicios', compact('solicitudes'));
    }

    public function mostrarDetalle($id)
    {
        // Mock data loading
        return view('chambeador.detalle-servicio');
    }

    public function resetProfile()
{
    $user = Auth::user();
    $user->update([
        'nombre' => null,
        'apellidos' => null,
        'telefono' => null,
        'biografia' => null,
        'ubicacion' => null,
        // Agrega aquí cualquier otro campo que quieras vaciar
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

    public function modificarPropuesta($id)
    {
        // Mock Data (Simulando una propuesta existente)
        $propuesta = [
            'id' => $id,
            'precio' => 100.00,
            'tiempo_cantidad' => 3,
            'tiempo_unidad' => 'horas',
            'descripcion' => 'Hola, puedo ir en una hora. Tengo las herramientas necesarias.',
            'solicitud' => [
                'id' => 1,
                'titulo' => 'Necesito un plomero urgente',
                'presupuesto' => 120.00
            ]
        ];
        return view('chambeador.modificarpropuesta', compact('propuesta'));
    }

    public function aceptarChambero()
    {
        // TODO: Validate logic location (This might belong to ClienteController or shared)
        return view('chambeador.aceptarchambero');
    }

    public function generarPropuesta($id)
    {
        // Mock Data (Simulando lo que vendría de la BD)
        $solicitud = [
            'id' => $id,
            'titulo' => 'Necesito un plomero urgente',
            'categoria' => 'Reparaciones del Hogar',
            'presupuesto' => 120.00
        ];
        return view('chambeador.generarpropuesta', compact('solicitud'));
    }
    public function buscarChamba()
    {
        // Obtener solicitudes con estatus 1 (Pendiente) o 2 (Activa/Abierta) y que NO estén asignadas a este chambeador ya (opcional)
        // Asumiendo estatus 1 = Pendiente
        $solicitudes = \App\Modules\ServicesAndProposals\Models\SolicitudServicio::with('categoria')
                        ->where('id_estatus_solicitud', 1) 
                        ->orWhere('id_estatus_solicitud', 2)
                        ->orderBy('fecha_creacion', 'desc')
                        ->get();

        return view('chambeador.buscar', compact('solicitudes'));
    }
}
