@extends('layouts.cliente')

@section('title', 'Dashboard - Chambitas')

@section('header-title', 'Dashboard')

@section('content')
    <div class="space-y-6 pb-24 md:pb-12">

        <!-- Welcome Banner -->
        <div
            class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-3xl p-8 md:p-12 text-white shadow-xl relative overflow-hidden dark:from-blue-900 dark:to-slate-950">
            <!-- Decorative Circles -->
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-40 h-40 rounded-full bg-black/10 blur-2xl"></div>

            <div class="relative z-10 max-w-2xl">
                <span
                    class="inline-block py-1 px-3 rounded-full bg-blue-500/50 text-xs font-bold tracking-wider mb-4 border border-blue-400/30 dark:bg-blue-800/50 dark:border-blue-700/50">
                    PANEL DE CLIENTE
                </span>
                <h1 class="text-3xl md:text-5xl font-black mb-4 tracking-tight">
                    ¡Bienvenido a Chambitas!
                </h1>
                <p class="text-blue-100 text-lg md:text-xl font-medium leading-relaxed mb-8 dark:text-blue-300">
                    Aquí podrás gestionar todas tus solicitudes, encontrar a los mejores profesionales y solucionar tus
                    problemas del hogar rápidamente.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('cliente.solicitud.create') }}"
                        class="px-6 py-3 bg-yellow-400 hover:bg-yellow-300 text-blue-900 font-bold rounded-xl shadow-lg transition transform hover:-translate-y-1 flex items-center gap-2 dark:bg-amber-500 dark:hover:bg-amber-400 dark:text-slate-900">
                        <i data-lucide="plus-circle" class="w-5 h-5"></i>
                        Publicar Solicitud
                    </a>
                    <a href="{{ route('cliente.chambitas-cercanas') }}"
                        class="px-6 py-3 bg-white/10 hover:bg-white/20 text-white font-bold rounded-xl backdrop-blur-sm transition flex items-center gap-2 dark:hover:bg-white/20">
                        <i data-lucide="search" class="w-5 h-5"></i>
                        Buscar Profesionales
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Stats / Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Card 1 -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition cursor-pointer dark:bg-slate-800 dark:border-slate-700"
                 onclick="window.location='{{ route('cliente.mis-solicitudes') }}'">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 dark:bg-blue-900/30 dark:text-blue-400">
                        <i data-lucide="briefcase" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium dark:text-slate-400">Solicitudes Activas</p>
                        <h3 class="text-2xl font-black text-gray-900 dark:text-white" id="metric-solicitudes">{{ $solicitudesActivas }}</h3>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-blue-600 hover:underline flex items-center gap-1 dark:text-blue-400">
                        Ver mis solicitudes <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </span>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition cursor-pointer dark:bg-slate-800 dark:border-slate-700"
                 onclick="window.location='{{ route('cliente.chat.index') }}'">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center text-green-600 dark:bg-emerald-900/30 dark:text-emerald-400">
                        <i data-lucide="message-square" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium dark:text-slate-400">Mensajes Nuevos</p>
                        <h3 class="text-2xl font-black text-gray-900 dark:text-white" id="metric-mensajes">{{ $mensajesNuevos }}</h3>
                    </div>
                </div>
                <div id="latest-msg-snippet" class="mb-3">
                    @if($ultimoMensaje)
                        <p class="text-xs text-gray-500 truncate dark:text-slate-400">
                            <span class="font-bold text-gray-700 dark:text-slate-300">{{ $ultimoMensaje->remitente->nombre_completo }}:</span> 
                            "{{ Str::limit($ultimoMensaje->cuerpo_mensaje, 40, '...') }}"
                        </p>
                    @endif
                </div>
                <span class="text-sm font-bold text-green-600 hover:underline flex items-center gap-1 dark:text-emerald-400">
                    Ir a mensajes <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </span>
            </div>
        </div>

        <!-- Recent Activity Section -->
        <div class="flex items-center justify-between mt-8 mb-4">
            <h3 class="text-lg font-bold text-gray-800 dark:text-white">Resumen de Cuenta</h3>
        </div>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden dark:bg-slate-800 dark:border-slate-700">
            <div class="p-8 text-center space-y-4">
                <div class="w-16 h-16 bg-blue-50 text-blue-500 rounded-full flex items-center justify-center mx-auto dark:bg-blue-900/30 dark:text-blue-400">
                    <i data-lucide="check-circle" class="w-8 h-8"></i>
                </div>
                <h4 class="text-gray-900 font-bold text-lg dark:text-white">Tu cuenta está al día</h4>
                <p class="text-gray-500 max-w-xs mx-auto text-sm dark:text-slate-400">Utiliza las tarjetas superiores para gestionar tus solicitudes y leer tus mensajes más recientes.</p>
            </div>
        </div>

        @push('scripts')
        <script>
            let currentMsgId = {{ $ultimoMensaje ? $ultimoMensaje->id_mensaje : 0 }};
            
            function updateDashboard() {
                fetch('{{ route('cliente.dashboard.updates') }}')
                    .then(response => response.json())
                    .then(data => {
                        // Actualizar métrica de solicitudes
                        const metricSolicitudes = document.getElementById('metric-solicitudes');
                        if (metricSolicitudes) {
                            metricSolicitudes.textContent = data.solicitudesActivas;
                        }

                        // Actualizar métrica de mensajes
                        const metricMensajes = document.getElementById('metric-mensajes');
                        if (metricMensajes) {
                            metricMensajes.textContent = data.mensajesNuevos;
                        }

                        // Actualizar snippet del último mensaje
                        const snippetContainer = document.getElementById('latest-msg-snippet');
                        if (data.ultimoMensaje && snippetContainer) {
                            if (data.ultimoMensaje.id !== currentMsgId) {
                                snippetContainer.parentElement.classList.add('animate-pulse');
                                setTimeout(() => snippetContainer.parentElement.classList.remove('animate-pulse'), 2000);
                                currentMsgId = data.ultimoMensaje.id;
                            }

                            snippetContainer.innerHTML = `
                                <p class="text-xs text-gray-500 truncate dark:text-slate-400">
                                    <span class="font-bold text-gray-700 dark:text-slate-300">${data.ultimoMensaje.nombre}:</span> 
                                    "${data.ultimoMensaje.cuerpo}"
                                </p>
                            `;
                        } else if (!data.ultimoMensaje && snippetContainer) {
                            // If there are no messages, clear the snippet
                            snippetContainer.innerHTML = '';
                        }
                    })
                    .catch(error => console.error('Error fetching dashboard updates:', error));
            }

            setInterval(updateDashboard, 8000);
        </script>
        @endpush

    </div>
@endsection