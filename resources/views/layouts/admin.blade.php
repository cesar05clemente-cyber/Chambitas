<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'Admin Panel') - Chambitas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .toggle-checkbox:checked {
            right: 0;
            border-color: #3B82F6;
        }

        .toggle-checkbox:checked+.toggle-label {
            background-color: #3B82F6;
        }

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

<body class="bg-gray-100 flex h-screen overflow-hidden">

    {{-- ✅ Calculamos los badges una sola vez para todo el layout --}}
    @php
        $badgeVerificaciones = 0;
        $badgeApelaciones    = 0;
        $badgeReportes       = 0;

        try {
            $badgeVerificaciones = \Illuminate\Support\Facades\DB::table('validacion_identidad_kyc')
                ->where('id_estatus_validacion', 1)
                ->count();
        } catch (\Exception $e) {}

        try {
            $badgeApelaciones = \App\Models\LogBloqueoUsuario::where('estado_apelacion', 'pendiente')->count();
        } catch (\Exception $e) {}

        try {
            $badgeReportes = \App\Models\ReporteUsuario::where('estado', 'pendiente')->count();
        } catch (\Exception $e) {}
    @endphp

    <!-- Mobile Sidebar Overlay -->
    <div id="sidebar-overlay" onclick="toggleSidebar()"
        class="fixed inset-0 bg-black/50 z-20 hidden transition-opacity opacity-0 md:hidden"></div>

    <!-- Sidebar -->
    <aside id="sidebar"
        class="w-64 bg-slate-900 text-white flex flex-col shadow-2xl z-30 fixed inset-y-0 left-0 transform -translate-x-full transition-transform duration-300 md:relative md:translate-x-0">

        <!-- Brand -->
        <div class="h-16 box-content pt-safe flex items-center px-6 border-b border-slate-800 bg-slate-950 justify-between">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-yellow-500 rounded-lg flex items-center justify-center mr-3 font-black text-slate-900">
                    A
                </div>
                <span class="text-lg font-bold tracking-wide">Admin Panel</span>
            </div>
            <button onclick="toggleSidebar()" class="md:hidden text-slate-400 hover:text-white">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>

        <!-- Nav -->
        <nav class="flex-1 overflow-y-auto py-4">
            <ul class="space-y-1">

                <li>
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center px-6 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white border-l-4 border-yellow-400' : 'text-slate-400 hover:bg-slate-800 hover:text-white transition-colors' }}">
                        <i data-lucide="layout-dashboard" class="w-5 h-5 mr-3"></i>
                        <span class="font-medium">Dashboard</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.users') }}"
                        class="flex items-center px-6 py-3 {{ request()->routeIs('admin.users') ? 'bg-blue-600 text-white border-l-4 border-yellow-400' : 'text-slate-400 hover:bg-slate-800 hover:text-white transition-colors' }}">
                        <i data-lucide="users" class="w-5 h-5 mr-3"></i>
                        <span class="font-medium">Usuarios</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.verifications') }}"
                        class="flex items-center px-6 py-3 {{ request()->routeIs('admin.verifications') ? 'bg-blue-600 text-white border-l-4 border-yellow-400' : 'text-slate-400 hover:bg-slate-800 hover:text-white transition-colors' }}">
                        <i data-lucide="file-check" class="w-5 h-5 mr-3"></i>
                        <span class="font-medium">Verificaciones</span>
                        {{-- ✅ Badge dinámico real --}}
                        @if($badgeVerificaciones > 0 && !request()->routeIs('admin.verifications'))
                            <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                                {{ $badgeVerificaciones }}
                            </span>
                        @endif
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.jobs') }}"
                        class="flex items-center px-6 py-3 {{ request()->routeIs('admin.jobs') || request()->routeIs('admin.jobs.show') ? 'bg-blue-600 text-white border-l-4 border-yellow-400' : 'text-slate-400 hover:bg-slate-800 hover:text-white transition-colors' }}">
                        <i data-lucide="briefcase" class="w-5 h-5 mr-3"></i>
                        <span class="font-medium">Chambitas</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.appeals') }}"
                        class="flex items-center px-6 py-3 {{ request()->routeIs('admin.appeals') ? 'bg-blue-600 text-white border-l-4 border-yellow-400' : 'text-slate-400 hover:bg-slate-800 hover:text-white transition-colors' }}">
                        <i data-lucide="message-square-warning" class="w-5 h-5 mr-3"></i>
                        <span class="font-medium">Apelaciones</span>
                        {{-- ✅ Badge dinámico real --}}
                        @if($badgeApelaciones > 0 && !request()->routeIs('admin.appeals'))
                            <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                                {{ $badgeApelaciones }}
                            </span>
                        @endif
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.reportes') }}"
                        class="flex items-center px-6 py-3 {{ request()->routeIs('admin.reportes') ? 'bg-blue-600 text-white border-l-4 border-yellow-400' : 'text-slate-400 hover:bg-slate-800 hover:text-white transition-colors' }}">
                        <i data-lucide="flag" class="w-5 h-5 mr-3"></i>
                        <span class="font-medium">Reportes</span>
                        {{-- ✅ Badge dinámico real --}}
                        @if($badgeReportes > 0 && !request()->routeIs('admin.reportes'))
                            <span class="ml-auto bg-orange-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                                {{ $badgeReportes }}
                            </span>
                        @endif
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.settings') }}"
                        class="flex items-center px-6 py-3 {{ request()->routeIs('admin.settings') ? 'bg-blue-600 text-white border-l-4 border-yellow-400' : 'text-slate-400 hover:bg-slate-800 hover:text-white transition-colors' }}">
                        <i data-lucide="settings" class="w-5 h-5 mr-3"></i>
                        <span class="font-medium">Configuración</span>
                    </a>
                </li>

            </ul>
        </nav>

        <!-- User Profile (Bottom) -->
        <div class="p-4 border-t border-slate-800 bg-slate-950 pb-safe">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-slate-700 flex items-center justify-center">
                    <i data-lucide="user" class="text-slate-300"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium">Administrador</p>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <input type="hidden" name="redirect_to" value="{{ route('welcome') }}">
                        <button type="submit" class="text-xs text-slate-500 hover:text-white transition-colors">
                            Cerrar Sesión
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col overflow-hidden relative">

        <!-- Topbar -->
        <header class="h-16 box-content pt-safe bg-white shadow-sm flex items-center justify-between px-4 md:px-8 z-10">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="md:hidden p-2 text-gray-600 hover:bg-gray-100 rounded-lg">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
                <h2 class="text-xl font-bold text-gray-800">@yield('header-title', 'Dashboard')</h2>
            </div>
            <div class="flex items-center gap-4">
                @yield('header-actions')
            </div>
        </header>

        <!-- Content -->
        <div class="flex-1 overflow-y-auto p-4 md:p-8 pb-safe">
            @yield('content')
        </div>

    </main>

    <script>
        lucide.createIcons();

        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');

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
            const swipeThreshold = 50;
            const edgeThreshold  = 50;

            if (touchEndX - touchStartX > swipeThreshold) {
                if (touchStartX < edgeThreshold && sidebar.classList.contains('-translate-x-full')) {
                    openSidebar();
                }
            }

            if (touchStartX - touchEndX > swipeThreshold) {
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
            overlay.classList.remove('hidden');
            setTimeout(() => overlay.classList.remove('opacity-0'), 10);
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('opacity-0');
            setTimeout(() => overlay.classList.add('hidden'), 300);
        }
    </script>
    @stack('scripts')
</body>

</html>