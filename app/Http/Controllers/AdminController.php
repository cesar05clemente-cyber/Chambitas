<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Modules\ServicesAndProposals\Models\SolicitudServicio;

class AdminController extends Controller
{
    public function dashboard()
    {
        // ── Métricas principales ──────────────────────────────────────────
        $totalUsuarios        = User::whereIn('id_rol', [2, 3])->count();
        $totalClientes        = User::where('id_rol', 3)->count();
        $totalChambeadores    = User::where('id_rol', 2)->count();
        $usuariosBloqueados   = User::where('is_blocked', true)->count();

        $trabajosCompletados  = SolicitudServicio::where('id_estatus_solicitud', 9)->count();
        $trabajosActivos      = SolicitudServicio::whereIn('id_estatus_solicitud', [2, 3, 4])->count();
        $trabajosPendientes   = SolicitudServicio::where('id_estatus_solicitud', 1)->count();

        $verificacionesPendientes = DB::table('validacion_identidad_kyc')
            ->where('id_estatus_validacion', 1)
            ->count();

        $reportesPendientes   = DB::table('reportes_usuarios')
            ->where('estado', 'pendiente')
            ->count();

        $totalResenas         = DB::table('resenas_y_valoraciones')->count();

        // ── Actividad reciente (últimos 8 eventos mezclados) ──────────────

        // Últimos usuarios registrados
        $nuevosUsuarios = User::whereIn('id_rol', [2, 3])
            ->orderBy('fecha_registro', 'desc')
            ->take(3)
            ->get()
            ->map(fn($u) => [
                'tipo'    => 'usuario',
                'icono'   => 'user-plus',
                'color'   => 'blue',
                'titulo'  => 'Nuevo ' . ($u->id_rol == 2 ? 'chambeador' : 'cliente') . ' registrado',
                'detalle' => $u->nombre_completo . ' — ' . $u->email,
                'tiempo'  => $u->fecha_registro,
                'estado'  => $u->is_blocked ? 'Bloqueado' : 'Activo',
                'badge'   => $u->is_blocked ? 'red' : 'green',
            ]);

        // Últimas solicitudes publicadas
        $ultimasSolicitudes = SolicitudServicio::with(['cliente', 'estatus'])
            ->orderBy('fecha_creacion', 'desc')
            ->take(3)
            ->get()
            ->map(fn($s) => [
                'tipo'    => 'solicitud',
                'icono'   => 'briefcase',
                'color'   => 'yellow',
                'titulo'  => 'Nueva solicitud publicada',
                'detalle' => $s->titulo_problema . ' — ' . ($s->cliente->nombre_completo ?? 'Cliente'),
                'tiempo'  => $s->fecha_creacion,
                'estado'  => $s->estatus->nombre_estatus ?? 'Pendiente',
                'badge'   => 'yellow',
            ]);

        // Últimas verificaciones
        $ultimasVerificaciones = DB::table('validacion_identidad_kyc')
            ->join('usuarios_sistema', 'validacion_identidad_kyc.id_usuario', '=', 'usuarios_sistema.id_usuario')
            ->select(
                'usuarios_sistema.nombre_completo',
                'validacion_identidad_kyc.fecha_subida',
                'validacion_identidad_kyc.id_estatus_validacion'
            )
            ->orderBy('validacion_identidad_kyc.fecha_subida', 'desc')
            ->take(2)
            ->get()
            ->map(fn($v) => [
                'tipo'    => 'verificacion',
                'icono'   => 'shield-check',
                'color'   => 'purple',
                'titulo'  => 'Solicitud de verificación',
                'detalle' => $v->nombre_completo,
                'tiempo'  => $v->fecha_subida,
                'estado'  => match($v->id_estatus_validacion) {
                    1 => 'Pendiente', 2 => 'Aprobado', 3 => 'Rechazado', default => 'Pendiente'
                },
                'badge'   => match($v->id_estatus_validacion) {
                    2 => 'green', 3 => 'red', default => 'yellow'
                },
            ]);

        // Mezclar y ordenar por tiempo desc
        $actividadReciente = collect()
            ->merge($nuevosUsuarios)
            ->merge($ultimasSolicitudes)
            ->merge($ultimasVerificaciones)
            ->sortByDesc('tiempo')
            ->take(8)
            ->values();

        return view('admin.dashboard', compact(
            'totalUsuarios',
            'totalClientes',
            'totalChambeadores',
            'usuariosBloqueados',
            'trabajosCompletados',
            'trabajosActivos',
            'trabajosPendientes',
            'verificacionesPendientes',
            'reportesPendientes',
            'totalResenas',
            'actividadReciente'
        ));
    }

    public function users(Request $request)
    {
        $query = \App\Models\User::query()
            ->where(function ($q) {
                // Clientes (rol 3): siempre visibles en la gestión
                $q->where('id_rol', 3)
                // Chambeadores (rol 2): solo si su verificación KYC fue aprobada (id_estatus_validacion = 2)
                  ->orWhere(function ($q2) {
                      $q2->where('id_rol', 2)
                         ->whereHas('kycVerification', function ($kq) {
                             $kq->where('id_estatus_validacion', 2);
                         });
                  });
            })
            ->orderBy('fecha_registro', 'desc');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nombre_completo', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $roleStr = $request->input('role');
            if ($roleStr === 'cliente') {
                $query->where('id_rol', 3);
            } elseif ($roleStr === 'chambeador') {
                $query->where('id_rol', 2);
            }
        }

        if ($request->filled('status')) {
            $statusStr = $request->input('status');
            if ($statusStr === 'activo') {
                $query->where('is_blocked', false);
            } elseif ($statusStr === 'bloqueado') {
                $query->where('is_blocked', true);
            }
        }

        $usuarios = $query->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return view('admin.partials.users_table', compact('usuarios'))->render();
        }

        return view('admin.users', compact('usuarios'));
    }

    public function toggleUserBlock(Request $request, $id)
    {
        $user = \App\Models\User::find($id);

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Usuario no encontrado.'], 404);
        }

        $isBlockingNow = !$user->is_blocked;
        $user->is_blocked = $isBlockingNow;

        if ($isBlockingNow) {
            $user->motivo_bloqueo = $request->input('motivo');

            $logBloqueo = \App\Models\LogBloqueoUsuario::create([
                'id_usuario'        => $user->id_usuario,
                'id_admin'          => \Illuminate\Support\Facades\Auth::id(),
                'categoria_bloqueo' => $request->input('categoria', 'Otro'),
                'motivo_detallado'  => $request->input('motivo', 'Sin motivo especificado'),
                'estado_apelacion'  => 'ninguna',
            ]);

            try {
                \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\UserBlockedMail($user, $logBloqueo));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('No se pudo enviar notificacion de bloqueo: ' . $e->getMessage());
            }
        } else {
            $user->motivo_bloqueo = null;

            try {
                \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\UserUnblockedMail($user));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('No se pudo enviar notificacion de desbloqueo: ' . $e->getMessage());
            }
        }

        $user->save();

        $action = $user->is_blocked ? 'bloqueado' : 'desbloqueado';

        return response()->json([
            'success'    => true,
            'is_blocked' => $user->is_blocked,
            'message'    => "Usuario $action correctamente.",
        ]);
    }

    public function sendUserWarning(Request $request, $id)
    {
        $user = \App\Models\User::find($id);

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Usuario no encontrado.'], 404);
        }

        $advertencia = \App\Models\LogAdvertenciaUsuario::create([
            'id_usuario'            => $user->id_usuario,
            'id_admin'              => \Illuminate\Support\Facades\Auth::id(),
            'categoria_advertencia' => $request->input('categoria', 'Otro'),
            'motivo_detallado'      => $request->input('motivo', 'Sin motivo especificado'),
        ]);

        $strikesCount = $user->advertencias()->count();

        if ($strikesCount >= 3) {
            $user->is_blocked = true;
            $user->motivo_bloqueo = 'Cuenta suspendida por acumulación de infracciones (3 Strikes).';
            $user->save();

            $logBloqueo = \App\Models\LogBloqueoUsuario::create([
                'id_usuario'       => $user->id_usuario,
                'id_admin'         => \Illuminate\Support\Facades\Auth::id(),
                'categoria_bloqueo'  => 'Acumulación de Infracciones',
                'motivo_detallado'   => 'El usuario acumuló 3 advertencias y fue bloqueado automáticamente.',
                'estado_apelacion'   => 'ninguna',
            ]);

            try {
                \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\UserBlockedMail($user, $logBloqueo));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('No se pudo enviar el email de bloqueo automático: ' . $e->getMessage());
            }

            return response()->json([
                'success'      => true,
                'auto_blocked' => true,
                'message'      => '⚠️ El usuario acumuló 3 strikes y ha sido bloqueado automáticamente.',
            ]);
        }

        try {
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\UserWarningMail($user, $advertencia, $strikesCount));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('No se pudo enviar notificacion de advertencia: ' . $e->getMessage());
        }

        return response()->json([
            'success'       => true,
            'strikes_count' => $strikesCount,
            'message'       => "Advertencia enviada. El usuario tiene ahora {$strikesCount}/3 strikes.",
        ]);
    }

    public function verifications()
    {
        $verificaciones = DB::table('validacion_identidad_kyc')
            ->join('usuarios_sistema', 'validacion_identidad_kyc.id_usuario', '=', 'usuarios_sistema.id_usuario')
            ->where('validacion_identidad_kyc.id_estatus_validacion', 1)
            ->select(
                'usuarios_sistema.nombre_completo',
                'usuarios_sistema.email',
                'usuarios_sistema.avatar',
                'validacion_identidad_kyc.id_verificacion',
                'validacion_identidad_kyc.documento_tipo',
                'validacion_identidad_kyc.fecha_subida',
                'validacion_identidad_kyc.archivo_url'
            )
            ->get();

        return view('admin.verifications', compact('verificaciones'));
    }

    public function approveChambeador($id)
    {
        $validacion = DB::table('validacion_identidad_kyc')->where('id_verificacion', $id)->first();

        if ($validacion) {
            DB::table('validacion_identidad_kyc')
                ->where('id_verificacion', $id)
                ->update(['id_estatus_validacion' => 2]);

            $user = \App\Models\User::find($validacion->id_usuario);
            if ($user) {
                $user->update(['id_rol' => 2]);
                try {
                    $user->notify(new \App\Notifications\ChambeadorAprobado());
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('No se pudo enviar notificacion: ' . $e->getMessage());
                }
            }
        }

        return redirect()->route('admin.verifications')->with('success', 'Chambeador aprobado correctamente.');
    }

    public function rejectChambeador(Request $request, $id)
    {
        $request->validate([
            'motivo' => 'required|string|max:500',
        ], [
            'motivo.required' => 'Debes escribir el motivo de rechazo.',
        ]);

        $validacion = DB::table('validacion_identidad_kyc')->where('id_verificacion', $id)->first();

        DB::table('validacion_identidad_kyc')
            ->where('id_verificacion', $id)
            ->update(['id_estatus_validacion' => 3]);

        if ($validacion) {
            $user = \App\Models\User::find($validacion->id_usuario);
            if ($user) {
                try {
                    \Illuminate\Support\Facades\Mail::to($user->email)
                        ->send(new \App\Mail\ChambeadorRechazadoMail($user, $request->input('motivo')));
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('No se pudo enviar notificacion de rechazo KYC: ' . $e->getMessage());
                }
            }
        }

        return redirect()->route('admin.verifications')->with('success', 'Solicitud rechazada. Se notificó al usuario por correo.');
    }

    public function jobs(Request $request)
    {
        $query = \App\Modules\ServicesAndProposals\Models\SolicitudServicio::query()
            ->with(['cliente', 'tecnico', 'categoria', 'estatus'])
            ->orderBy('fecha_creacion', 'desc');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('titulo_problema', 'like', "%{$search}%");
        }

        if ($request->filled('category')) {
            $query->where('id_categoria_servicio', $request->input('category'));
        }

        if ($request->filled('status')) {
            $query->where('id_estatus_solicitud', $request->input('status'));
        }

        $jobs       = $query->paginate(10)->withQueryString();
        $categorias = \App\Modules\ServicesAndProposals\Models\CategoriaServicio::all();
        $estatus    = \App\Modules\ServicesAndProposals\Models\EstatusSolicitud::all();

        return view('admin.jobs', compact('jobs', 'categorias', 'estatus'));
    }

    public function showJob($id)
    {
        $job = \App\Modules\ServicesAndProposals\Models\SolicitudServicio::with([
            'cliente', 'tecnico', 'categoria', 'estatus', 'propuestas.tecnico', 'canal',
        ])->findOrFail($id);

        $reportes = \App\Models\ReporteUsuario::where('id_solicitud', $id)
            ->with(['reportador', 'reportado'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.job-detail', compact('job', 'reportes'));
    }

    public function settings()
    {
        $config = DB::table('configuraciones_sistema')
            ->pluck('valor', 'clave')
            ->toArray();

        return view('admin.settings', compact('config'));
    }

    public function saveSettings(Request $request)
    {
        $request->validate([
            'site_name'        => 'required|string|max:100',
            'support_email'    => 'required|email|max:150',
            'site_description' => 'nullable|string|max:500',
            'currency'         => 'required|in:MXN,USD',
        ], [
            'site_name.required'     => 'El nombre del sitio es obligatorio.',
            'support_email.required' => 'El correo de soporte es obligatorio.',
            'support_email.email'    => 'Ingresa un correo válido.',
            'currency.required'      => 'Debes seleccionar una moneda.',
        ]);

        $updates = [
            'site_name'        => $request->input('site_name'),
            'support_email'    => $request->input('support_email'),
            'site_description' => $request->input('site_description', ''),
            'currency'         => $request->input('currency'),
            'maintenance_mode' => $request->has('maintenance_mode') ? '1' : '0',
        ];

        foreach ($updates as $clave => $valor) {
            DB::table('configuraciones_sistema')
                ->updateOrInsert(
                    ['clave' => $clave],
                    ['valor' => $valor, 'updated_at' => now()]
                );
        }

        return redirect()->route('admin.settings')
            ->with('success', 'Configuración guardada correctamente.');
    }

    public function deactivateJob($id, Request $request)
    {
        $request->validate([
            'categoria' => 'required|string',
            'motivo'    => 'required|string',
        ]);

        $job = \App\Modules\ServicesAndProposals\Models\SolicitudServicio::findOrFail($id);
        $job->update(['id_estatus_solicitud' => 5]);

        try {
            \Illuminate\Support\Facades\Mail::to($job->cliente->email)->send(new \App\Mail\JobTakedownMail(
                $job->cliente, $job, $request->categoria, $request->motivo
            ));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error enviando correo de baja de trabajo: ' . $e->getMessage());
        }

        return redirect()->route('admin.jobs')->with('success', 'La publicación ha sido dada de baja y el usuario notificado.');
    }

    public function appeals()
    {
        $appeals = \App\Models\LogBloqueoUsuario::with('usuario')
            ->where('estado_apelacion', 'pendiente')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.appeals', compact('appeals'));
    }

    public function approveAppeal($id)
    {
        $log = \App\Models\LogBloqueoUsuario::findOrFail($id);
        $log->update(['estado_apelacion' => 'aprobada']);

        $user = \App\Models\User::find($log->id_usuario);
        if ($user) {
            $user->is_blocked = false;
            $user->motivo_bloqueo = null;
            $user->save();

            try {
                \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\UserUnblockedMail($user));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('No se pudo enviar notificacion de desbloqueo: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Apelación aprobada. El usuario ha sido desbloqueado y ya puede acceder.');
    }

    public function rejectAppeal(Request $request, $id)
    {
        $log = \App\Models\LogBloqueoUsuario::findOrFail($id);
        $log->update(['estado_apelacion' => 'rechazada']);

        return back()->with('success', 'Apelación rechazada. El bloqueo del usuario se mantiene permanentemente.');
    }

    public function deleteUser($id)
    {
        DB::beginTransaction();
        try {
            $user = \App\Models\User::findOrFail($id);

            DB::table('propuestas_cotizacion')->where('id_tecnico_usuario', $id)->delete();

            $solicitudes = DB::table('solicitudes_servicio')
                ->where('id_cliente_usuario', $id)
                ->orWhere('id_tecnico_usuario', $id)
                ->get();

            foreach ($solicitudes as $solicitud) {
                $canal = DB::table('canales_chat')
                    ->where('id_solicitud', $solicitud->id_solicitud)
                    ->first();

                if ($canal) {
                    DB::table('log_mensajeria')->where('id_canal_chat', $canal->id_canal)->delete();
                    DB::table('canales_chat')->where('id_canal', $canal->id_canal)->delete();
                }

                DB::table('propuestas_cotizacion')->where('id_solicitud', $solicitud->id_solicitud)->delete();
                DB::table('solicitudes_servicio')->where('id_solicitud', $solicitud->id_solicitud)->delete();
            }

            DB::table('validacion_identidad_kyc')->where('id_usuario', $id)->delete();
            DB::table('credenciales_acceso')->where('id_usuario', $id)->delete();
            $user->delete();

            DB::commit();
            return redirect()->route('admin.users')->with('success', 'Usuario y toda su información relacionada eliminados correctamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.users')->with('error', 'Error al eliminar el usuario: ' . $e->getMessage());
        }
    }

    public function reportes(Request $request)
    {
        $estado = $request->get('estado', 'pendiente');

        $reportes = \App\Models\ReporteUsuario::with(['reportador', 'reportado', 'adminRevisor'])
            ->when($estado !== 'todos', fn($q) => $q->where('estado', $estado))
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $ids = $reportes->pluck('id_reportado')->unique()->filter();
        $totalesPorUsuario = \App\Models\ReporteUsuario::selectRaw('id_reportado, COUNT(*) as total')
            ->whereIn('id_reportado', $ids)
            ->groupBy('id_reportado')
            ->pluck('total', 'id_reportado');

        $reportes->each(function ($reporte) use ($totalesPorUsuario) {
            if ($reporte->reportado) {
                $reporte->reportado->total_reportes = $totalesPorUsuario[$reporte->id_reportado] ?? 0;
                $reporte->reportado->total_strikes  = $reporte->reportado->strikesCount();
            }
        });

        return view('admin.reportes', compact('reportes', 'estado'));
    }

    public function resolveReport(Request $request, $id)
    {
        $request->validate([
            'estado'     => 'required|in:en_revision,accion_tomada,desestimado',
            'nota_admin' => 'nullable|string|max:500',
        ]);

        $admin   = \Illuminate\Support\Facades\Auth::user();
        $reporte = \App\Models\ReporteUsuario::findOrFail($id);

        $estadoDB = match($request->estado) {
            'desestimado'   => 'desestimado',
            'accion_tomada' => 'resuelto',
            default         => 'pendiente',
        };

        $reporte->update([
            'estado'           => $estadoDB,
            'resolucion'       => $request->nota_admin,
            'id_admin_revisor' => $admin->id_usuario,
        ]);

        return response()->json(['success' => true, 'message' => 'Reporte resuelto y actualizado correctamente.']);
    }
}