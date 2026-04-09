<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    
    <!-- Prevents browser caching to fix the back button after logout -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>@yield('title', 'Chambitas') - Chambeador</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/js/app.js'])
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Custom Toggle Switch for Availability */
        .toggle-checkbox:checked {
            right: 0;
            border-color: #22c55e;
        }

        .toggle-checkbox:checked+.toggle-label {
            background-color: #22c55e;
        }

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
        /* Prevenir salto de layout al abrir SweetAlert2 */
        body.swal2-shown,
        html.swal2-height-auto {
            padding-right: 0 !important;
            margin-right: 0 !important;
            overflow: hidden !important;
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

<body class="bg-gray-50 flex h-screen overflow-hidden dark:bg-slate-900 transition-colors duration-300">

    <!-- Mobile Sidebar Overlay -->
    <div id="sidebar-overlay" onclick="toggleSidebar()"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm z-20 hidden transition-opacity opacity-0 lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="sidebar"
        class="w-64 bg-white border-r border-gray-200 flex flex-col fixed inset-y-0 left-0 transform -translate-x-full transition-transform duration-300 lg:relative lg:translate-x-0 lg:flex z-30 shadow-xl lg:shadow-none dark:bg-slate-800 dark:border-slate-700">

        <!-- Brand -->
        <div class="h-16 box-content pt-safe flex items-center justify-between px-6 border-b border-gray-100 dark:border-slate-700">
            <div class="flex items-center">
                <div
                    class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center mr-3 font-black text-white shrink-0 dark:bg-blue-500">
                    CH
                </div>
                <span class="text-xl font-bold tracking-tight text-gray-800 dark:text-white">Chambitas</span>
            </div>
            <!-- Close button for mobile -->
            <button onclick="toggleSidebar()" class="lg:hidden text-gray-500 hover:text-gray-900 dark:text-slate-400 dark:hover:text-white">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>

        <!-- Nav -->
        <nav class="flex-1 overflow-y-auto py-4">
            <ul class="space-y-1 px-3">
                <li>
                    <a href="{{ route('chambeador.dashboard') }}"
                        class="flex items-center px-3 py-2.5 {{ request()->routeIs('chambeador.dashboard') ? 'bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 dark:text-slate-400 dark:hover:bg-slate-700/50 dark:hover:text-white' }} rounded-lg group transition-colors">
                        <i data-lucide="layout-dashboard" class="w-5 h-5 lg:mr-3 shrink-0 group-hover:text-blue-600 dark:group-hover:text-blue-400"></i>
                        <span class="font-medium">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('chambeador.servicios') }}"
                        class="flex items-center px-3 py-2.5 {{ request()->routeIs(['chambeador.servicios', 'chambeador.servicio.detalle', 'chambeador.generarpropuesta']) ? 'bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 dark:text-slate-400 dark:hover:bg-slate-700/50 dark:hover:text-white' }} rounded-lg group transition-colors">
                        <i data-lucide="briefcase" class="w-5 h-5 lg:mr-3 shrink-0 group-hover:text-blue-600 dark:group-hover:text-blue-400"></i>
                        <span class="font-medium">Buscar Chamba</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('chambeador.mis-trabajos') }}"
                        class="flex items-center px-3 py-2.5 {{ request()->routeIs(['chambeador.mis-trabajos', 'chambeador.propuestas', 'chambeador.modificarpropuesta']) ? 'bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 dark:text-slate-400 dark:hover:bg-slate-700/50 dark:hover:text-white' }} rounded-lg group transition-colors">
                        <i data-lucide="clipboard-list" class="w-5 h-5 lg:mr-3 shrink-0 group-hover:text-blue-600 dark:group-hover:text-blue-400"></i>
                        <span class="font-medium">Mis Trabajos</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('chambeador.chat.index') }}"
                        class="flex items-center px-3 py-2.5 {{ request()->routeIs('chambeador.chat.*') ? 'bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 dark:text-slate-400 dark:hover:bg-slate-700/50 dark:hover:text-white' }} rounded-lg group transition-colors">
                        <i data-lucide="message-square" class="w-5 h-5 lg:mr-3 shrink-0 group-hover:text-blue-600 dark:group-hover:text-blue-400"></i>
                        <span class="font-medium">Mensajes</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('chambeador.miperfil') }}"
                        class="flex items-center px-3 py-2.5 {{ request()->routeIs(['chambeador.miperfil', 'chambeador.miperfiledit']) ? 'bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 dark:text-slate-400 dark:hover:bg-slate-700/50 dark:hover:text-white' }} rounded-lg group transition-colors">
                        <i data-lucide="user" class="w-5 h-5 lg:mr-3 shrink-0 group-hover:text-blue-600 dark:group-hover:text-blue-400"></i>
                        <span class="font-medium">Mi Perfil</span>
                    </a>
                </li>
                <li class="mt-4">
                    <a href="{{ route('chambeador.premium.planes') }}"
                        class="flex items-center px-3 py-2.5 {{ request()->routeIs('chambeador.premium.*') ? 'bg-yellow-400 text-black dark:bg-yellow-500' : 'bg-yellow-400/10 text-yellow-700 hover:bg-yellow-400 hover:text-black dark:bg-yellow-900/20 dark:text-yellow-400 dark:hover:bg-yellow-500 dark:hover:text-black' }} rounded-lg group transition-colors border border-yellow-400/20">
                        <i data-lucide="crown"
                            class="w-5 h-5 lg:mr-3 shrink-0 {{ request()->routeIs('chambeador.premium.*') ? 'text-black' : 'text-yellow-500 group-hover:text-black dark:group-hover:text-black' }}"></i>
                        <span class="font-bold">Hazte Premium</span>
                    </a>
                </li>
            </ul>
        </nav>



        <!-- User Footer -->
        <div class="p-4 border-t border-gray-100 dark:border-slate-700 pb-safe space-y-4">

            <!-- Botón de Tema (Integrado) -->
            <button onclick="toggleTheme()" class="w-full flex items-center gap-3 hover:opacity-80 transition-opacity group text-left">
                <div class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center shrink-0 dark:bg-slate-700 transition-colors">
                    <span class="block dark:hidden text-slate-600">
                        <i data-lucide="moon" class="w-4 h-4"></i>
                    </span>
                    <span class="hidden dark:block text-yellow-400">
                        <i data-lucide="sun" class="w-4 h-4"></i>
                    </span>
                </div>
                <div class="block overflow-hidden">
                    <p class="text-sm font-medium text-gray-900 truncate dark:text-white dark:hidden">Modo Oscuro</p>
                    <p class="text-sm font-medium text-gray-900 truncate hidden dark:block dark:text-white">Modo Claro</p>
                    <p class="text-xs text-gray-500 truncate dark:text-slate-400">Cambiar apariencia</p>
                </div>
            </button>

            <a href="{{ route('logout') }}" onclick="event.preventDefault(); confirmarCerrarSesionChambeador();"
                class="flex items-center gap-3 hover:opacity-80 transition-opacity pt-2 border-t border-gray-50 dark:border-slate-700/50">
                <div
                    class="w-9 h-9 rounded-full bg-red-50 hover:bg-red-100 flex items-center justify-center shrink-0 dark:bg-red-900/30 dark:hover:bg-red-900/50 transition-colors">
                    <i data-lucide="log-out" class="w-4 h-4 text-red-500 dark:text-red-400"></i>
                </div>
                <div class="block overflow-hidden">
                    <p class="text-sm font-medium text-gray-900 truncate dark:text-white">
                        {{ auth()->check() ? auth()->user()->nombre_completo : 'María García' }}</p>
                    <p class="text-xs text-red-500 truncate dark:text-red-400">Cerrar Sesión</p>
                </div>
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
                <input type="hidden" name="redirect_to" value="{{ route('login.chambeador') }}">
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col overflow-hidden relative">
        <!-- Topbar -->
        <header
            class="h-16 box-content pt-safe bg-yellow-400 border-b border-yellow-500 flex items-center justify-between px-4 md:px-8 z-10 w-full shadow-md dark:bg-slate-800 dark:border-slate-900">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 text-gray-900 hover:bg-black/10 dark:text-white dark:hover:bg-white/10 rounded-lg mr-2 z-50">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
                <h2 class="text-lg font-bold text-gray-900 hidden sm:block dark:text-white">
                    @yield('header-title', '¡Hola, Chambeador! 👋')</h2>
            </div>

            <div class="flex items-center gap-3 md:gap-6">

            </div>
        </header>

        <!-- Content -->
        <div class="flex-1 overflow-y-auto p-4 md:p-8 pb-safe">
            {{-- Global Flash Messages --}}
            @if(session('success'))
                <div id="global-success-alert" class="mb-4 bg-green-50 border border-green-200 rounded-xl overflow-hidden shadow-sm relative transition-all duration-300">
                    <div class="p-4 flex items-start gap-3">
                        <i data-lucide="check-circle" class="w-5 h-5 text-green-500 shrink-0 mt-0.5"></i>
                        <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                    </div>
                    <!-- Línea de progreso -->
                    <div class="h-1 bg-green-200 w-full absolute bottom-0 left-0">
                        <div class="h-full bg-green-500 transition-all ease-linear" style="width: 100%; transition-duration: 3000ms" id="alert-progress-bar"></div>
                    </div>
                </div>
                
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const alert = document.getElementById('global-success-alert');
                        const bar = document.getElementById('alert-progress-bar');
                        if(alert && bar) {
                            // Iniciar animación
                            setTimeout(() => {
                                bar.style.width = '0%';
                            }, 50);

                            // Desvanecer y remover después de 3 segundos
                            setTimeout(() => {
                                alert.style.opacity = '0';
                                alert.style.transform = 'translateY(-10px)';
                                setTimeout(() => alert.remove(), 300);
                            }, 3000);
                        }
                    });
                </script>
            @endif

            @if(session('error'))
                <div id="global-error-alert" class="mb-4 bg-red-50 border-l-4 border-red-500 rounded-r-lg shadow-sm flex items-start gap-3 dark:bg-red-900/30 dark:border-red-600">
                    <div class="p-4 flex items-start gap-3">
                        <i data-lucide="alert-circle" class="w-5 h-5 text-red-500 shrink-0 mt-0.5 dark:text-red-400"></i>
                        <p class="text-sm font-medium text-red-800 dark:text-red-300">{{ session('error') }}</p>
                    </div>
                    <!-- Línea de progreso -->
                    <div class="h-1 bg-red-200 w-full absolute bottom-0 left-0 dark:bg-red-800">
                        <div class="h-full bg-red-500 transition-all ease-linear dark:bg-red-500" style="width: 100%; transition-duration: 4000ms" id="error-progress-bar"></div>
                    </div>
                </div>
                
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const alert = document.getElementById('global-error-alert');
                        const bar = document.getElementById('error-progress-bar');
                        if(alert && bar) {
                            // Iniciar animación
                            setTimeout(() => {
                                bar.style.width = '0%';
                            }, 50);

                            // Desvanecer y remover después de 4 segundos
                            setTimeout(() => {
                                alert.style.opacity = '0';
                                alert.style.transform = 'translateY(-10px)';
                                setTimeout(() => alert.remove(), 300);
                            }, 4000);
                        }
                    });
                </script>
            @endif

            @yield('content')
        </div>
    </main>



    <script>
        lucide.createIcons();

        // Confirmación de Cerrar Sesión
        function confirmarCerrarSesionChambeador() {
            Swal.fire({
                title: '¿Cerrar sesión?',
                text: '¿Estás seguro de que deseas cerrar tu sesión?',
                icon: 'question',
                width: '22rem',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, salir',
                cancelButtonText: 'No, quedarme',
                reverseButtons: true,
                scrollbarPadding: false,
                customClass: {
                    popup: 'rounded-3xl shadow-2xl',
                    confirmButton: 'rounded-xl font-bold py-2 px-4 text-sm',
                    cancelButton: 'rounded-xl font-bold py-2 px-4 text-sm'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            });
        }

        // Sidebar Elements
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        // Touch Handling for Swipe
        let touchStartX = 0;
        let touchEndX = 0;

        document.addEventListener('touchstart', e => {
            touchStartX = e.changedTouches[0].screenX;
        });

        document.addEventListener('touchend', e => {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        });

        function handleSwipe() {
            if (window.innerWidth >= 1024) return; // Ignore swipe on desktop

            const swipeThreshold = 50; // Minimum distance for swipe
            const edgeThreshold = 50; // Only swipe from left edge to open

            // Swipe Right (Open)
            if (touchEndX - touchStartX > swipeThreshold) {
                // Only if starting near left edge and sidebar is closed
                if (touchStartX < edgeThreshold && sidebar.classList.contains('-translate-x-full')) {
                    openSidebar();
                }
            }

            // Swipe Left (Close)
            if (touchStartX - touchEndX > swipeThreshold) {
                // Only if sidebar is open
                if (!sidebar.classList.contains('-translate-x-full')) {
                    closeSidebar();
                }
            }
        }

        function toggleSidebar() {
            if (sidebar.classList.contains('-translate-x-full')) {
                openSidebar();
            } else {
                closeSidebar();
            }
        }

        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');
            // Show overlay
            overlay.classList.remove('hidden');
            // Small delay to allow display:block to apply before opacity transition
            setTimeout(() => {
                overlay.classList.remove('opacity-0');
            }, 10);
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('opacity-0');
            setTimeout(() => {
                overlay.classList.add('hidden');
            }, 300); // Wait for transition
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
    <script>
        // Tema Toggle FAB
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

        // Interceptar la flecha de "Atrás" del navegador
        history.pushState(null, null, location.href);
        window.addEventListener('popstate', function(event) {
            Swal.fire({
                title: '¿Cerrar sesión?',
                text: "Esto cerrará tu sesión actual. ¿Deseas continuar?",
                icon: 'question',
                width: '22rem',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, salir',
                cancelButtonText: 'No, quedarme',
                reverseButtons: true,
                scrollbarPadding: false,
                customClass: {
                    popup: 'rounded-3xl shadow-2xl',
                    confirmButton: 'rounded-xl font-bold py-2 px-4 text-sm',
                    cancelButton: 'rounded-xl font-bold py-2 px-4 text-sm'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                } else {
                    history.pushState(null, null, location.href);
                }
            });
        });
    </script>
</body>

</html>