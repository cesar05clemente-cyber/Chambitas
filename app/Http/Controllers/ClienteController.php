<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Modules\ServicesAndProposals\Models\SolicitudServicio;
use App\Modules\ServicesAndProposals\Models\PropuestaCotizacion;
use Illuminate\Support\Facades\Auth;
use App\Services\FirebaseService;
use App\Models\User;
use App\Models\ExpedienteTecnico;

class ClienteController extends Controller
{
    protected $firebaseService;

    public function __construct(FirebaseService $firebaseService)
    {
        $this->firebaseService = $firebaseService;
    }
    /**
     * Dashboard principal del cliente (actualmente redirige a mis-solicitudes)
     * En el futuro deberÃa ser un dashboard real con resumen.
     */
    public function dashboard()
    {
        return view('cliente.dashboard');
    }

    public function chambitasCercanas()
    {
        // Rol 2 = Chambeador
        $chambeadores = User::where('id_rol', 2)
            ->with(['kycVerification']) // PodrÃamos agregar expediente si existtiera relaciÃ³n en User
            ->get();

        return view('cliente.chambitas-cercanas', compact('chambeadores'));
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
            // Agrega aquÃ cualquier otro campo que quieras vaciar
        ]);

        return back()->with('success', 'Perfil vaciado. Ahora puedes rellenarlo manualmente.');
    }

    public function misSolicitudes()
    {
        $solicitudes = SolicitudServicio::where('id_cliente_usuario', Auth::id())
            ->with(['categoria', 'estatus', 'propuestas.tecnico'])
            ->orderBy('fecha_creacion', 'desc')
            ->get();

        return view('cliente.mis-solicitudes', compact('solicitudes'));
    }

    public function verPerfilChambeador($id)
    {
        $chambeador = User::where('id_rol', 2)
            ->with(['expediente', 'kycVerification'])
            ->findOrFail($id);

        return view('cliente.chambeadores-cercanos', compact('chambeador'));
    }

    public function crearPropuesta($chambeadorId)
    {
        // Mock Data: Datos de la oferta original para contra-ofertar
        $oferta = [
            'id' => 101, // ID de la oferta original
            'chambeador' => [
                'id' => $chambeadorId,
                'nombre' => 'Juan PÃ©rez',
            ],
            'solicitud' => [
                'titulo' => 'ReparaciÃ³n de Fuga de Agua',
            ],
            'precio_original' => 120.00,
            'tiempo_original' => '2 Horas'
        ];

        return view('cliente.propuesta-cliente', compact('oferta'));
    }

    // ✅ MODIFICADO: Ahora usa datos reales de BD en lugar de mock
    public function verOferta($solicitudId)
    {
        $solicitud = SolicitudServicio::where('id_solicitud', $solicitudId)
            ->where('id_cliente_usuario', Auth::id())
            ->with(['propuestas.tecnico', 'categoria'])
            ->firstOrFail();

        $propuestas = $solicitud->propuestas()
            ->with('tecnico')
            ->whereIn('id_estatus_propuesta', [1, 2, 4, 5])
            ->get();

        return view('cliente.oferta-chambeador', compact('solicitud', 'propuestas'));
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
            'telefono_movil.regex' => 'El telÃ©fono debe tener exactamente 10 dÃgitos numÃ©ricos.',
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $this->firebaseService->uploadFile($request->file('avatar'), 'avatars');
        } else {
            unset($validated['avatar']);
        }

        Auth::user()->update($validated);

        return redirect()->route('cliente.miperfil')
            ->with('success', 'Â¡Perfil actualizado correctamente!');
    }

    public function contactarChambeador($id)
    {
        $chambeador = User::where('id_rol', 2)->findOrFail($id);
        $userId = Auth::id();

        // 1. Buscamos si ya existe una "Consulta Directa" activa con este tÃ©cnico
        $solicitud = SolicitudServicio::where('id_cliente_usuario', $userId)
            ->where('id_tecnico_usuario', $id)
            ->where('titulo_problema', 'like', 'Consulta Directa%')
            ->whereIn('id_estatus_solicitud', [1, 2, 3]) // Pendiente, Activa, En Proceso
            ->first();

        // 2. Si no existe, creamos una nueva para anclar el chat
        if (!$solicitud) {
            $solicitud = SolicitudServicio::create([
                'id_cliente_usuario' => $userId,
                'id_tecnico_usuario' => $id,
                'id_categoria_servicio' => 1, // Por defecto PlomerÃa o General
                'titulo_problema' => "Consulta Directa con " . $chambeador->nombre_completo,
                'descripcion_detallada' => "Chat iniciado directamente desde el listado de chambeadores.",
                'id_estatus_solicitud' => 1, // Pendiente
                'fecha_creacion' => now(),
            ]);
        }

        // 3. Redirigimos al flujo de inicio de chat
        return redirect()->route('cliente.chat.iniciar', $solicitud->id_solicitud);
    }
}