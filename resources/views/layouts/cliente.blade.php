<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">

    <!-- Prevents browser caching to fix the back button after logout -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>@yield('title', 'Chambitas') - Cliente</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/js/app.js'])
    <style>
        body {
            font-family: 'Inter', sans-serif;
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
    </style>
    @stack('styles')
</head>

<body class="bg-gray-50 flex h-screen overflow-hidden">

    <!-- Mobile Sidebar Overlay -->
    <div id="sidebar-overlay" onclick="toggleSidebar()"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm z-20 hidden transition-opacity opacity-0 lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="sidebar"
        class="w-64 bg-white border-r border-gray-200 flex flex-col fixed inset-y-0 left-0 transform -translate-x-full transition-transform duration-300 lg:relative lg:translate-x-0 lg:flex z-30 shadow-xl lg:shadow-none">

        <!-- Brand -->
        <div class="h-16 box-content pt-safe flex items-center justify-between px-6 border-b border-gray-100">
            <div class="flex items-center">
                <div
                    class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center mr-3 font-black text-white shrink-0">
                    CH
                </div>
                <span class="text-xl font-bold tracking-tight text-gray-800">Chambitas</span>
            </div>
            <!-- Close button for mobile -->
            <button onclick="toggleSidebar()" class="lg:hidden text-gray-500 hover:text-gray-900">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>

        <!-- Nav -->
        <nav class="flex-1 overflow-y-auto py-4">
            <ul class="space-y-1 px-3">
                <li>
                    <a href="{{ route('cliente.dashboard') }}"
                        class="flex items-center px-3 py-2.5 {{ request()->routeIs('cliente.dashboard') ? 'bg-blue-50 text-blue-600' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }} rounded-lg group transition-colors">
                        <i data-lucide="layout-dashboard"
                            class="w-5 h-5 lg:mr-3 shrink-0 group-hover:text-blue-600"></i>
                        <span class="font-medium">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('cliente.chambitas-cercanas') }}"
                        class="flex items-center px-3 py-2.5 {{ request()->routeIs(['cliente.chambitas-cercanas', 'cliente.chambeador-perfil', 'cliente.crear-propuesta']) ? 'bg-blue-50 text-blue-600' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }} rounded-lg group transition-colors">
                        <i data-lucide="search" class="w-5 h-5 lg:mr-3 shrink-0 group-hover:text-blue-600"></i>
                        <span class="font-medium">Chambeadores</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('cliente.mis-solicitudes') }}"
                        class="flex items-center px-3 py-2.5 {{ request()->routeIs(['cliente.mis-solicitudes', 'cliente.solicitud.create', 'cliente.ver-oferta']) ? 'bg-blue-50 text-blue-600' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }} rounded-lg group transition-colors">
                        <i data-lucide="briefcase" class="w-5 h-5 lg:mr-3 shrink-0 group-hover:text-blue-600"></i>
                        <span class="font-medium">Mis Solicitudes</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('cliente.chat.index') }}"
                        class="flex items-center px-3 py-2.5 {{ request()->routeIs('cliente.chat.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }} rounded-lg group transition-colors">
                        <i data-lucide="message-square" class="w-5 h-5 lg:mr-3 shrink-0 group-hover:text-blue-600"></i>
                        <span class="font-medium">Mensajes</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('cliente.miperfil') }}"
                        class="flex items-center px-3 py-2.5 {{ request()->routeIs(['cliente.miperfil', 'cliente.editar-perfil']) ? 'bg-blue-50 text-blue-600' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }} rounded-lg group transition-colors">
                        <i data-lucide="user-circle" class="w-5 h-5 lg:mr-3 shrink-0 group-hover:text-blue-600"></i>
                        <span class="font-medium">Mi Perfil</span>
                    </a>
                </li>
            </ul>
        </nav>



        <!-- User Footer -->
        <div class="p-4 border-t border-gray-100 pb-safe space-y-2">

            <a href="#" onclick="showLogoutModal(); return false;"
                class="flex items-center gap-3 hover:opacity-80 transition-opacity">
                <div class="w-9 h-9 rounded-full bg-gray-200 flex items-center justify-center shrink-0">
                    <span
                        class="font-bold text-gray-600 text-xs">{{ auth()->check() ? strtoupper(substr(auth()->user()->nombre_completo, 0, 2)) : 'JP' }}</span>
                </div>
                <div class="hidden lg:block overflow-hidden">
                    <p class="text-sm font-medium text-gray-900 truncate">
                        {{ auth()->check() ? auth()->user()->nombre_completo : 'Juan Pérez' }}</p>
                    <p class="text-xs text-gray-500 truncate">Cerrar Sesión</p>
                </div>
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
                <input type="hidden" name="redirect_to" value="{{ route('welcome') }}">
            </form>
        </div>
    </aside>

    <!-- Modal Logout -->
    <div id="logout-modal" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity"></div>
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="relative bg-white rounded-3xl shadow-2xl max-w-sm w-full p-8 transform transition-all scale-95 opacity-0 duration-300"
                id="logout-modal-content">
                <div
                    class="w-20 h-20 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="log-out" class="w-10 h-10"></i>
                </div>
                <h3 class="text-2xl font-black text-center text-gray-900 mb-2">¿Cerrar Sesión?</h3>
                <p class="text-gray-500 text-center mb-8 font-medium">Estas saliendo de tu cuenta, ¿Quieres continuar?
                </p>
                <div class="flex flex-col gap-3">
                    <button onclick="confirmLogout()"
                        class="w-full py-4 bg-red-600 hover:bg-red-700 text-white font-bold rounded-2xl shadow-lg transition transform active:scale-95">
                        Sí, salir ahora
                    </button>
                    <button onclick="hideLogoutModal()"
                        class="w-full py-4 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-2xl transition active:scale-95">
                        No, cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col overflow-hidden relative">
        <!-- Topbar -->
        <header
            class="h-16 box-content pt-safe bg-blue-600 border-b border-blue-700 flex items-center justify-between px-4 md:px-8 z-10 w-full shadow-md">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()"
                    class="lg:hidden p-2 text-white hover:bg-white/10 rounded-lg mr-2 z-50">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
                <h2 class="text-lg font-bold text-white hidden sm:block">
                    @yield('header-title', '¡Hola, Cliente! 👋')</h2>
            </div>

            <div class="flex items-center gap-3 md:gap-6">
                <a href="{{ route('welcome') }}"
                    class="text-sm font-medium text-blue-100 hover:text-white hidden md:block">Inicio</a>

                <button class="p-2 text-blue-100 hover:text-white hover:bg-white/10 rounded-full transition relative">
                    <i data-lucide="bell" class="w-5 h-5"></i>
                </button>
            </div>
        </header>

        <!-- Content -->
        <div class="flex-1 overflow-y-auto p-4 md:p-8 pb-safe">
            {{-- Global Flash Messages --}}
            @if(session('success'))
                <div id="global-success-alert"
                    class="mb-4 bg-green-50 border border-green-200 rounded-xl overflow-hidden shadow-sm relative transition-all duration-300">
                    <div class="p-4 flex items-start gap-3">
                        <i data-lucide="check-circle" class="w-5 h-5 text-green-500 shrink-0 mt-0.5"></i>
                        <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                    </div>
                    <!-- Línea de progreso -->
                    <div class="h-1 bg-green-200 w-full absolute bottom-0 left-0">
                        <div class="h-full bg-green-500 transition-all ease-linear"
                            style="width: 100%; transition-duration: 3000ms" id="alert-progress-bar"></div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const alert = document.getElementById('global-success-alert');
                        const bar = document.getElementById('alert-progress-bar');
                        if (alert && bar) {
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
                <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-lg shadow-sm flex items-start gap-3">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-red-500 shrink-0 mt-0.5"></i>
                    <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                </div>
            @endif

            @yield('content')
        </div>
    </main>



    <script>
        // Funciones para el Modal de Logout
        function showLogoutModal() {
            const modal = document.getElementById('logout-modal');
            const content = document.getElementById('logout-modal-content');
            modal.classList.remove('hidden');
            // Forzar reflow para la animación
            setTimeout(() => {
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function hideLogoutModal() {
            const modal = document.getElementById('logout-modal');
            const content = document.getElementById('logout-modal-content');
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
            
            // Si fue llamado por popstate, restauramos el history state para permitir re-intercepción
            history.pushState(null, null, location.href);
        }

        function confirmLogout() {
            document.getElementById('logout-form').submit();
        }

        lucide.createIcons();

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

        // Intercepción del botón Atrás
        history.pushState(null, null, location.href);
        window.addEventListener('popstate', function(event) {
            showLogoutModal();
        });
    </script>
</body>

</html>