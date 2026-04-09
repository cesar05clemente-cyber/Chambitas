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
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'chambitas-yellow': '#FBBF24',
                        'chambitas-blue': '#2563EB',
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">


    <style>
        body {
            font-family: 'Inter', sans-serif;
            transition: background-color 0.3s ease, color 0.3s ease;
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

        /* FAB Toggle Styling */
        #theme-toggle-fab {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            z-index: 100;
            width: 3.5rem;
            height: 3.5rem;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* Fix Autocomplete/Autofill styles */
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 1000px white inset !important;
            -webkit-text-fill-color: #1f2937 !important; /* text-gray-900 */
            transition: background-color 5000s ease-in-out 0s;
        }

        html.dark input:-webkit-autofill,
        html.dark input:-webkit-autofill:hover,
        html.dark input:-webkit-autofill:focus,
        html.dark input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 1000px #1e293b inset !important; /* slate-800 */
            -webkit-text-fill-color: #f8fafc !important; /* slate-50 */
        }

        .dark #theme-toggle-fab {
            background: rgba(30, 41, 59, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #facc15;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3), 0 0 20px rgba(250, 204, 21, 0.2);
        }

        #theme-toggle-fab:hover {
            transform: scale(1.1) rotate(12deg);
        }

        #theme-toggle-fab:active {
            transform: scale(0.95);
        }
    </style>
    <script>
        // Check for theme in localStorage before page load to prevent flicker
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    @stack('styles')
</head>

<body class="bg-white text-gray-900 dark:bg-slate-900 dark:text-slate-100 min-h-screen flex flex-col pb-safe">

    @yield('content')

    <!-- Floating Action Button Toggle -->
    <button id="theme-toggle-fab" aria-label="Cambiar Tema" onclick="toggleTheme()">
        <span id="theme-toggle-icon-light" class="block dark:hidden">
            <i data-lucide="moon" class="w-6 h-6 text-slate-800"></i>
        </span>
        <span id="theme-toggle-icon-dark" class="hidden dark:block">
            <i data-lucide="sun" class="w-6 h-6 text-yellow-400"></i>
        </span>
    </button>

    <script>
        lucide.createIcons();

        function toggleTheme() {
            const html = document.documentElement;
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
        }
    </script>
    @vite(['resources/js/app.js'])
    @stack('scripts')
</body>

</html>