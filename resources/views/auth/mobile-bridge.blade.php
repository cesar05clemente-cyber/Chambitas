<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chambitas - Iniciando sesión...</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #1a1a2e;
            color: white;
            font-family: sans-serif;
            text-align: center;
        }
        .spinner {
            width: 48px;
            height: 48px;
            border: 4px solid rgba(255,255,255,0.2);
            border-top-color: #EAB308;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin-bottom: 24px;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        p { opacity: 0.7; font-size: 14px; }
    </style>
</head>
<body>
    <div class="spinner"></div>
    <h2>¡Bienvenido!</h2>
    <p>Abriendo la aplicación...</p>

    <script>
        /**
         * Mobile Bridge Page
         * Esta página corre en Chrome Custom Tabs después del login de Google.
         * Como Chrome y el WebView de Capacitor no comparten cookies, usamos un
         * Custom URL Scheme (com.chambitas.app://) para pasar el token al WebView.
         * El Custom Scheme no necesita verificación como los HTTPS App Links.
         */
        (function () {
            const token = '{{ $token }}';
            const customSchemeUrl = 'com.chambitas.app://auth?token=' + encodeURIComponent(token);

            // Intentar abrir la app con el custom scheme
            window.location.href = customSchemeUrl;

            // Fallback: si en 2.5 segundos no se abrió la app, redirigir a /auth/mobile-callback
            // (esto ocurre en contexto web, no en la app nativa)
            setTimeout(function () {
                window.location.href = '/auth/mobile-callback?token=' + encodeURIComponent(token);
            }, 2500);
        })();
    </script>
</body>
</html>
