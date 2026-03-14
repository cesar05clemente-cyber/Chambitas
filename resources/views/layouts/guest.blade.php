<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#FBBF24">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <title>@yield('title', 'Chambitas')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">


    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Safe Area Utilities with Fallbacks */
        .pt-safe {
            padding-top: max(24px, env(safe-area-inset-top, 44px));
        }

        .pb-safe {
            padding-bottom: max(20px, env(safe-area-inset-bottom, 24px));
        }

        /* Common Custom Colors */
        .bg-chambitas-yellow {
            background-color: #FBBF24;
        }

        .text-chambitas-yellow {
            color: #EAB308;
        }

        .bg-chambitas-blue {
            background-color: #2563EB;
        }

        /* Utility for sticky headers to respect safe area */
        .sticky-header {
            position: sticky;
            top: 0;
            z-index: 50;
            /* Force padding to include safe area + generic padding */
            padding-top: calc(env(safe-area-inset-top, 0px) + 24px) !important;
            padding-bottom: 16px !important;
            height: auto !important;
        }

        /* Mobile specific adjustments just in case env() is 0 on some devices */
        @media (max-width: 640px) {
            .sticky-header {
                padding-top: 40px !important;
                /* Hardcode minimal safe area for mobile */
            }

                .sticky-header {
                    padding-top: calc(env(safe-area-inset-top) + 16px) !important;
                }
        }
    </style>
    @stack('styles')
</head>

<body class="bg-white text-gray-900 min-h-screen flex flex-col pb-safe">

    @yield('content')

    <script>
        lucide.createIcons();
    </script>
    @vite(['resources/js/app.js'])
    @stack('scripts')
</body>

</html>