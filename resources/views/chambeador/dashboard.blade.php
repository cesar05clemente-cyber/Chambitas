@extends('layouts.chambeador')

@section('title', 'Dashboard')

@section('header-title', '¡Hola, ' . Auth::user()->nombre_completo . '! ')

@section('content')
    <div class="max-w-7xl mx-auto space-y-6">

        {{-- ✅ AGREGADO: Alerta de propuestas aceptadas pendientes de iniciar --}}
        @if($propuestasAceptadas->count() > 0)
            <div
                class="bg-green-50 border border-green-200 rounded-xl p-4 space-y-2 dark:bg-green-900/20 dark:border-green-800">
                <p class="text-green-800 font-black text-sm flex items-center gap-2 dark:text-green-400">
                    <i data-lucide="bell-ring" class="w-4 h-4"></i>
                    ¡{{ $propuestasAceptadas->count() == 1 ? 'Tienes una propuesta aceptada' : 'Tienes ' . $propuestasAceptadas->count() . ' propuestas aceptadas' }}!
                    Ya puedes iniciar el trabajo.
                </p>
                @foreach($propuestasAceptadas as $pa)
                    <div
                        class="flex items-center justify-between bg-white border border-green-100 rounded-lg px-4 py-2 dark:bg-slate-800 dark:border-green-900/50">
                        <div>
                            <p class="text-sm font-bold text-gray-800 dark:text-gray-100">{{ $pa->solicitud->titulo_problema }}</p>
                            <p class="text-xs text-gray-500 dark:text-slate-400">Cliente:
                                {{ $pa->solicitud->cliente->nombre_completo }}</p>
                        </div>
                        @php
                            $canal = \App\Models\CanalChat::where('id_solicitud', $pa->solicitud->id_solicitud)
                                ->where('id_tecnico_usuario', Auth::id())
                                ->first();
                        @endphp
                        @if($canal)
                            <a href="{{ route('chambeador.chat.show', $canal->id_canal) }}"
                                class="bg-green-600 hover:bg-green-700 text-white text-xs font-bold px-3 py-1.5 rounded-lg transition dark:bg-green-600 dark:hover:bg-green-500">
                                Ir al Chat →
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Metrics Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Ganancias -->
            <div
                class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center gap-4 dark:bg-slate-800 dark:border-slate-700">
                <div class="p-3 bg-green-50 text-green-600 rounded-lg dark:bg-green-900/30 dark:text-green-400">
                    <i data-lucide="dollar-sign" class="w-8 h-8"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-medium dark:text-slate-400">Ganancias este Mes</p>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white" id="metric-ganancias">
                        ${{ number_format($gananciasMes, 2) }} MXN</h3>
                    <p class="text-xs text-green-600 font-medium flex items-center mt-1 dark:text-green-400">
                        <i data-lucide="award" class="w-3 h-3 mr-1"></i> Ingresos reales
                    </p>
                </div>
            </div>

            <!-- Trabajos Completados -->
            <div
                class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center gap-4 dark:bg-slate-800 dark:border-slate-700">
                <div class="p-3 bg-blue-50 text-blue-600 rounded-lg dark:bg-blue-900/30 dark:text-blue-400">
                    <i data-lucide="check-circle-2" class="w-8 h-8"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-medium dark:text-slate-400">Chambitas Completadas</p>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white" id="metric-completadas">
                        {{ $chambitasCompletadas }}</h3>
                    <p class="text-xs text-blue-600 font-medium mt-1 dark:text-blue-400">Nivel Experto</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6">

            <!-- Recent Activity Column (Larger) -->
            <div class="space-y-6">
                <!-- Section Title -->
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-gray-800 text-lg dark:text-white">Actividad Reciente</h3>
                </div>

                <!-- Activity Table -->
                <div
                    class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden dark:bg-slate-800 dark:border-slate-700">
                    <table class="w-full text-sm text-left text-gray-600 dark:text-slate-300">
                        <tbody class="divide-y divide-gray-50 dark:divide-slate-700/50">
                            <!-- Item de Mensaje (Real o Vacío) -->
                            <tr class="hover:bg-gray-50 transition cursor-pointer dark:hover:bg-slate-700/50"
                                onclick="window.location='{{ route('chambeador.chat.index') }}'">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="p-2 bg-green-50 text-green-600 rounded-lg dark:bg-green-900/30 dark:text-green-400">
                                            <i data-lucide="message-circle" class="w-4 h-4"></i>
                                        </div>
                                        <div id="msg-container">
                                            <p class="text-gray-900 font-medium font-bold dark:text-white">Mensajes Nuevos
                                                (<span id="metric-mensajes">{{ $mensajesNuevos }}</span>)</p>
                                            <div id="msg-content-wrapper">
                                                @if($ultimoMensaje)
                                                    <p class="text-xs text-gray-500 dark:text-slate-400">
                                                        <span class="font-bold text-gray-700 dark:text-gray-300"
                                                            id="msg-sender">{{ $ultimoMensaje->remitente->nombre_completo }}:</span>
                                                        <span
                                                            id="msg-body">"{{ Str::limit($ultimoMensaje->cuerpo_mensaje, 50, '...') }}"</span>
                                                    </p>
                                                @else
                                                    <p class="text-xs text-gray-500 italic dark:text-slate-500" id="msg-body">
                                                        Sin mensajes nuevos</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="text-xs text-gray-400 dark:text-slate-500" id="msg-time">
                                        {{ $ultimoMensaje ? $ultimoMensaje->timestamp_envio->diffForHumans() : '—' }}
                                    </span>
                                </td>
                            </tr>

                            @push('scripts')
                                <script>
                                    let currentMsgId = {{ $ultimoMensaje ? $ultimoMensaje->id_mensaje : 0 }};
                                    let currentCompletedId = {{ $ultimoTrabajoCompletado ? $ultimoTrabajoCompletado->id_solicitud : 0 }};

                                    function updateDashboard() {
                                        fetch('{{ route('chambeador.dashboard.updates') }}')
                                            .then(response => response.json())
                                            .then(data => {
                                                // Actualizar contador de chambitas completadas
                                                const metricCompletadas = document.getElementById('metric-completadas');
                                                if (metricCompletadas) {
                                                    metricCompletadas.textContent = data.chambitasCompletadas;
                                                }

                                                // Actualizar contador de mensajes nuevos
                                                const metricMensajes = document.getElementById('metric-mensajes');
                                                if (metricMensajes) {
                                                    metricMensajes.textContent = data.mensajesNuevos;
                                                }

                                                // Actualizar ganancias reales
                                                const metricGanancias = document.getElementById('metric-ganancias');
                                                if (metricGanancias) {
                                                    metricGanancias.textContent = '$' + data.gananciasMes + ' MXN';
                                                }

                                                // Actualizar mensaje
                                                if (data.ultimoMensaje) {
                                                    const msgBody = document.getElementById('msg-body');
                                                    const msgSender = document.getElementById('msg-sender');
                                                    const msgTime = document.getElementById('msg-time');
                                                    const msgWrapper = document.getElementById('msg-content-wrapper');

                                                    if (data.ultimoMensaje.id !== currentMsgId) {
                                                        // Animación simple de destello si hay mensaje nuevo
                                                        msgWrapper.classList.add('animate-pulse');
                                                        setTimeout(() => msgWrapper.classList.remove('animate-pulse'), 2000);
                                                        currentMsgId = data.ultimoMensaje.id;
                                                    }

                                                    if (msgSender) {
                                                        msgSender.textContent = data.ultimoMensaje.nombre + ':';
                                                    } else {
                                                        // Si antes decía "Sin mensajes", reconstruimos el HTML
                                                        msgWrapper.innerHTML = `
                                                                <p class="text-xs text-gray-500 dark:text-slate-400">
                                                                    <span class="font-bold text-gray-700 dark:text-gray-300" id="msg-sender">${data.ultimoMensaje.nombre}:</span> 
                                                                    <span id="msg-body">"${data.ultimoMensaje.cuerpo}"</span>
                                                                </p>
                                                            `;
                                                    }

                                                    document.getElementById('msg-body').textContent = `"${data.ultimoMensaje.cuerpo}"`;
                                                    msgTime.textContent = data.ultimoMensaje.tiempo;
                                                }

                                                // Actualizar último trabajo completado
                                                if (data.ultimoTrabajoCompletado) {
                                                    const completedTitle = document.getElementById('completed-work-title');
                                                    const completedClient = document.getElementById('completed-work-client');
                                                    const completedTime = document.getElementById('completed-work-time');
                                                    const completedWrapper = document.getElementById('completed-work-content');

                                                    if (data.ultimoTrabajoCompletado.id !== currentCompletedId) {
                                                        completedWrapper.parentElement.classList.add('animate-pulse');
                                                        setTimeout(() => completedWrapper.parentElement.classList.remove('animate-pulse'), 2000);
                                                        currentCompletedId = data.ultimoTrabajoCompletado.id;
                                                    }

                                                    if (completedClient) {
                                                        completedTitle.textContent = data.ultimoTrabajoCompletado.titulo;
                                                        completedClient.textContent = data.ultimoTrabajoCompletado.cliente;
                                                    } else {
                                                        completedWrapper.innerHTML = `
                                                                <p class="text-xs text-gray-500 dark:text-slate-400">
                                                                    <span id="completed-work-title">${data.ultimoTrabajoCompletado.titulo}</span> - 
                                                                    <span id="completed-work-client">${data.ultimoTrabajoCompletado.cliente}</span>
                                                                </p>
                                                            `;
                                                    }

                                                    completedTime.textContent = data.ultimoTrabajoCompletado.tiempo;
                                                }
                                            })
                                            .catch(error => console.error('Error fetching dashboard updates:', error));
                                    }

                                    // Polling cada 8 segundos
                                    setInterval(updateDashboard, 8000);
                                </script>
                            @endpush

                            <!-- Item de Propuesta (Real o Vacía) -->
                            <tr class="hover:bg-gray-50 transition cursor-pointer dark:hover:bg-slate-700/50"
                                onclick="window.location='{{ route('chambeador.mis-trabajos') }}'">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="p-2 bg-blue-50 text-blue-600 rounded-lg dark:bg-blue-900/30 dark:text-blue-400">
                                            <i data-lucide="send" class="w-4 h-4"></i>
                                        </div>
                                        <div>
                                            <p class="text-gray-900 font-medium dark:text-white">Propuesta Enviada</p>
                                            @if($ultimaPropuesta)
                                                <p class="text-xs text-gray-500 dark:text-slate-400">
                                                    {{ $ultimaPropuesta->solicitud->titulo_problema }} -
                                                    {{ $ultimaPropuesta->solicitud->cliente->nombre_completo ?: 'Cliente' }}
                                                </p>
                                            @else
                                                <p class="text-xs text-gray-500 italic dark:text-slate-500">Sin propuestas
                                                    enviadas</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="text-xs text-gray-400 dark:text-slate-500">—</span>
                                </td>
                            </tr>

                            <!-- Item de Trabajo Completado (Real o Vacío) -->
                            <tr class="hover:bg-gray-50 transition cursor-pointer dark:hover:bg-slate-700/50"
                                onclick="window.location='{{ route('chambeador.mis-trabajos') }}'">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="p-2 bg-purple-50 text-purple-600 rounded-lg dark:bg-purple-900/30 dark:text-purple-400">
                                            <i data-lucide="briefcase" class="w-4 h-4"></i>
                                        </div>
                                        <div id="completed-work-container">
                                            <p class="text-gray-900 font-medium dark:text-white">Trabajo Completado</p>
                                            <div id="completed-work-content">
                                                @if($ultimoTrabajoCompletado)
                                                    <p class="text-xs text-gray-500 dark:text-slate-400">
                                                        <span
                                                            id="completed-work-title">{{ $ultimoTrabajoCompletado->titulo_problema }}</span>
                                                        -
                                                        <span
                                                            id="completed-work-client">{{ $ultimoTrabajoCompletado->cliente->nombre_completo }}</span>
                                                    </p>
                                                @else
                                                    <p class="text-xs text-gray-500 italic dark:text-slate-500"
                                                        id="completed-work-title">Sin trabajos completados</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="text-xs text-gray-400 dark:text-slate-500" id="completed-work-time">
                                        {{ $ultimoTrabajoCompletado ? $ultimoTrabajoCompletado->fecha_creacion->diffForHumans() : '—' }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>
@endsection