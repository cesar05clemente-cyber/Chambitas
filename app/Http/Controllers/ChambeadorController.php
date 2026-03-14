<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
// Importamos los modelos necesarios para que las consultas funcionen
use App\Modules\ServicesAndProposals\Models\SolicitudServicio;
use App\Modules\ServicesAndProposals\Models\PropuestaCotizacion;
use App\Models\LogMensajeria;
use App\Models\CanalChat;
use App\Services\FirebaseService;

class ChambeadorController extends Controller
{
    protected $firebaseService;

    public function __construct(FirebaseService $firebaseService)
    {
        $this->firebaseService = $firebaseService;
    }

    public function dashboard()
    {
        $user = Auth::user();

        // Buscamos el último mensaje recibido por este chambeador en cualquiera de sus chats
        $ultimoMensaje = LogMensajeria::whereHas('canal', function ($query) use ($user) {
            $query->where('id_tecnico_usuario', $user->id_usuario)
                  ->orWhereHas('solicitud', function ($q) use ($user) {
                      $q->where('id_tecnico_usuario', $user->id_usuario);
                  });
        })
            ->where('id_remitente_usuario', '!=', $user->id_usuario)
            ->with('remitente')
            ->orderBy('timestamp_envio', 'desc')
            ->first();

        // Buscamos la última propuesta enviada por este chambeador
        $ultimaPropuesta = PropuestaCotizacion::where('id_tecnico_usuario', $user->id_usuario)
            ->with(['solicitud.cliente'])
            ->orderBy('id_propuesta', 'desc')
            ->first();

        // ✅ AGREGADO: Propuestas aceptadas pendientes de iniciar (para notificación)
        $propuestasAceptadas = PropuestaCotizacion::where('id_tecnico_usuario', $user->id_usuario)
            ->where('id_estatus_propuesta', 2)
            ->whereHas('solicitud', function ($q) {
                $q->where('id_estatus_solicitud', 2); // Activa = propuesta aceptada, trabajo no iniciado
            })
            ->with(['solicitud.cliente'])
            ->get();

        // ✅ AGREGADO: Conteo de chambitas completadas (confirmadas por el cliente = estatus 9)
        $chambitasCompletadas = SolicitudServicio::where('id_tecnico_usuario', $user->id_usuario)
            ->where('id_estatus_solicitud', 9)
            ->count();

        // ✅ AGREGADO: Ganancias del mes (Suma de propuestas aceptadas de trabajos finalizados este mes)
        $gananciasMes = PropuestaCotizacion::where('id_tecnico_usuario', $user->id_usuario)
            ->where('id_estatus_propuesta', 2) // Aceptada
            ->whereHas('solicitud', function ($q) {
                $q->where('id_estatus_solicitud', 9) // Finalizada
                  ->whereMonth('fecha_creacion', now()->month)
                  ->whereYear('fecha_creacion', now()->year);
            })
            ->sum('monto_presupuestado');

        // ✅ AGREGADO: Último trabajo completado (Estatus 4 o 9)
        $ultimoTrabajoCompletado = SolicitudServicio::where('id_tecnico_usuario', $user->id_usuario)
            ->whereIn('id_estatus_solicitud', [4, 9])
            ->with(['cliente'])
            ->orderBy('id_solicitud', 'desc')
            ->first();

        // ✅ AGREGADO: Conteo de mensajes no leídos (CHATS con mensajes sin leer)
        $mensajesNuevos = LogMensajeria::whereHas('canal', function ($query) use ($user) {
            $query->where('id_tecnico_usuario', $user->id_usuario)
                  ->orWhereHas('solicitud', function ($q) use ($user) {
                      $q->where('id_tecnico_usuario', $user->id_usuario);
                  });
        })
            ->where('id_remitente_usuario', '!=', $user->id_usuario)
            ->where('is_read', false)
            ->distinct('id_canal')
            ->count('id_canal');

        return view('chambeador.dashboard', compact('ultimoMensaje', 'ultimaPropuesta', 'propuestasAceptadas', 'chambitasCompletadas', 'gananciasMes', 'ultimoTrabajoCompletado', 'mensajesNuevos'));
    }

    /**
     * API: Devuelve actualizaciones para el polling del dashboard.
     */
    public function dashboardUpdates()
    {
        $user = Auth::user();

        $ultimoMensaje = LogMensajeria::whereHas('canal', function ($query) use ($user) {
            $query->where('id_tecnico_usuario', $user->id_usuario)
                  ->orWhereHas('solicitud', function ($q) use ($user) {
                      $q->where('id_tecnico_usuario', $user->id_usuario);
                  });
        })
            ->where('id_remitente_usuario', '!=', $user->id_usuario)
            ->with('remitente')
            ->orderBy('timestamp_envio', 'desc')
            ->first();

        $propuestasAceptadasCount = PropuestaCotizacion::where('id_tecnico_usuario', $user->id_usuario)
            ->where('id_estatus_propuesta', 2)
            ->whereHas('solicitud', function ($q) {
                $q->where('id_estatus_solicitud', 2);
            })
            ->count();

        $chambitasCompletadas = SolicitudServicio::where('id_tecnico_usuario', $user->id_usuario)
            ->where('id_estatus_solicitud', 9)
            ->count();

        $gananciasMes = PropuestaCotizacion::where('id_tecnico_usuario', $user->id_usuario)
            ->where('id_estatus_propuesta', 2)
            ->whereHas('solicitud', function ($q) {
                $q->where('id_estatus_solicitud', 9)
                  ->whereMonth('fecha_creacion', now()->month)
                  ->whereYear('fecha_creacion', now()->year);
            })
            ->sum('monto_presupuestado');

        $ultimoTrabajoCompletado = SolicitudServicio::where('id_tecnico_usuario', $user->id_usuario)
            ->whereIn('id_estatus_solicitud', [4, 9])
            ->with(['cliente'])
            ->orderBy('id_solicitud', 'desc')
            ->first();

        // ✅ AGREGADO: Conteo de mensajes no leídos (CHATS con mensajes sin leer)
        $mensajesNuevos = LogMensajeria::whereHas('canal', function ($query) use ($user) {
            $query->where('id_tecnico_usuario', $user->id_usuario)
                  ->orWhereHas('solicitud', function ($q) use ($user) {
                      $q->where('id_tecnico_usuario', $user->id_usuario);
                  });
        })
            ->where('id_remitente_usuario', '!=', $user->id_usuario)
            ->where('is_read', false)
            ->distinct('id_canal')
            ->count('id_canal');

        return response()->json([
            'ultimoMensaje' => $ultimoMensaje ? [
                'id' => $ultimoMensaje->id_mensaje,
                'nombre' => $ultimoMensaje->remitente->nombre_completo,
                'cuerpo' => \Illuminate\Support\Str::limit($ultimoMensaje->cuerpo_mensaje, 50, '...'),
                'tiempo' => $ultimoMensaje->timestamp_envio->diffForHumans(),
            ] : null,
            'propuestasAceptadasCount' => $propuestasAceptadasCount,
            'chambitasCompletadas' => $chambitasCompletadas,
            'gananciasMes' => number_format($gananciasMes, 2),
            'mensajesNuevos' => $mensajesNuevos,
            'ultimoTrabajoCompletado' => $ultimoTrabajoCompletado ? [
                'id' => $ultimoTrabajoCompletado->id_solicitud,
                'titulo' => $ultimoTrabajoCompletado->titulo_problema,
                'cliente' => $ultimoTrabajoCompletado->cliente->nombre_completo,
                'tiempo' => $ultimoTrabajoCompletado->fecha_creacion->diffForHumans(),
            ] : null
        ]);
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
            'Plomería' => ['border' => '#0284C7', 'bg' => '#e0f2fe', 'text' => '#0369a1', 'icon' => 'droplets'],
            'Electricidad' => ['border' => '#D97706', 'bg' => '#fef3c7', 'text' => '#92400e', 'icon' => 'zap'],
            'Carpintería' => ['border' => '#92400E', 'bg' => '#fef4e4', 'text' => '#78350f', 'icon' => 'hammer'],
            'Albañilería' => ['border' => '#475569', 'bg' => '#f1f5f9', 'text' => '#334155', 'icon' => 'layers'],
            'Pintura' => ['border' => '#7C3AED', 'bg' => '#ede9fe', 'text' => '#5b21b6', 'icon' => 'paintbrush'],
            'Jardinería' => ['border' => '#16A34A', 'bg' => '#dcfce7', 'text' => '#15803d', 'icon' => 'leaf'],
            'Limpieza' => ['border' => '#EC4899', 'bg' => '#fce7f3', 'text' => '#9d174d', 'icon' => 'sparkles'],
            'Mecánica' => ['border' => '#EA580C', 'bg' => '#fff0e6', 'text' => '#c2410c', 'icon' => 'wrench'],
            'Tecnología' => ['border' => '#0D9488', 'bg' => '#ccfbf1', 'text' => '#0f766e', 'icon' => 'monitor'],
            'Herrería' => ['border' => '#64748B', 'bg' => '#f8fafc', 'text' => '#475569', 'icon' => 'settings'],
            'Cerrajería' => ['border' => '#B45309', 'bg' => '#fef9c3', 'text' => '#92400e', 'icon' => 'key-round'],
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
        $tienePropuesta = PropuestaCotizacion::where('id_solicitud', $id)
            ->where('id_tecnico_usuario', Auth::user()->id_usuario)
            ->first();

        return view('chambeador.detalle-servicio', compact('solicitud', 'tienePropuesta'));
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
            'telefono_movil' => null,
            'oficio' => null,
            'avatar' => null,
            'descripcion' => null,
            'ubicacion_nombre' => null,
        ]);

        return back()->with('success', 'Perfil vaciado. Ahora puedes rellenarlo manualmente.');
    }

    public function misTrabajos()
    {
        $user = Auth::user();

        // Trabajos en Curso: Aceptados (2) o En Proceso (3)
        $trabajosEnCurso = SolicitudServicio::where('id_tecnico_usuario', $user->id_usuario)
            ->whereIn('id_estatus_solicitud', [2, 3])
            ->with(['categoria', 'cliente', 'canal'])
            ->orderBy('id_solicitud', 'desc')
            ->get();
            
        // Propuestas Enviadas: Todas las propuestas enviadas por este chambeador, excluyendo las aceptadas
        $propuestasEnviadas = PropuestaCotizacion::where('id_tecnico_usuario', $user->id_usuario)
            ->where('id_estatus_propuesta', '!=', 2)
            ->with(['solicitud.categoria', 'solicitud.cliente'])
            ->orderBy('id_propuesta', 'desc')
            ->get();

        // Historial de Chambas: Completadas por técnico (4) o Finalizadas por cliente (9)
        $historialTrabajos = SolicitudServicio::where('id_tecnico_usuario', $user->id_usuario)
            ->whereIn('id_estatus_solicitud', [4, 9])
            ->with(['categoria', 'cliente', 'canal'])
            ->orderBy('id_solicitud', 'desc')
            ->get();

        return view('chambeador.mis-trabajos', compact('trabajosEnCurso', 'propuestasEnviadas', 'historialTrabajos'));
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
        $user = Auth::user();
        return view('chambeador.miperfil', compact('user'));
    }

    public function editarPerfil()
    {
        $user = Auth::user();
        return view('chambeador.miperfiledit', compact('user'));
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
        $user = Auth::user();

        // Evitar postulación si no tiene un oficio válido
        if (empty($user->oficio) || strtolower($user->oficio) === 'otro') {
            return redirect()->route('chambeador.miperfil.editar')
                ->with('error', 'Debes configurar un oficio válido en tu perfil antes de poder postularte a un trabajo.');
        }

        // IMPORTANTE: Ya no es Mock, ahora busca la solicitud real para que el ID sea correcto
        $solicitudReal = SolicitudServicio::findOrFail($id);

        $categoriaAOficio = [
            'Plomería' => 'Plomero',
            'Electricidad' => 'Electricista',
            'Carpintería' => 'Carpintero',
            'Albañilería' => 'Albañil',
            'Pintura' => 'Pintor',
            'Jardinería' => 'Jardinero',
            'Limpieza' => 'Limpieza',
            'Mecánica' => 'Mecánico',
            'Tecnología' => 'Tecnología',
            'Herrería' => 'Herrero',
            'Cerrajería' => 'Cerrajero',
        ];

        $oficioRequerido = $categoriaAOficio[$solicitudReal->categoria->nombre_servicio ?? ''] ?? null;

        if ($oficioRequerido && $user->oficio !== $oficioRequerido) {
            return redirect()->route('chambeador.servicios')
                ->with('error', 'Tu oficio actual (' . $user->oficio . ') no coincide con el requerido para este trabajo (' . $oficioRequerido . ').');
        }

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

    public function updatePerfil(Request $request)
    {
        $validated = $request->validate([
            'telefono_movil' => ['required', 'regex:/^[0-9]{10}$/'],
            'oficio' => 'required|string|in:Plomero,Electricista,Carpintero,Albañil,Pintor,Jardinero,Limpieza,Mecánico,Tecnología,Herrero,Cerrajero',
            'descripcion' => 'nullable|string',
            'avatar' => 'nullable|image|max:2048',
            'ubicacion_nombre' => 'nullable|string|max:255',
            'coordenada_latitud' => 'nullable|numeric',
            'coordenada_longitud' => 'nullable|numeric',
        ], [
            'telefono_movil.regex' => 'El teléfono debe tener exactamente 10 dígitos numéricos.',
            'oficio.in' => 'El oficio seleccionado no es válido.',
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $this->firebaseService->uploadFile($request->file('avatar'), 'avatars');
        } else {
            unset($validated['avatar']);
        }

        // Evitar que el usuario cambie su nombre_completo si ya existe
        unset($validated['nombre_completo']);

        Auth::user()->update($validated);

        return redirect()->route('chambeador.miperfil')
            ->with('success', '¡Perfil actualizado correctamente!');
    }
}