<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        channels: __DIR__.'/../routes/channels.php',
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        /**
         * STRIPE: Excluir la ruta del webhook de la protección CSRF
         * Stripe envía POST sin token CSRF, por eso debe estar excluida.
         */
        $middleware->validateCsrfTokens(except: [
            'stripe/webhook',
        ]);

        /**
         * SEGURIDAD: Límite de Sesiones (Session Limiting)
         * Activa la invalidación de sesiones en otros dispositivos/pestañas
         * para evitar conflictos de rol en el mismo navegador.
         */
        $middleware->authenticateSessions();

        /**
         * Middleware global para rutas WEB: Verifica si la cuenta está bloqueada
         */
        $middleware->appendToGroup('web', \App\Http\Middleware\CheckIfBlocked::class);

        /**
         * Middleware global para rutas WEB: Verifica si la plataforma está en mantenimiento
         */
        $middleware->appendToGroup('web', \App\Http\Middleware\CheckMaintenanceMode::class); // ✅ AGREGADO

        /**
         * TUS ALIAS EXISTENTES + verified para verificación de email
         */
        $middleware->alias([
            'verified_chambeador' => \App\Http\Middleware\EnsureChambeadorVerified::class,
            'role' => \App\Http\Middleware\EnsureRole::class,
            'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class, // ✅ AGREGADO
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();