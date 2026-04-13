<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ChambeadorController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CalificacionController;
use App\Modules\ServicesAndProposals\Controllers\ServiceRequestController;
use App\Modules\ServicesAndProposals\Controllers\ProposalController;
use App\Http\Controllers\AppealController;
use App\Http\Controllers\ApelacionChatController;
use App\Http\Controllers\ReporteController;

/* |-------------------------------------------------------------------------- | Rutas Públicas & Autenticación |-------------------------------------------------------------------------- */
Route::get('/', [AuthController::class, 'showWelcome'])->name('welcome');

// Rutas para Cuenta Suspendida y Apelaciones
Route::get('/cuenta-suspendida', [AppealController::class, 'showSuspended'])->name('cuenta.suspendida');
Route::post('/cuenta-suspendida/apelacion', [AppealController::class, 'submitAppeal'])->name('cuenta.suspendida.apelar');

// Chat de Apelación (Usuario - sin auth ya que el usuario usa session)
Route::post('/cuenta-suspendida/chat/{id_bloqueo}/send', [ApelacionChatController::class, 'sendMessage'])->name('apelacion.chat.send');
Route::get('/cuenta-suspendida/chat/{id_bloqueo}/messages', [ApelacionChatController::class, 'getMessages'])->name('apelacion.chat.messages');

// Reportar usuario (requiere auth)
Route::post('/usuario/reportar', [ReporteController::class, 'store'])->name('usuario.reportar')->middleware('auth');



Route::get('/quiero-ser-chambeador', function () {
    if (\Illuminate\Support\Facades\Auth::check()) {
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($user->id_rol == 2) {
            // Solo redirigir al dashboard si ya está verificado (kyc aprobado = 2)
            $verification = $user->kycVerification;
            if ($verification && $verification->id_estatus_validacion == 2) {
                return redirect()->route('chambeador.dashboard');
            }
            // Si está pendiente, mostrar el landing normalmente
        }
        if ($user->id_rol == 3)
            return redirect()->route('cliente.mis-solicitudes');
        if ($user->id_rol == 1)
            return redirect()->route('admin.dashboard');
    }
    return view('auth.landing-chambeador');
})->name('landing.chambeador');

// Auth Routes
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLogin')->name('login');
    Route::get('/login/cliente', 'showLoginCliente')->name('login.cliente');
    Route::get('/login/chambeador', 'showLoginChambeador')->name('login.chambeador');
    // SEGURIDAD: Protección contra ataques de fuerza bruta (Límite: 5 intentos por minuto)
    Route::post('/login', 'login')->middleware('throttle:5,1');

    // FUNCIONALIDAD: Recuperación de contraseña
    Route::get('password/reset', 'showLinkRequestForm')->name('password.request');
    Route::post('password/email', 'sendResetLinkEmail')->name('password.email');

    Route::get('/createcount', 'showRegister')->name('createcount');
    Route::get('/register/cliente', 'showRegisterCliente')->name('register.cliente');
    Route::get('/register/chambeador', 'showRegisterChambeador')->name('register.chambeador');
    Route::post('/register', 'register')->name('register');

    Route::get('/verification', 'showVerification')->name('verification');
    Route::get('/verification/pending', function () {
        return view('auth.verification-pending');
    })->name('verification.pending')->middleware('auth');

    Route::post('/logout', 'logout')->name('logout');

    // Google Auth
    Route::get('/auth/google', 'redirectToGoogle')->name('auth.google');
    Route::get('/auth/google/callback', 'handleGoogleCallback');
    // Mobile handshake: intercambia token temporal por sesión en el WebView
    Route::get('/auth/mobile-callback', 'mobileCallback')->name('auth.mobile.callback');
    // Mobile bridge: página HTML en Chrome que redirige al Custom URL Scheme de la app
    Route::get('/auth/mobile-bridge', function (\Illuminate\Http\Request $request) {
        $token = $request->input('token');
        return view('auth.mobile-bridge', compact('token'));
    })->name('auth.mobile.bridge');

    // Complete Register (Chambeador)
    Route::get('/register/chambeador/complete', 'showCompleteChambeadorRegister')->name('register.chambeador.complete');
    Route::post('/register/chambeador/complete', 'completeChambeadorRegister')->name('register.chambeador.complete.store');

    // Complete Register (Cliente)
    Route::get('/register/cliente/complete', 'showCompleteClienteRegister')->name('register.cliente.complete');
    Route::post('/register/cliente/complete', 'completeClienteRegister')->name('register.cliente.complete.store');

    // VACIAR PERFIL: Para volver a rellenar datos a mano (Personal Oscar)
    Route::post('/perfil/reset', 'resetProfile')->name('perfil.reset')->middleware('auth');

    Route::get('password/reset/{token}', 'showResetForm')->name('password.reset');
    Route::post('password/reset', 'resetPassword')->name('password.update');
});

// Verificación de email para clientes
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (\Illuminate\Foundation\Auth\EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect()->route('cliente.mis-solicitudes');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (\Illuminate\Http\Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('status', 'verification-link-sent');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// ✅ Flujo de trabajo en chat (compartido entre cliente y chambeador)
Route::controller(ChatController::class)->middleware('auth')->group(function () {
    Route::post('/chat/{idCanal}/iniciar-trabajo',   'iniciarTrabajo')->name('chat.iniciar-trabajo');
    Route::post('/chat/{idCanal}/terminar-trabajo',  'terminarTrabajo')->name('chat.terminar-trabajo');
    Route::post('/chat/{idCanal}/confirmar-trabajo', 'confirmarTrabajo')->name('chat.confirmar-trabajo');
});

// ✅ Calificación mutua — POST compartido entre cliente y chambeador
Route::post('/calificacion', [CalificacionController::class, 'store'])->middleware('auth')->name('calificacion.store');

/* |-------------------------------------------------------------------------- | Rutas Legales |-------------------------------------------------------------------------- */
Route::prefix('legal')->name('legal.')->group(function () {
    Route::get('/terminos-cliente', function () {
        return view('legal.terminos-cliente');
    })->name('terminos-cliente');

    Route::get('/terminos-chambeador', function () {
        return view('legal.terminos-chambeador');
    })->name('terminos-chambeador');

    Route::get('/privacidad', function () {
        return view('legal.privacidad');
    })->name('privacidad');
});


/* |-------------------------------------------------------------------------- | Rutas Administrador |-------------------------------------------------------------------------- */
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->controller(AdminController::class)->group(function () {
    Route::get('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/users', 'users')->name('users');
    Route::post('/users/{id}/toggle-block', 'toggleUserBlock')->name('users.toggle-block');
    Route::post('/users/{id}/send-warning', 'sendUserWarning')->name('users.send-warning');
    Route::get('/verifications', 'verifications')->name('verifications');
    Route::post('/verifications/{id}/approve', 'approveChambeador')->name('verifications.approve');
    Route::post('/verifications/{id}/reject', 'rejectChambeador')->name('verifications.reject');
    Route::get('/jobs', 'jobs')->name('jobs');
    Route::get('/jobs/{id}', 'showJob')->name('jobs.show');
    Route::post('/jobs/{id}/deactivate', 'deactivateJob')->name('jobs.deactivate');
    Route::get('/appeals', 'appeals')->name('appeals');
    Route::post('/appeals/{id}/approve', 'approveAppeal')->name('appeals.approve');
    Route::post('/appeals/{id}/reject', 'rejectAppeal')->name('appeals.reject');
    // Chat de Apelación (Admin)
    Route::post('/appeals/{id_bloqueo}/chat/send', [ApelacionChatController::class, 'sendMessage'])->name('admin.apelacion.chat.send');
    Route::get('/appeals/{id_bloqueo}/chat/messages', [ApelacionChatController::class, 'getMessages'])->name('admin.apelacion.chat.messages');
    Route::get('/settings', 'settings')->name('settings');
    Route::post('/settings', 'saveSettings')->name('settings.save');
    Route::delete('/users/{id}', 'deleteUser')->name('users.delete');
    // Reportes de Usuarios
    Route::get('/reportes', 'reportes')->name('reportes');
    Route::post('/reportes/{id}/resolve', 'resolveReport')->name('reportes.resolve');
});



/* |-------------------------------------------------------------------------- | Rutas Chambeador |-------------------------------------------------------------------------- */
Route::prefix('chambeador')->name('chambeador.')->middleware(['auth', 'role:chambeador', 'verified_chambeador'])->controller(ChambeadorController::class)->group(function () {
    Route::get('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/dashboard/updates', 'dashboardUpdates')->name('dashboard.updates');

    // Gestión de Servicios (Buscar Trabajo)
    Route::get('/buscar', 'buscarChamba')->name('buscar');
    Route::get('/servicios', 'servicios')->name('servicios');
    Route::get('/mis-trabajos', 'misTrabajos')->name('mis-trabajos');
    Route::get('/servicio/{id}', 'mostrarDetalle')->name('servicio.detalle');

    // Gestión de Propuestas
    Route::get('/propuestas', 'propuestas')->name('propuestas');
    Route::get('/generarpropuesta/{id}', 'generarPropuesta')->name('generarpropuesta');
    Route::get('/modificarpropuesta/{id}', 'modificarPropuesta')->name('modificarpropuesta');
    Route::post('/propuesta/store', [ProposalController::class, 'store'])->name('propuesta.store');
    Route::delete('/propuesta/{id}/cancelar', [ProposalController::class, 'cancelarPropuesta'])->name('propuesta.cancelar');
    Route::post('/oferta/{id}/accept', [ProposalController::class, 'acceptByChambeador'])->name('oferta.accept');
    Route::post('/oferta/{id}/reject', [ProposalController::class, 'rejectByChambeador'])->name('oferta.reject');

    // Perfil y Mensajes
    Route::get('/miperfil', 'miPerfil')->name('miperfil');
    Route::get('/miperfiledit', 'editarPerfil')->name('miperfiledit');
    Route::post('/miperfiledit', 'updatePerfil')->name('perfil.update');
    Route::get('/mensajes', fn() => redirect()->route('chambeador.chat.index'))->name('mensajes');

    // Perfil público de un cliente (para que el chambeador lo vea)
    Route::get('/cliente/{id}', 'verPerfilCliente')->name('cliente.perfil');

    // ✅ Calificación — el chambeador califica al cliente
    Route::get('/solicitud/{idSolicitud}/calificar', [CalificacionController::class, 'create'])->name('calificacion.create');

    // Chat (Contexto Chambeador)
    Route::controller(ChatController::class)->prefix('mensajes')->name('chat.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/iniciar/{idSolicitud}', 'iniciarChat')->name('iniciar');
        Route::get('/{idCanal}', 'show')->name('show');
        Route::post('/{idCanal}/send', 'sendMessage')->name('send');
        Route::get('/{idCanal}/fetch', 'fetchMessages')->name('fetch');
    });

    // Módulo Premium
    Route::controller(\App\Http\Controllers\PremiumController::class)->name('premium.')->prefix('premium')->group(function () {
        Route::get('/planes', 'index')->name('planes');
        Route::get('/checkout', 'checkout')->name('checkout');
        Route::post('/process', 'processPayment')->name('process');
        Route::get('/success', 'success')->name('success');
    });
});


/* |-------------------------------------------------------------------------- | Rutas Cliente |-------------------------------------------------------------------------- */
Route::prefix('cliente')->name('cliente.')->middleware(['auth', 'role:cliente', 'verified'])->group(function () {

    // Dashboard & Perfil
    Route::controller(ClienteController::class)->group(function () {
        Route::get('/dashboard', 'dashboard')->name('dashboard');
        Route::get('/dashboard/updates', 'dashboardUpdates')->name('dashboard.updates');
        Route::get('/chambitas-cercanas', 'chambitasCercanas')->name('chambitas-cercanas');
        Route::get('/chambeador/{id}', 'verPerfilChambeador')->name('chambeador-perfil');
        Route::get('/mis-solicitudes', 'misSolicitudes')->name('mis-solicitudes');
        Route::get('/crear-propuesta/{chambeadorId}', 'crearPropuesta')->name('crear-propuesta');

        // Flujo: Gestión de Ofertas Recibidas
        Route::get('/oferta/{solicitudId}', 'verOferta')->name('ver-oferta');

        Route::get('/mensajes', 'mensajes')->name('mensajes');
        Route::get('/perfil', 'miPerfil')->name('miperfil');
        Route::get('/perfil/editar', 'editarPerfil')->name('editar-perfil');
        Route::post('/perfil/editar', 'updatePerfil')->name('perfil.update');

        Route::get('/chambeador/{id}/contactar', 'contactarChambeador')->name('contactar-directo');
        Route::post('/oferta/store', 'storeOferta')->name('oferta.store');
    });

    // Rutas accept/reject de propuestas
    Route::post('/propuesta/{id}/accept', [ProposalController::class, 'accept'])->name('propuesta.accept');
    Route::post('/propuesta/{id}/reject', [ProposalController::class, 'reject'])->name('propuesta.reject');

    // ✅ Calificación — el cliente califica al chambeador
    Route::get('/solicitud/{idSolicitud}/calificar', [CalificacionController::class, 'create'])->name('calificacion.create');

    // Chat (Contexto Cliente)
    Route::controller(ChatController::class)->prefix('chat')->name('chat.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/iniciar/{idSolicitud}', 'iniciarChat')->name('iniciar');
        Route::get('/{idCanal}', 'show')->name('show');
        Route::post('/{idCanal}/send', 'sendMessage')->name('send');
        Route::get('/{idCanal}/fetch', 'fetchMessages')->name('fetch');
    });

    // Flujo: Publicación de Solicitudes
    Route::controller(ServiceRequestController::class)->group(function () {
        Route::get('/solicitud/crear', 'create')->name('solicitud.create');
        Route::post('/solicitud', 'store')->name('solicitud.store');
        Route::get('/solicitud/{id}/editar', 'edit')->name('solicitud.edit');
        Route::put('/solicitud/{id}', 'update')->name('solicitud.update');
        Route::delete('/solicitud/{id}', 'destroy')->name('solicitud.destroy');
    });
});

Route::get('/debug/version', function () {
    $hasEdit    = Route::has('cliente.solicitud.edit');
    $hasUpdate  = Route::has('cliente.solicitud.update');
    $hasDestroy = Route::has('cliente.solicitud.destroy');
    return response()->json([
        'version'     => 'VERSION_3_RESTORED_ROUTES',
        'has_edit'    => $hasEdit,
        'has_update'  => $hasUpdate,
        'has_destroy' => $hasDestroy,
    ]);
});

