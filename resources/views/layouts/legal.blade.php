<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'Legal') - Chambitas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .pt-safe { padding-top: max(24px, env(safe-area-inset-top, 24px)); }
        .pb-safe { padding-bottom: max(24px, env(safe-area-inset-bottom, 24px)); }
    </style>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

    <!-- Simple Header for Legal Pages -->
    <header class="bg-white/90 backdrop-blur-md border-b border-gray-100 pt-safe px-4 py-3 sticky top-0 z-50">
        <div class="max-w-4xl mx-auto flex items-center justify-between">
            <a href="{{ url('/') }}" class="p-2 -ml-2 text-gray-400 hover:text-gray-900 rounded-full hover:bg-gray-100 transition">
                <i data-lucide="x" class="w-6 h-6"></i>
            </a>
            
            <div class="flex items-center gap-2">
                <i data-lucide="scale" class="w-5 h-5 text-gray-400"></i>
                <span class="font-bold text-gray-900 text-sm">Centro Legal</span>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 w-full max-w-5xl mx-auto pb-safe">
        @yield('content')
    </main>

    <footer class="py-6 text-center text-gray-400 text-xs pb-safe">
        &copy; {{ date('Y') }} Chambitas. Todos los derechos reservados.
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
