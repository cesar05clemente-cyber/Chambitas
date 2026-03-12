@extends('layouts.cliente')

@section('title', 'Dashboard - Chambitas')

@section('header-title', 'Dashboard')

@section('content')
    <div class="space-y-6">

        <!-- Welcome Banner -->
        <div
            class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-3xl p-8 md:p-12 text-white shadow-xl relative overflow-hidden">
            <!-- Decorative Circles -->
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-40 h-40 rounded-full bg-black/10 blur-2xl"></div>

            <div class="relative z-10 max-w-2xl">
                <span
                    class="inline-block py-1 px-3 rounded-full bg-blue-500/50 text-xs font-bold tracking-wider mb-4 border border-blue-400/30">
                    PANEL DE CLIENTE
                </span>
                <h1 class="text-3xl md:text-5xl font-black mb-4 tracking-tight">
                    ¡Bienvenido a Chambitas!
                </h1>
                <p class="text-blue-100 text-lg md:text-xl font-medium leading-relaxed mb-8">
                    Aquí podrás gestionar todas tus solicitudes, encontrar a los mejores profesionales y solucionar tus
                    problemas del hogar rápidamente.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('cliente.solicitud.create') }}"
                        class="px-6 py-3 bg-yellow-400 hover:bg-yellow-300 text-blue-900 font-bold rounded-xl shadow-lg transition transform hover:-translate-y-1 flex items-center gap-2">
                        <i data-lucide="plus-circle" class="w-5 h-5"></i>
                        Publicar Solicitud
                    </a>
                    <a href="{{ route('cliente.chambitas-cercanas') }}"
                        class="px-6 py-3 bg-white/10 hover:bg-white/20 text-white font-bold rounded-xl backdrop-blur-sm transition flex items-center gap-2">
                        <i data-lucide="search" class="w-5 h-5"></i>
                        Buscar Profesionales
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Stats / Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Card 1 -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                        <i data-lucide="briefcase" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Solicitudes Activas</p>
                        <h3 class="text-2xl font-black text-gray-900" id="metric-solicitudes">{{ $solicitudesActivas }}</h3>
                    </div>
                </div>
                <a href="{{ route('cliente.mis-solicitudes') }}"
                    class="text-sm font-bold text-blue-600 hover:underline flex items-center gap-1">
                    Ver mis solicitudes <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>

            <!-- Card 2 -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center text-green-600">
                        <i data-lucide="message-square" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Mensajes Nuevos</p>
                        <h3 class="text-2xl font-black text-gray-900">0</h3>
                    </div>
                </div>
                <a href="{{ route('cliente.chat.index') }}"
                    class="text-sm font-bold text-green-600 hover:underline flex items-center gap-1">
                    Ir a mensajes <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>


        </div>

        <!-- Recent Activity Section -->
        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-4">Actividad Reciente</h3>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-sm text-left text-gray-600">
                <tbody class="divide-y divide-gray-50">
                    <!-- Item de Mensaje -->
                    <tr class="hover:bg-gray-50 transition cursor-pointer"
                        onclick="window.location='{{ route('cliente.chat.index') }}'">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-green-50 text-green-600 rounded-lg">
                                    <i data-lucide="message-square" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <p class="text-gray-900 font-medium">Nuevo Mensaje</p>
                                    <div id="msg-content-wrapper">
                                        @if($ultimoMensaje)
                                            <p class="text-xs text-gray-500">
                                                <span class="font-bold text-gray-700" id="msg-sender">{{ $ultimoMensaje->remitente->nombre_completo }}:</span> 
                                                <span id="msg-body">"{{ Str::limit($ultimoMensaje->cuerpo_mensaje, 50, '...') }}"</span>
                                            </p>
                                        @else
                                            <p class="text-xs text-gray-500 italic" id="msg-body">Sin mensajes nuevos</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <span class="text-xs text-gray-400" id="msg-time">
                                {{ $ultimoMensaje ? $ultimoMensaje->timestamp_envio->diffForHumans() : '—' }}
                            </span>
                        </td>
                    </tr>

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

                                    // Actualizar mensaje
                                    if (data.ultimoMensaje) {
                                        const msgBody = document.getElementById('msg-body');
                                        const msgSender = document.getElementById('msg-sender');
                                        const msgTime = document.getElementById('msg-time');
                                        const msgWrapper = document.getElementById('msg-content-wrapper');

                                        if (data.ultimoMensaje.id !== currentMsgId) {
                                            msgWrapper.classList.add('animate-pulse');
                                            setTimeout(() => msgWrapper.classList.remove('animate-pulse'), 2000);
                                            currentMsgId = data.ultimoMensaje.id;
                                        }

                                        if (msgSender) {
                                            msgSender.textContent = data.ultimoMensaje.nombre + ':';
                                        } else {
                                            msgWrapper.innerHTML = `
                                                <p class="text-xs text-gray-500">
                                                    <span class="font-bold text-gray-700" id="msg-sender">${data.ultimoMensaje.nombre}:</span> 
                                                    <span id="msg-body">"${data.ultimoMensaje.cuerpo}"</span>
                                                </p>
                                            `;
                                        }
                                        
                                        document.getElementById('msg-body').textContent = `"${data.ultimoMensaje.cuerpo}"`;
                                        msgTime.textContent = data.ultimoMensaje.tiempo;
                                    }
                                })
                                .catch(error => console.error('Error fetching dashboard updates:', error));
                        }

                        setInterval(updateDashboard, 8000);
                    </script>
                    @endpush

                    <!-- Item de Solicitud -->
                    <tr class="hover:bg-gray-50 transition cursor-pointer"
                        onclick="window.location='{{ route('cliente.mis-solicitudes') }}'">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                                    <i data-lucide="briefcase" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <p class="text-gray-900 font-medium">Mis Solicitudes</p>
                                    <p class="text-xs text-gray-500">Gestiona tus chambitas publicadas</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <span class="text-xs text-gray-400">Ver todo</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
@endsection