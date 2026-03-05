<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        /**
         * SEGURIDAD: Límite de Sesiones (Session Limiting)
         * Activa la invalidación de sesiones en otros dispositivos/pestañas
         * para evitar conflictos de rol en el mismo navegador.
         */
        $middleware->authenticateSessions();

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