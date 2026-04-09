<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'Premium') - Chambitas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    @vite(['resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
        
        /* Safe Area Utilities - Aggressive Fix */
        .pt-safe {
            padding-top: max(24px, env(safe-area-inset-top, 44px)) !important;
        }

        .pb-safe {
            padding-bottom: max(20px, env(safe-area-inset-bottom, 24px)) !important;
        }

        @media (max-width: 640px) {
            .pt-safe {
                padding-top: 40px !important;
            }
            .pt-safe {
                padding-top: max(24px, env(safe-area-inset-top)) !important;
            }
        }
    </style>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen dark:bg-slate-900 transition-colors duration-200">

    <!-- Simple Header for Premium Flow -->
    <header class="bg-white border-b border-gray-100 h-16 box-content pt-safe px-4 flex items-center justify-between sticky top-0 z-50 shadow-sm dark:bg-slate-800 dark:border-slate-700">
        <div class="flex items-center w-full justify-between">
            <a href="javascript:history.back()" class="p-2 -ml-2 text-gray-400 hover:text-gray-900 rounded-full hover:bg-gray-100 transition dark:hover:text-white dark:hover:bg-slate-700">
                <i data-lucide="arrow-left" class="w-6 h-6"></i>
            </a>
            
            <span class="font-bold text-gray-900 text-lg absolute left-1/2 transform -translate-x-1/2 w-full text-center pointer-events-none dark:text-white">
                @yield('header-title', 'Premium')
            </span>
            
            <div class="w-10"></div> <!-- Spacer for center alignment -->
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 w-full max-w-6xl mx-auto p-4 md:p-8 pb-safe">
        @yield('content')
    </main>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
