<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'Legal') - Chambitas</title>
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
        .pt-safe { padding-top: max(24px, env(safe-area-inset-top, 24px)); }
        .pb-safe { padding-bottom: max(24px, env(safe-area-inset-bottom, 24px)); }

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
</head>
<body class="bg-gray-50 flex flex-col min-h-screen dark:bg-slate-900 transition-colors duration-300">

    <!-- Simple Header for Legal Pages -->
    <header class="bg-white/90 backdrop-blur-md border-b border-gray-100 pt-safe px-4 py-3 sticky top-0 z-50 dark:bg-slate-900/90 dark:border-slate-800 transition-colors duration-300">
        <div class="max-w-4xl mx-auto flex items-center justify-between">
            <a href="{{ url('/') }}" class="p-2 -ml-2 text-gray-400 hover:text-gray-900 rounded-full hover:bg-gray-100 transition dark:hover:bg-slate-800 dark:hover:text-white">
                <i data-lucide="x" class="w-6 h-6"></i>
            </a>
            
            <div class="flex items-center gap-2">
                <i data-lucide="scale" class="w-5 h-5 text-gray-400 dark:text-slate-500"></i>
                <span class="font-bold text-gray-900 text-sm dark:text-white">Centro Legal</span>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 w-full max-w-5xl mx-auto pb-safe">
        @yield('content')
    </main>

    <footer class="py-6 text-center text-gray-400 text-xs pb-safe dark:text-slate-600">
        &copy; {{ date('Y') }} Chambitas. Todos los derechos reservados.
    </footer>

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
</body>
</html>
