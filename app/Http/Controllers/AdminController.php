<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function users(Request $request)
    {

        $query = \App\Models\User::query()
            ->whereIn('id_rol', [2, 3]) // Solo clientes (3) y chambeadores (2)
            ->orderBy('fecha_registro', 'desc');

        // Búsqueda por texto (nombre, correo)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nombre_completo', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Búsqueda por rol
        if ($request->filled('role')) {
            $roleStr = $request->input('role');
            if ($roleStr === 'cliente') {
                $query->where('id_rol', 3);
            } elseif ($roleStr === 'chambeador') {
                $query->where('id_rol', 2);
            }
        }

        // Búsqueda por estado
        if ($request->filled('status')) {
            $statusStr = $request->input('status');
            if ($statusStr === 'activo') {
                $query->where('is_blocked', false);
            } elseif ($statusStr === 'bloqueado') {
                $query->where('is_blocked', true);
            }
        }

        $usuarios = $query->paginate(10)->withQueryString();

        // Si es una petición AJAX, devolvemos solo el HTML de la tabla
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

        // Alternar el estado de bloqueo
        $isBlockingNow = !$user->is_blocked;
        $user->is_blocked = $isBlockingNow;
        
        if ($isBlockingNow) {
            $user->motivo_bloqueo = $request->input('motivo');

            // Registrar en el Log avanzado de bloqueos
            $logBloqueo = \App\Models\LogBloqueoUsuario::create([
                'id_usuario' => $user->id_usuario,
                'id_admin' => \Illuminate\Support\Facades\Auth::id(),
                'categoria_bloqueo' => $request->input('categoria', 'Otro'),
                'motivo_detallado' => $request->input('motivo', 'Sin motivo especificado'),
                'estado_apelacion' => 'ninguna'
            ]);

            // Enviar email al usuario
            try {
                \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\UserBlockedMail($user, $logBloqueo));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('No se pudo enviar notificacion de bloqueo: ' . $e->getMessage());
            }
        } else {
            $user->motivo_bloqueo = null;
            
            // Enviar correo de Desbloqueo
            try {
                \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\UserUnblockedMail($user));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('No se pudo enviar notificacion de desbloqueo: ' . $e->getMessage());
            }
        }

        $user->save();

        $action = $user->is_blocked ? 'bloqueado' : 'desbloqueado';

        return response()->json([
            'success' => true,
            'is_blocked' => $user->is_blocked,
            'message' => "Usuario $action correctamente."
        ]);
    }

    public function sendUserWarning(Request $request, $id)
    {
        $user = \App\Models\User::find($id);

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Usuario no encontrado.'], 404);
        }

        // Registrar la advertencia
        $advertencia = \App\Models\LogAdvertenciaUsuario::create([
            'id_usuario'            => $user->id_usuario,
            'id_admin'              => \Illuminate\Support\Facades\Auth::id(),
            'categoria_advertencia' => $request->input('categoria', 'Otro'),
            'motivo_detallado'      => $request->input('motivo', 'Sin motivo especificado'),
        ]);

        // Contar total de strikes del usuario
        $strikesCount = $user->advertencias()->count();

        // ✅ Auto-bloqueo al llegar a 3 strikes
        if ($strikesCount >= 3) {
            $user->is_blocked = true;
            $user->motivo_bloqueo = 'Cuenta suspendida por acumulación de infracciones (3 Strikes).';
            $user->save();

            // Registrar el bloqueo automático en el log de bloqueos
            $logBloqueo = \App\Models\LogBloqueoUsuario::create([
                'id_usuario'      => $user->id_usuario,
                'id_admin'        => \Illuminate\Support\Facades\Auth::id(),
                'categoria_bloqueo'  => 'Acumulación de Infracciones',
                'motivo_detallado'   => 'El usuario acumuló 3 advertencias y fue bloqueado automáticamente.',
                'estado_apelacion'   => 'ninguna',
            ]);

            // Enviar email de BLOQUEO (no de advertencia)
            try {
                \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\UserBlockedMail($user, $logBloqueo));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('No se pudo enviar el email de bloqueo automático: ' . $e->getMessage());
            }

            return response()->json([
                'success'    => true,
                'auto_blocked' => true,
                'message'    => '⚠️ El usuario acumuló 3 strikes y ha sido bloqueado automáticamente.'
            ]);
        }

        // Enviar email de advertencia
        try {
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\UserWarningMail($user, $advertencia, $strikesCount));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('No se pudo enviar notificacion de advertencia: ' . $e->getMessage());
        }

        return response()->json([
            'success'      => true,
            'strikes_count' => $strikesCount,
            'message'      => "Advertencia enviada. El usuario tiene ahora {$strikesCount}/3 strikes."
        ]);
    }


    public function verifications()
    {
        $verificaciones = DB::table('validacion_identidad_kyc')
            ->join('usuarios_sistema', 'validacion_identidad_kyc.id_usuario', '=', 'usuarios_sistema.id_usuario')
            ->where('validacion_identidad_kyc.id_estatus_validacion', 1) // Pendiente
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
            // Activar la validación (Estatus 2 = Aprobado)
            DB::table('validacion_identidad_kyc')
                ->where('id_verificacion', $id)
                ->update(['id_estatus_validacion' => 2]);

            // Buscar al usuario y asegurar que obtenga los permisos completos de Chambeador
            $user = \App\Models\User::find($validacion->id_usuario);
            if ($user) {
                // Actualizamos explicitamente su rol por si estaba retenido (Rol 2 = Chambeador activo)
                $user->update(['id_rol' => 2]);

                try {
                    $user->notify(new \App\Notifications\ChambeadorAprobado());
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('No se pudo enviar notificacion: ' . $e->getMessage());
                }
            }
        }

        // Usar redirect explícito en vez de back() para prevenir errores 404 si se pierde la cabecera del Referer
        return redirect()->route('admin.verifications')->with('success', 'Chambeador aprobado correctamente.');
    }

    public function rejectChambeador($id)
    {
        DB::table('validacion_identidad_kyc')
            ->where('id_verificacion', $id)
            ->update(['id_estatus_validacion' => 3]); // Rechazado

        // Usar redirect explícito para prevenir errores 404
        return redirect()->route('admin.verifications')->with('success', 'Chambeador rechazado.');
    }

    public function jobs(Request $request)
    {
        $query = \App\Modules\ServicesAndProposals\Models\SolicitudServicio::query()
            ->with(['cliente', 'tecnico', 'categoria', 'estatus'])
            ->orderBy('fecha_creacion', 'desc');

        // Búsqueda por título
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('titulo_problema', 'like', "%{$search}%");
        }

        // Filtro por categoría
        if ($request->filled('category')) {
            $query->where('id_categoria_servicio', $request->input('category'));
        }

        // Filtro por estado
        if ($request->filled('status')) {
            $query->where('id_estatus_solicitud', $request->input('status'));
        }

        $jobs = $query->paginate(10)->withQueryString();
        
        // Obtener categorías para el filtro
        $categorias = \App\Modules\ServicesAndProposals\Models\CategoriaServicio::all();
        
        // Obtener estatus para el filtro
        $estatus = \App\Modules\ServicesAndProposals\Models\EstatusSolicitud::all();

        return view('admin.jobs', compact('jobs', 'categorias', 'estatus'));
    }

    public function showJob($id)
    {
        $job = \App\Modules\ServicesAndProposals\Models\SolicitudServicio::with([
            'cliente', 
            'tecnico', 
            'categoria', 
            'estatus', 
            'propuestas.tecnico', 
            'canal',
        ])->findOrFail($id);

        // Buscar reportes asociados a este trabajo
        $reportes = \App\Models\ReporteUsuario::where('id_solicitud', $id)
            ->with(['reportador', 'reportado'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('admin.job-detail', compact('job', 'reportes'));
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function deactivateJob($id, Request $request)
    {
        $request->validate([
            'categoria' => 'required|string',
            'motivo' => 'required|string'
        ]);

        $job = \App\Modules\ServicesAndProposals\Models\SolicitudServicio::findOrFail($id);
        
        // Cambiar estatus a Cancelada (5)
        $job->update(['id_estatus_solicitud' => 5]);

        try {
            \Illuminate\Support\Facades\Mail::to($job->cliente->email)->send(new \App\Mail\JobTakedownMail(
                $job->cliente,
                $job,
                $request->categoria,
                $request->motivo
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
        
        // Desbloquear al usuario
        $user = \App\Models\User::find($log->id_usuario);
        if ($user) {
            $user->is_blocked = false;
            $user->motivo_bloqueo = null;
            $user->save();

            // Enviar correo de Desbloqueo (Apelación aprobada)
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
            // 1. Validar que el usuario existe
            $user = \App\Models\User::findOrFail($id);

            // 2. Eliminar Propuestas (Chambeador)
            DB::table('propuestas_cotizacion')
                ->where('id_tecnico_usuario', $id)
                ->delete();

            // 3. Gestionar Solicitudes de Servicio (Cliente o Técnico asignado)
            $solicitudes = DB::table('solicitudes_servicio')
                ->where('id_cliente_usuario', $id)
                ->orWhere('id_tecnico_usuario', $id)
                ->get();

            foreach ($solicitudes as $solicitud) {
                // Eliminar mensajes del canal de la solicitud
                $canal = DB::table('canales_chat')
                    ->where('id_solicitud', $solicitud->id_solicitud)
                    ->first();

                if ($canal) {
                    DB::table('log_mensajeria')
                        ->where('id_canal_chat', $canal->id_canal)
                        ->delete();

                    DB::table('canales_chat')
                        ->where('id_canal', $canal->id_canal)
                        ->delete();
                }

                // Eliminar propuestas de esta solicitud
                DB::table('propuestas_cotizacion')
                    ->where('id_solicitud', $solicitud->id_solicitud)
                    ->delete();

                // Eliminar la solicitud
                DB::table('solicitudes_servicio')
                    ->where('id_solicitud', $solicitud->id_solicitud)
                    ->delete();
            }

            // 4. Eliminar KYC y otras relaciones directas
            DB::table('validacion_identidad_kyc')
                ->where('id_usuario', $id)
                ->delete();

            // 5. Eliminar Credenciales
            DB::table('credenciales_acceso')
                ->where('id_usuario', $id)
                ->delete();

            // 6. Eliminar el Usuario
            $user->delete();

            DB::commit();
            return redirect()->route('admin.users')->with('success', 'Usuario y toda su información relacionada eliminados correctamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.users')->with('error', 'Error al eliminar el usuario: ' . $e->getMessage());
        }
    }

    /**
     * Listar todos los reportes de usuarios con perfil de riesgo.
     */
    public function reportes(Request $request)
    {
        $estado = $request->get('estado', 'pendiente');

        $reportes = \App\Models\ReporteUsuario::with(['reportador', 'reportado', 'adminRevisor'])
            ->when($estado !== 'todos', fn($q) => $q->where('estado', $estado))
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Una sola query para obtener el total de reportes por usuario reportado
        $ids = $reportes->pluck('id_reportado')->unique()->filter();
        $totalesPorUsuario = \App\Models\ReporteUsuario::selectRaw('id_reportado, COUNT(*) as total')
            ->whereIn('id_reportado', $ids)
            ->groupBy('id_reportado')
            ->pluck('total', 'id_reportado');

        // Asignar métricas sin queries adicionales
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
            'estado'      => 'required|in:en_revision,accion_tomada,desestimado',
            'nota_admin'  => 'nullable|string|max:500',
        ]);

        /** @var \App\Models\User $admin */
        $admin = \Illuminate\Support\Facades\Auth::user();

        $reporte = \App\Models\ReporteUsuario::findOrFail($id);

        // Map frontend estado to Database ENUM ('pendiente', 'resuelto', 'desestimado')
        $estadoDB = match($request->estado) {
            'desestimado'   => 'desestimado',
            'accion_tomada' => 'resuelto',
            default         => 'pendiente', // 'en_revision' gets mapped back to 'pendiente'
        };

        $reporte->update([
            'estado'           => $estadoDB,
            'resolucion'       => $request->nota_admin, // The DB column is 'resolucion', not 'nota_admin'
            'id_admin_revisor' => $admin->id_usuario,
        ]);

        return response()->json(['success' => true, 'message' => 'Reporte resuelto y actualizado correctamente.']);
    }
}
