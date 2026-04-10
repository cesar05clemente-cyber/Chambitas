<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
// Importamos los modelos necesarios para que las consultas funcionen
use App\Modules\ServicesAndProposals\Models\SolicitudServicio;
use App\Modules\ServicesAndProposals\Models\PropuestaCotizacion;
use App\Modules\ServicesAndProposals\Models\CategoriaServicio;
use App\Models\LogMensajeria;
use App\Models\CanalChat;
use App\Models\TecnicoOficio;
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

        // Propuestas aceptadas pendientes de iniciar (para notificación)
        $propuestasAceptadas = PropuestaCotizacion::where('id_tecnico_usuario', $user->id_usuario)
            ->where('id_estatus_propuesta', 2)
            ->whereHas('solicitud', function ($q) {
                $q->where('id_estatus_solicitud', 2);
            })
            ->with(['solicitud.cliente'])
            ->get();

        // Conteo de chambitas completadas (confirmadas por el cliente = estatus 9)
        $chambitasCompletadas = SolicitudServicio::where('id_tecnico_usuario', $user->id_usuario)
            ->where('id_estatus_solicitud', 9)
            ->count();

        // Ganancias del mes (Suma de propuestas aceptadas de trabajos finalizados este mes)
        $gananciasMes = PropuestaCotizacion::where('id_tecnico_usuario', $user->id_usuario)
            ->where('id_estatus_propuesta', 2)
            ->whereHas('solicitud', function ($q) {
                $q->where('id_estatus_solicitud', 9)
                  ->whereMonth('fecha_creacion', now()->month)
                  ->whereYear('fecha_creacion', now()->year);
            })
            ->sum('monto_presupuestado');

        // Último trabajo completado (Estatus 4 o 9)
        $ultimoTrabajoCompletado = SolicitudServicio::where('id_tecnico_usuario', $user->id_usuario)
            ->whereIn('id_estatus_solicitud', [4, 9])
            ->with(['cliente'])
            ->orderBy('id_solicitud', 'desc')
            ->first();

        // Conteo de mensajes no leídos (CHATS con mensajes sin leer)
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

        return view('chambeador.dashboard', compact(
            'ultimoMensaje',
            'ultimaPropuesta',
            'propuestasAceptadas',
            'chambitasCompletadas',
            'gananciasMes',
            'ultimoTrabajoCompletado',
            'mensajesNuevos'
        ));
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
                'id'     => $ultimoMensaje->id_mensaje,
                'nombre' => $ultimoMensaje->remitente->nombre_completo,
                'cuerpo' => \Illuminate\Support\Str::limit($ultimoMensaje->cuerpo_mensaje, 50, '...'),
                'tiempo' => $ultimoMensaje->timestamp_envio->diffForHumans(),
            ] : null,
            'propuestasAceptadasCount'  => $propuestasAceptadasCount,
            'chambitasCompletadas'      => $chambitasCompletadas,
            'gananciasMes'              => number_format($gananciasMes, 2),
            'mensajesNuevos'            => $mensajesNuevos,
            'ultimoTrabajoCompletado'   => $ultimoTrabajoCompletado ? [
                'id'      => $ultimoTrabajoCompletado->id_solicitud,
                'titulo'  => $ultimoTrabajoCompletado->titulo_problema,
                'cliente' => $ultimoTrabajoCompletado->cliente->nombre_completo,
                'tiempo'  => $ultimoTrabajoCompletado->fecha_creacion->diffForHumans(),
            ] : null,
        ]);
    }

    /**
     * Muestra los servicios disponibles (general).
     * ✅ FIX: Excluye solicitudes creadas por el mismo usuario.
     */
    public function servicios()
    {
        $solicitudes = SolicitudServicio::with(['categoria', 'propuestas', 'cliente'])
            ->whereIn('id_estatus_solicitud', [1, 2])
            ->where('id_cliente_usuario', '!=', Auth::id()) // ✅ No ver sus propias chambas
            ->orderBy('fecha_creacion', 'desc')
            ->get();

        $categoriaConfig = [
            'Plomeria'     => ['border' => '#0284C7', 'bg' => '#e0f2fe', 'text' => '#0369a1', 'icon' => 'droplets'],
            'Electricidad' => ['border' => '#D97706', 'bg' => '#fef3c7', 'text' => '#92400e', 'icon' => 'zap'],
            'Carpinteria'  => ['border' => '#92400E', 'bg' => '#fef4e4', 'text' => '#78350f', 'icon' => 'hammer'],
            'Albañileria'  => ['border' => '#475569', 'bg' => '#f1f5f9', 'text' => '#334155', 'icon' => 'layers'],
            'Pintura'      => ['border' => '#7C3AED', 'bg' => '#ede9fe', 'text' => '#5b21b6', 'icon' => 'paintbrush'],
            'Jardineria'   => ['border' => '#16A34A', 'bg' => '#dcfce7', 'text' => '#15803d', 'icon' => 'leaf'],
            'Limpieza'     => ['border' => '#EC4899', 'bg' => '#fce7f3', 'text' => '#9d174d', 'icon' => 'sparkles'],
            'Mecanica'     => ['border' => '#EA580C', 'bg' => '#fff0e6', 'text' => '#c2410c', 'icon' => 'wrench'],
            'Tecnologia'   => ['border' => '#0D9488', 'bg' => '#ccfbf1', 'text' => '#0f766e', 'icon' => 'monitor'],
            'Herreria'     => ['border' => '#64748B', 'bg' => '#f8fafc', 'text' => '#475569', 'icon' => 'settings'],
            'Cerrajeria'   => ['border' => '#B45309', 'bg' => '#fef9c3', 'text' => '#92400e', 'icon' => 'key-round'],
        ];

        $categoriaDefault = ['border' => '#6B7280', 'bg' => '#F3F4F6', 'text' => '#374151', 'icon' => 'briefcase'];

        return view('chambeador.servicios', compact('solicitudes', 'categoriaConfig', 'categoriaDefault'));
    }

    /**
     * Muestra el detalle real de una solicitud.
     * ✅ FIX: Bloquea el acceso si la solicitud es propia.
     */
    public function mostrarDetalle($id)
    {
        $solicitud = SolicitudServicio::with(['categoria', 'cliente', 'propuestas.tecnico'])->findOrFail($id);

        // ✅ No puede ver el detalle de su propia solicitud como chambeador
        if ($solicitud->id_cliente_usuario == Auth::id()) {
            return redirect()->route('chambeador.servicios')
                ->with('error', 'No puedes ver el detalle de tu propia solicitud como chambeador.');
        }

        $tienePropuesta = PropuestaCotizacion::where('id_solicitud', $id)
            ->where('id_tecnico_usuario', Auth::user()->id_usuario)
            ->first();

        return view('chambeador.detalle-servicio', compact('solicitud', 'tienePropuesta'));
    }

    /**
     * Limpia el perfil del usuario.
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
            ->with(['categoria', 'cliente'])
            ->orderBy('id_solicitud', 'desc')
            ->get()
            ->map(function ($t) {
                $t->canal_unificado = \App\Models\CanalChat::encontrarOCrear($t->id_cliente_usuario, $t->id_tecnico_usuario);
                return $t;
            });

        // Propuestas Enviadas/Ofertas Pendientes: Solo las pendientes (estatus 1)
        $propuestasEnviadas = PropuestaCotizacion::where('id_tecnico_usuario', $user->id_usuario)
            ->where('id_estatus_propuesta', 1)
            ->with(['solicitud.categoria', 'solicitud.cliente'])
            ->orderBy('id_propuesta', 'desc')
            ->get()
            ->map(function ($p) {
                if ($p->solicitud) {
                    $p->canal_unificado = \App\Models\CanalChat::encontrarOCrear($p->solicitud->id_cliente_usuario, $p->id_tecnico_usuario);
                }
                return $p;
            });

        // Historial de Chambas: Completadas por técnico (4) o Finalizadas por cliente (9)
        $historialTrabajos = SolicitudServicio::where('id_tecnico_usuario', $user->id_usuario)
            ->whereIn('id_estatus_solicitud', [4, 9])
            ->with(['categoria', 'cliente'])
            ->get()
            ->map(function ($item) {
                $item->fecha_historica = $item->fecha_creacion;
                $item->tipo_historico  = 'trabajo';
                $item->canal_unificado = \App\Models\CanalChat::encontrarOCrear($item->id_cliente_usuario, $item->id_tecnico_usuario);
                return $item;
            });

        // Ofertas/Propuestas Rechazadas para mostrar en el historial
        $rechazadas = PropuestaCotizacion::where('id_tecnico_usuario', $user->id_usuario)
            ->where('id_estatus_propuesta', 3)
            ->with(['solicitud.categoria', 'solicitud.cliente'])
            ->get()
            ->map(function ($item) {
                $item->fecha_historica = $item->solicitud->fecha_creacion ?? now();
                $item->tipo_historico  = 'rechazada';
                if ($item->solicitud) {
                    $item->canal_unificado = \App\Models\CanalChat::encontrarOCrear($item->solicitud->id_cliente_usuario, $item->id_tecnico_usuario);
                }
                return $item;
            });

        // Unificar y ordenar por recencia (descendente)
        $historialUnificado = $historialTrabajos->concat($rechazadas)
            ->sortByDesc('fecha_historica');

        return view('chambeador.mis-trabajos', compact(
            'trabajosEnCurso',
            'propuestasEnviadas',
            'historialUnificado'
        ));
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
        $user->loadAvg('resenasRecibidas as promedio_real', 'puntuacion_estrellas');
        return view('chambeador.miperfil', compact('user'));
    }

    public function editarPerfil()
    {
        $user       = Auth::user();
        $categorias = CategoriaServicio::all();
        $selectedIds = TecnicoOficio::where('id_usuario', $user->id_usuario)
            ->pluck('id_categoria')
            ->toArray();
        return view('chambeador.miperfiledit', compact('user', 'categorias', 'selectedIds'));
    }

    /**
     * Carga los datos reales para modificar una propuesta existente.
     */
    public function modificarPropuesta($id)
    {
        $propuestaObj = PropuestaCotizacion::with('solicitud')->findOrFail($id);

        $propuesta = [
            'id'          => $propuestaObj->id_propuesta,
            'precio'      => $propuestaObj->monto_presupuestado,
            'descripcion' => $propuestaObj->comentario_propuesta,
            'solicitud'   => [
                'id'                    => $propuestaObj->solicitud->id_solicitud,
                'titulo'                => $propuestaObj->solicitud->titulo_problema,
                'presupuesto'           => $propuestaObj->solicitud->presupuesto_estimado ?? 0,
                'descripcion_detallada' => $propuestaObj->solicitud->descripcion_detallada,
            ],
        ];

        return view('chambeador.modificarpropuesta', compact('propuesta'));
    }

    public function aceptarChambero()
    {
        return view('chambeador.aceptarchambero');
    }

    /**
     * Prepara el formulario de propuesta con los datos reales de la solicitud.
     * ✅ FIX: Bloquea postulación a solicitudes propias.
     */
    public function generarPropuesta(Request $request, $id)
    {
        $user = Auth::user();

        // Evitar postulación si no tiene un oficio válido
        if (empty($user->oficio) || strtolower($user->oficio) === 'otro') {
            return redirect()->route('chambeador.miperfiledit')
                ->with('error', 'Debes configurar un oficio válido en tu perfil antes de poder postularte a un trabajo.');
        }

        // Buscar la solicitud real
        $solicitudReal = SolicitudServicio::find($id);

        if (!$solicitudReal) {
            return redirect()->route('chambeador.servicios')
                ->with('error', 'La solicitud de trabajo que buscas ya no existe o fue eliminada.');
        }

        // ✅ FIX: Evitar que un chambeador se postule a su propia solicitud
        if ($solicitudReal->id_cliente_usuario == Auth::id()) {
            return redirect()->route('chambeador.servicios')
                ->with('error', 'No puedes postularte a tu propia solicitud.');
        }

        // Verificar estatus
        if ($solicitudReal->id_estatus_solicitud == 6) {
            return redirect()->route('chambeador.servicios')
                ->with('error', 'Esta solicitud de trabajo ha sido cancelada por el cliente.');
        }

        if (in_array($solicitudReal->id_estatus_solicitud, [3, 4, 5, 9])) {
            return redirect()->route('chambeador.servicios')
                ->with('error', 'Este trabajo ya ha sido asignado a otro profesional o ya ha finalizado.');
        }

        // Verificar si tiene oficios múltiples en el pivot
        $userOficioIds = TecnicoOficio::where('id_usuario', $user->id_usuario)
            ->pluck('id_categoria')
            ->toArray();

        // Fallback a campo oficio si el pivot está vacío
        if (empty($userOficioIds) && !empty($user->oficio)) {
            $categoriaAOficio = [
                'Plomeria'     => ['Plomeria', 'Plomero'],
                'Plomería'     => ['Plomeria', 'Plomero'],
                'Electricidad' => ['Electricidad', 'Electricista'],
                'Carpinteria'  => ['Carpinteria', 'Carpintero'],
                'Carpintería'  => ['Carpinteria', 'Carpintero'],
                'Albañileria'  => ['Albañileria', 'Albañil'],
                'Albañilería'  => ['Albañileria', 'Albañil'],
                'Pintura'      => ['Pintura', 'Pintor'],
                'Jardineria'   => ['Jardineria', 'Jardinero'],
                'Jardinería'   => ['Jardineria', 'Jardinero'],
                'Limpieza'     => ['Limpieza', 'Limpiador', 'Limpiadora'],
                'Mecanica'     => ['Mecanica', 'Mecanico', 'Mecánica', 'Mecánico'],
                'Tecnologia'   => ['Tecnologia', 'Tecnología', 'Tecnico', 'Técnico'],
                'Herreria'     => ['Herreria', 'Herrería', 'Herrero'],
                'Cerrajeria'   => ['Cerrajeria', 'Cerrajería', 'Cerrajero'],
            ];

            $oficiosValidos = $categoriaAOficio[$solicitudReal->categoria->nombre_servicio ?? ''] ?? null;
            if ($oficiosValidos && !in_array($user->oficio, (array) $oficiosValidos)) {
                $primerOficio = is_array($oficiosValidos) ? $oficiosValidos[0] : $oficiosValidos;
                return redirect()->route('chambeador.servicios', ['cat' => $request->query('cat')])
                    ->with('error', 'Tu oficio actual (' . $user->oficio . ') no coincide con el requerido para este trabajo (' . $primerOficio . ').');
            }
        } elseif (!empty($userOficioIds)) {
            $catReq = $solicitudReal->id_categoria_servicio;
            if (!in_array($catReq, $userOficioIds)) {
                $nombreCat = $solicitudReal->categoria->nombre_servicio ?? 'desconocida';
                return redirect()->route('chambeador.servicios', ['cat' => $request->query('cat')])
                    ->with('error', 'No tienes el oficio requerido para este trabajo (' . $nombreCat . '). Actualiza tu perfil para agregarlo.');
            }
        }

        $solicitud = [
            'id'                    => $solicitudReal->id_solicitud,
            'titulo'                => $solicitudReal->titulo_problema,
            'categoria'             => $solicitudReal->categoria->nombre_servicio ?? 'General',
            'presupuesto'           => $solicitudReal->presupuesto_estimado ?? 0,
            'descripcion_detallada' => $solicitudReal->descripcion_detallada,
            'latitud'               => $solicitudReal->coordenada_latitud,
            'longitud'              => $solicitudReal->coordenada_longitud,
            'ubicacion_nombre'      => $solicitudReal->cliente->ubicacion_nombre ?? 'Ubicación no especificada',
        ];

        return view('chambeador.generarpropuesta', compact('solicitud'));
    }

    /**
     * Vista principal de búsqueda de trabajo (Usada en buscar.blade.php).
     * ✅ FIX: Excluye solicitudes creadas por el mismo usuario.
     */
    public function buscarChamba()
    {
        $solicitudes = SolicitudServicio::with(['categoria', 'propuestas'])
            ->whereIn('id_estatus_solicitud', [1, 2])
            ->where('id_cliente_usuario', '!=', Auth::id()) // ✅ No ver sus propias chambas
            ->orderBy('fecha_creacion', 'desc')
            ->get();

        return view('chambeador.buscar', compact('solicitudes'));
    }

    public function updatePerfil(Request $request)
    {
        $validated = $request->validate([
            'telefono_movil'      => ['required', 'regex:/^[0-9]{10}$/'],
            'oficios'             => 'required|array|min:1',
            'oficios.*'           => 'integer|exists:catalogo_servicios_oficio,id_categoria',
            'descripcion'         => 'nullable|string',
            'avatar'              => 'nullable|image|max:2048',
            'ubicacion_nombre'    => 'required|string|max:255',
            'coordenada_latitud'  => 'required|numeric',
            'coordenada_longitud' => 'required|numeric',
        ], [
            'telefono_movil.regex'            => 'El teléfono debe tener exactamente 10 dígitos numéricos.',
            'oficios.required'                => 'Debes seleccionar al menos un oficio.',
            'oficios.min'                     => 'Debes seleccionar al menos un oficio.',
            'ubicacion_nombre.required'       => 'La ubicación es obligatoria.',
            'coordenada_latitud.required'     => 'Las coordenadas son obligatorias. Presiona "Obtener".',
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $this->firebaseService->uploadFile($request->file('avatar'), 'avatars');
        } else {
            unset($validated['avatar']);
        }

        // Evitar que el usuario cambie su nombre_completo si ya existe
        unset($validated['nombre_completo']);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Determine primary oficio for the backward-compat column
        $primerCat          = CategoriaServicio::find($validated['oficios'][0]);
        $primerOficioNombre = $primerCat?->nombre_servicio;

        // Update main user record
        $user->update([
            'telefono_movil'      => $validated['telefono_movil'],
            'oficio'              => $primerOficioNombre,
            'descripcion'         => $validated['descripcion'] ?? $user->descripcion,
            'ubicacion_nombre'    => $validated['ubicacion_nombre'] ?? $user->ubicacion_nombre,
            'coordenada_latitud'  => $validated['coordenada_latitud'] ?? $user->coordenada_latitud,
            'coordenada_longitud' => $validated['coordenada_longitud'] ?? $user->coordenada_longitud,
        ] + (isset($validated['avatar']) ? ['avatar' => $validated['avatar']] : []));

        // Sync pivot table: wipe old rows, insert new
        TecnicoOficio::where('id_usuario', $user->id_usuario)->delete();
        foreach ($validated['oficios'] as $catId) {
            TecnicoOficio::create([
                'id_usuario'   => $user->id_usuario,
                'id_categoria' => $catId,
            ]);
        }

        return redirect()->route('chambeador.miperfil')
            ->with('success', '¡Perfil actualizado correctamente!');
    }

    /**
     * Muestra el perfil público de un cliente para que el chambeador pueda verlo.
     */
    public function verPerfilCliente(Request $request, $id)
    {
        $id_solicitud = $request->query('solicitud');

        $cliente = \App\Models\User::where('id_usuario', $id)->firstOrFail();

        // Trabajos completados con este chambeador
        $totalTrabajos = \App\Modules\ServicesAndProposals\Models\SolicitudServicio
            ::where('id_cliente_usuario', $id)
            ->whereIn('id_estatus_solicitud', [4, 9])
            ->count();

        // Reseñas recibidas por este cliente (como evaluado por chambeadores)
        $resenas = \App\Models\ResenaValoracion::where('id_cliente_evaluador', $id)
            ->where('tipo_evaluador', 'chambeador')
            ->with('tecnico')
            ->orderBy('id_resena', 'desc')
            ->take(5)
            ->get();

        $promedioCalificacion = \App\Models\ResenaValoracion::where('id_cliente_evaluador', $id)
            ->where('tipo_evaluador', 'chambeador')
            ->avg('puntuacion_estrellas');

        return view('chambeador.perfil-cliente', compact(
            'cliente',
            'totalTrabajos',
            'resenas',
            'promedioCalificacion',
            'id_solicitud'
        ));
    }
}