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

    public function users()
    {
        $users = \App\Models\User::orderBy('fecha_registro', 'desc')->paginate(10);
        return view('admin.users', compact('users'));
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

    public function jobs()
    {
        return view('admin.jobs');
    }

    public function settings()
    {
        return view('admin.settings');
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
}
