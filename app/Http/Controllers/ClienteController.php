<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Modules\ServicesAndProposals\Models\SolicitudServicio;
use App\Modules\ServicesAndProposals\Models\PropuestaCotizacion;
use Illuminate\Support\Facades\DB;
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
     * En el futuro debería ser un dashboard real con resumen.
     */
    public function dashboard()
    {
        $user = Auth::user();

        // Buscamos el último mensaje recibido por este cliente en cualquiera de sus chats
        $ultimoMensaje = \App\Models\LogMensajeria::whereHas('canal', function ($query) use ($user) {
            $query->where('id_cliente_usuario', $user->id_usuario)
                  ->orWhereHas('solicitud', function ($q) use ($user) {
                      $q->where('id_cliente_usuario', $user->id_usuario);
                  });
        })
            ->where('id_remitente_usuario', '!=', $user->id_usuario)
            ->with('remitente')
            ->orderBy('timestamp_envio', 'desc')
            ->first();

        // Conteo de mensajes no leídos (CHATS con mensajes sin leer)
        $mensajesNuevos = \App\Models\LogMensajeria::whereHas('canal', function ($query) use ($user) {
            $query->where('id_cliente_usuario', $user->id_usuario)
                  ->orWhereHas('solicitud', function ($q) use ($user) {
                      $q->where('id_cliente_usuario', $user->id_usuario);
                  });
        })
            ->where('id_remitente_usuario', '!=', $user->id_usuario)
            ->where('is_read', false)
            ->distinct('id_canal')
            ->count('id_canal');
            
        // Agregamos conteo de solicitudes activas para la métrica del dashboard
        $solicitudesActivas = SolicitudServicio::where('id_cliente_usuario', $user->id_usuario)
            ->whereIn('id_estatus_solicitud', [1, 2]) // 1=Pendiente, 2=Activa
            ->count();
            
        return view('cliente.dashboard', compact('ultimoMensaje', 'solicitudesActivas', 'mensajesNuevos'));
    }

    /**
     * API: Devuelve actualizaciones para el polling del dashboard.
     */
    public function dashboardUpdates()
    {
        $user = Auth::user();

        $ultimoMensaje = \App\Models\LogMensajeria::whereHas('canal', function ($query) use ($user) {
            $query->where('id_cliente_usuario', $user->id_usuario)
                  ->orWhereHas('solicitud', function ($q) use ($user) {
                      $q->where('id_cliente_usuario', $user->id_usuario);
                  });
        })
            ->where('id_remitente_usuario', '!=', $user->id_usuario)
            ->with('remitente')
            ->orderBy('timestamp_envio', 'desc')
            ->first();

        $solicitudesActivas = SolicitudServicio::where('id_cliente_usuario', $user->id_usuario)
            ->whereIn('id_estatus_solicitud', [1, 2])
            ->count();
            
        // Conteo de mensajes no leídos (CHATS con mensajes sin leer)
        $mensajesNuevos = \App\Models\LogMensajeria::whereHas('canal', function ($query) use ($user) {
            $query->where('id_cliente_usuario', $user->id_usuario)
                  ->orWhereHas('solicitud', function ($q) use ($user) {
                      $q->where('id_cliente_usuario', $user->id_usuario);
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
            'solicitudesActivas' => $solicitudesActivas,
            'mensajesNuevos' => $mensajesNuevos
        ]);
    }

    public function chambitasCercanas()
    {
        // Rol 2 = Chambeador
        $chambeadores = User::where('id_rol', 2)
            ->with(['kycVerification']) // Podríamos agregar expediente si existtiera relación en User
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
        $chambeador = User::where('id_rol', 2)->findOrFail($chambeadorId);
        
        // Datos para la vista
        $oferta = [
            'chambeador' => [
                'id' => $chambeador->id_usuario,
                'nombre' => $chambeador->nombre_completo,
            ],
            // Valores por defecto
            'precio_original' => 0,
            'tiempo_original' => '',
            'solicitud' => [
                'titulo' => '', // El cliente lo llenará
            ]
        ];

        return view('cliente.propuesta-cliente', compact('oferta'));
    }

    public function storeOferta(Request $request)
    {
        $request->validate([
            'chambeador_id'   => 'required|exists:usuarios_sistema,id_usuario',
            'titulo'          => 'required|string|max:40',
            'precio'          => 'required|numeric|min:1',
            'fecha_llegada'   => 'required|date_format:Y-m-d H:i',
            'descripcion'     => 'required|string|max:1000',
        ]);

        $userId = Auth::id();
        $chambeadorId = $request->chambeador_id;

        DB::beginTransaction();
        try {
            // 1. Preparar fecha y descripción para la solicitud (Patrón compatible con el listado)
            app()->setLocale('es');
            $tz = 'America/Mexico_City';
            $fechaLlegada = \Carbon\Carbon::parse($request->fecha_llegada, $tz);
            $fechaFormatSolicitud = $fechaLlegada->format('Y-m-d H:i');
            $descripcionFull = $request->descripcion . "\n\nFecha requerida: " . $fechaFormatSolicitud;

            // 1. Crear la solicitud "privada" o directa
            $user = Auth::user();
            $idCategoria = \DB::table('catalogo_servicios_oficio')->first()->id_categoria ?? 1;

            $solicitud = SolicitudServicio::create([
                'id_cliente_usuario'    => $userId,
                'id_tecnico_usuario'    => $chambeadorId, // Pre-asignado
                'id_categoria_servicio' => $idCategoria,
                'titulo_problema'       => $request->titulo,
                'descripcion_detallada' => $descripcionFull,
                'coordenada_latitud'    => $user->coordenada_latitud ?? 19.4326,
                'coordenada_longitud'   => $user->coordenada_longitud ?? -99.1332,
                'id_estatus_solicitud'  => 1, // Pendiente
                'fecha_creacion'        => now(),
            ]);

            // 2. Crear la propuesta (marcada como enviada por cliente)
            $fechaFormatMensaje = $fechaLlegada->translatedFormat('l d \d\e F, h:i A');

            // Calcular cuánto tardará
            $diff = now($tz)->diff($fechaLlegada);
            $tardaraParts = [];
            if ($diff->invert) {
                $tardaraMsg = "Inmediatamente";
            } else {
                if ($diff->d > 0) $tardaraParts[] = $diff->d . ($diff->d == 1 ? ' día' : ' días');
                if ($diff->h > 0) $tardaraParts[] = $diff->h . ($diff->h == 1 ? ' hora' : ' horas');
                if (empty($tardaraParts)) $tardaraParts[] = $diff->i . ($diff->i == 1 ? ' minuto' : ' minutos');
                $tardaraMsg = implode(' y ', $tardaraParts);
            }

            $comentario = $request->descripcion . "\n\nProgramado para: " . $fechaFormatMensaje . " (Tardará: " . $tardaraMsg . ")";

            $propuesta = \App\Modules\ServicesAndProposals\Models\PropuestaCotizacion::create([
                'id_solicitud'         => $solicitud->id_solicitud,
                'id_tecnico_usuario'   => $chambeadorId,
                'monto_presupuestado'  => $request->precio,
                'comentario_propuesta' => $comentario,
                'id_estatus_propuesta' => 1, // Enviada
                'enviado_por_cliente'  => true,
            ]);

            // 3. Canal de chat unificado (reutiliza el canal existente entre el par)
            $canal = \App\Models\CanalChat::encontrarOCrear($userId, $chambeadorId);

            // 4. Mensaje automático
            $mensajeAuto = "🎁 *¡Has recibido una oferta directa!*\n\n"
                . "Un cliente está interesado en que realices este trabajo:\n\n"
                . "📌 *Trabajo:* {$request->titulo}\n"
                . "💰 *Pago propuesto:* $" . number_format($request->precio, 2) . "\n"
                . "⏱ *Programado:* {$fechaFormatMensaje}\n"
                . "⏳ *Tardará:* {$tardaraMsg}\n\n"
                . "📝 *Mensaje:* {$request->descripcion}\n\n"
                . "— Puedes aceptar esta oferta directamente o negociar aquí.";

            \App\Models\LogMensajeria::create([
                'id_canal'             => $canal->id_canal,
                'id_remitente_usuario' => $userId,
                'cuerpo_mensaje'       => $mensajeAuto . "\n\n [SID:{$solicitud->id_solicitud}]",
                'timestamp_envio'      => now(),
                'is_read'              => false,
            ]);

            DB::commit();

            return redirect()->route('cliente.chat.show', $canal->id_canal)
                ->with('success', '¡Oferta enviada con éxito!');

        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Error al guardar oferta del cliente:', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Ocurrió un error al enviar la oferta.');
        }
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
            'telefono_movil' => ['required', 'regex:/^[0-9]{10}$/'],
            'descripcion' => 'nullable|string',
            'avatar' => 'nullable|image|max:2048',
            'ubicacion_nombre' => 'required|string|max:255',
            'coordenada_latitud' => 'required|numeric',
            'coordenada_longitud' => 'required|numeric',
        ], [
            'telefono_movil.regex' => 'El teléfono debe tener exactamente 10 dígitos numéricos.',
            'ubicacion_nombre.required' => 'La ubicación es obligatoria.',
            'coordenada_latitud.required' => 'Las coordenadas son obligatorias. Presiona "Obtener".',
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $this->firebaseService->uploadFile($request->file('avatar'), 'avatars');
        } else {
            unset($validated['avatar']);
        }

        // Evitar que el usuario cambie su nombre_completo si ya existe
        unset($validated['nombre_completo']);

        Auth::user()->update($validated);

        return redirect()->route('cliente.miperfil')
            ->with('success', '¡Perfil actualizado correctamente!');
    }

    public function contactarChambeador($id)
    {
        $userId = Auth::id();

        // Reutiliza el canal unificado por par (cliente, técnico)
        $canal = \App\Models\CanalChat::encontrarOCrear($userId, $id);

        return redirect()->route('cliente.chat.show', $canal->id_canal);
    }
}