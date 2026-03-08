<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Modules\ServicesAndProposals\Models\SolicitudServicio;
use Illuminate\Support\Facades\Auth;
use App\Services\FirebaseService;

class ClienteController extends Controller
{
    protected $firebaseService;

    public function __construct(FirebaseService $firebaseService)
    {
        $this->firebaseService = $firebaseService;
    }
    /**
     * Dashboard principal del cliente (actualmente redirige a mis-solicitudes)
     * En el futuro debería ser un dashboard real con resumen.
     */
    public function dashboard()
    {
        return view('cliente.dashboard');
    }

    public function chambitasCercanas()
    {
        return view('cliente.chambitas-cercanas');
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

    public function misSolicitudes()
    {
        $solicitudes = SolicitudServicio::where('id_cliente_usuario', Auth::id())
            ->with(['categoria', 'estatus'])
            ->orderBy('fecha_creacion', 'desc')
            ->get();

        return view('cliente.mis-solicitudes', compact('solicitudes'));
    }

    public function verPerfilChambeador($id)
    {
        // TODO: Fetch chambeador data using $id
        return view('cliente.chambeadores-cercanos'); // Nombre de vista confuso, pero es lo que hay
    }

    public function crearPropuesta($chambeadorId)
    {
        // Mock Data: Datos de la oferta original para contra-ofertar
        $oferta = [
            'id' => 101, // ID de la oferta original
            'chambeador' => [
                'id' => $chambeadorId,
                'nombre' => 'Juan Pérez',
            ],
            'solicitud' => [
                'titulo' => 'Reparación de Fuga de Agua',
            ],
            'precio_original' => 120.00,
            'tiempo_original' => '2 Horas'
        ];

        return view('cliente.propuesta-cliente', compact('oferta'));
    }

    public function verOferta($solicitudId)
    {
        // Mock Data: Una oferta específica de un chambeador
        $oferta = [
            'id' => 101,
            'chambeador' => [
                'nombre' => 'Juan Pérez',
                'puntuacion' => 4.8
            ],
            'solicitud' => [
                'titulo' => 'Reparación de Fuga de Agua',
                'descripcion' => 'Necesito un plomero urgente para fuga de agua en el baño del segundo piso.'
            ],
            'descripcion_propuesta' => 'Hola, tengo experiencia en este tipo de fugas. Puedo ir hoy mismo con mi herramienta.',
            'tiempo_espera' => '2 Horas',
            'precio' => 120.00
        ];

        return view('cliente.oferta-chambeador', compact('oferta'));
    }

    public function mensajes()
    {
        return view('cliente.mensajes');
    }

    public function miPerfil()
    {
        $user = Auth::user();
        return view('cliente.miperfil', compact('user'));
    }

    public function editarPerfil()
    {
        $user = Auth::user();
        return view('cliente.editar-perfil', compact('user'));
    }

    public function updatePerfil(Request $request)
    {
        $validated = $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'telefono_movil' => ['required', 'regex:/^[0-9]{10}$/'],
            'descripcion' => 'nullable|string',
            'avatar' => 'nullable|image|max:2048',
            'ubicacion_nombre' => 'nullable|string|max:255',
            'coordenada_latitud' => 'nullable|numeric',
            'coordenada_longitud' => 'nullable|numeric',
        ], [
            'telefono_movil.regex' => 'El teléfono debe tener exactamente 10 dígitos numéricos.',
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $this->firebaseService->uploadFile($request->file('avatar'), 'avatars');
        } else {
            unset($validated['avatar']);
        }

        Auth::user()->update($validated);

        return redirect()->route('cliente.miperfil')
            ->with('success', '¡Perfil actualizado correctamente!');
    }
}
