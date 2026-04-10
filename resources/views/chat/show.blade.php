@extends(request()->is('chambeador*') ? 'layouts.chambeador' : 'layouts.cliente')

@section('content')
    <div class="flex flex-col h-[75vh] bg-gray-100 rounded-2xl overflow-hidden shadow-lg border border-gray-200 relative dark:bg-slate-900 dark:border-slate-700">
        {{-- Botón flotante para bajar al final (Simplificado y reposicionado) --}}
        <button id="scroll-bottom-btn" 
            class="hidden absolute bottom-20 right-6 z-50 bg-white/90 border border-gray-200 text-blue-600 rounded-full p-2 shadow-lg hover:bg-white transition-all transform active:scale-90 dark:bg-slate-800 dark:border-slate-700 dark:text-blue-400 dark:hover:bg-slate-700">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>

        <div class="bg-white shadow px-4 py-3 flex items-center justify-between z-10 dark:bg-slate-800">
            <div class="flex items-center">
                @php
                    $userId = Auth::id();
                    $prefix = request()->is('chambeador*') ? 'chambeador.chat.' : 'cliente.chat.';
                    $urlPrefix = request()->is('chambeador*') ? 'chambeador/mensajes' : 'cliente/chat';
                    $esChambeador = request()->is('chambeador*');

                    // Lógica para identificar al otro usuario (4 niveles de fallback)
                    $otroUsuario = null;

                    // Nivel 1: IDs directos en el canal
                    if ($canal->id_tecnico_usuario && $canal->id_cliente_usuario) {
                        $esCliente = $userId == $canal->id_cliente_usuario;
                        $otroUsuario = $esCliente
                            ? \App\Models\User::find($canal->id_tecnico_usuario)
                            : \App\Models\User::find($canal->id_cliente_usuario);
                    }

                    // Nivel 2: Solicitud activa/finalizada (resuelta en el controller)
                    if (!$otroUsuario && $solicitudActual) {
                        $esCliente = $userId == $solicitudActual->id_cliente_usuario;
                        $otroUsuario = $esCliente ? $solicitudActual->tecnico : $solicitudActual->cliente;
                    }

                    // Nivel 3: Solicitud vinculada directamente al canal
                    if (!$otroUsuario && $canal->solicitud) {
                        $esCliente = $userId == $canal->solicitud->id_cliente_usuario;
                        $otroUsuario = $esCliente
                            ? $canal->solicitud->tecnico
                            : $canal->solicitud->cliente;
                    }

                    // Nivel 4: Buscar al otro usuario desde los mensajes del canal
                    if (!$otroUsuario) {
                        $mensajeAjeno = $canal->mensajes
                            ->firstWhere('id_remitente_usuario', '!=', $userId);
                        $otroUsuario = $mensajeAjeno?->remitente;
                    }

                    // Determinar si el usuario actual es cliente (para lógica de calificación/rating)
                    if (!isset($esCliente)) {
                        $esCliente = !$esChambeador;
                    }

                    $estatusSolicitud = $solicitudActual?->id_estatus_solicitud;
                    $jobTitle = $solicitudActual?->titulo_problema ?? 'Chat';

                    // Verificar si el usuario ya calificó
                    $tipoEvaluador = $esChambeador ? 'chambeador' : 'cliente';
                    $yaCalifico = ($solicitudActual && $estatusSolicitud === 9)
                        ? \App\Models\ResenaValoracion::where('id_solicitud', $solicitudActual->id_solicitud)
                            ->where('tipo_evaluador', $tipoEvaluador)
                            ->exists()
                        : false;

                    // Ruta de calificación según rol
                    $rutaCalificar = ($solicitudActual && $esChambeador)
                        ? route('chambeador.calificacion.create', $solicitudActual->id_solicitud)
                        : ($solicitudActual ? route('cliente.calificacion.create', $solicitudActual->id_solicitud) : '#');

                    // Lógica para mostrar solo "Denunciar"
                    $soloDenunciar = (!$solicitudActual || $estatusSolicitud == 9);
                @endphp
                @php
                    $backUrl = route($prefix . 'index');
                    if (request()->query('from') === 'mis-trabajos' && $esChambeador) {
                        $backUrl = route('chambeador.mis-trabajos');
                    }
                @endphp
                <a href="{{ $backUrl }}" class="mr-4 text-gray-500 hover:text-gray-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>

                @php
                    $perfilRoute = $esChambeador 
                        ? route('chambeador.cliente.perfil', $otroUsuario->id_usuario) 
                        : route('cliente.chambeador-perfil', $otroUsuario->id_usuario);
                @endphp
                <a href="{{ $perfilRoute }}" class="flex items-center gap-3 hover:opacity-80 transition-opacity">
                    <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-lg shadow-sm overflow-hidden border-2 border-white ring-2 ring-blue-100">
                        @if($otroUsuario && $otroUsuario->avatar)
                            <img src="{{ $otroUsuario->avatar }}" alt="Avatar" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($otroUsuario->nombre_completo ?? '?', 0, 1)) }}
                        @endif
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-gray-800 leading-tight dark:text-gray-100">
                            {{ $otroUsuario->nombre_completo ?? 'Usuario' }}
                        </h2>
                        <div class="flex items-center gap-2">
                             @if($otroUsuario && \Illuminate\Support\Facades\Cache::has('user-is-online-' . $otroUsuario->id_usuario))
                                 <span class="text-[10px] text-green-600 font-semibold uppercase tracking-wider flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>
                                    En línea
                                 </span>
                             @else
                                 <span class="text-[10px] text-gray-400 font-semibold uppercase tracking-wider flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span>
                                    Desconectado
                                 </span>
                             @endif
                             <span class="text-gray-300 dark:text-slate-600">|</span>
                             <span class="text-[10px] text-gray-500 font-medium dark:text-slate-400">{{ $otroUsuario->email ?? '' }}</span>
                        </div>
                    </div>
                </a>
            </div>
            <div class="flex flex-col items-end">
                @if(!$esChambeador && $otroUsuario?->oficio)
                    <span
                        class="text-[10px] text-blue-600 font-extrabold uppercase tracking-tighter dark:text-blue-400">{{ $otroUsuario->oficio }}</span>
                @endif
                <span class="text-[10px] text-gray-400 font-bold uppercase dark:text-slate-500">{{ $jobTitle }}</span>
            </div>
        </div>

        {{-- Barra de acciones según rol y estatus (Solo si hay solicitud activa) --}}
        @if($solicitudActual)
            @if($estatusSolicitud == 2 && $esChambeador)
                {{-- Chambeador puede iniciar el trabajo cuando está Activa --}}
                <div class="bg-yellow-50 border-b border-yellow-200 px-4 py-2 flex items-center justify-between">
                    <span class="text-xs text-yellow-700 font-bold">⏳ Propuesta aceptada — ¿Listo para comenzar?</span>
                    <form action="{{ route('chat.iniciar-trabajo', $canal->id_canal) }}" method="POST" class="form-confirmar-accion">
                        @csrf
                        <button type="submit" data-mensaje="¿Confirmas que vas a iniciar el trabajo?"
                            class="bg-yellow-400 hover:bg-yellow-500 text-white font-bold text-xs py-1.5 px-4 rounded-lg transition">
                            🔧 Iniciar Trabajo
                        </button>
                    </form>
                </div>

            @elseif($estatusSolicitud == 3 && $esChambeador)
                {{-- Chambeador puede marcar como terminado --}}
                <div class="bg-blue-50 border-b border-blue-200 px-4 py-2 flex items-center justify-between">
                    <span class="text-xs text-blue-700 font-bold">🔧 Trabajo en proceso</span>
                    <form action="{{ route('chat.terminar-trabajo', $canal->id_canal) }}" method="POST" class="form-confirmar-accion">
                        @csrf
                        <button type="submit" data-mensaje="¿Confirmas que terminaste el trabajo?"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs py-1.5 px-4 rounded-lg transition">
                            ✅ Marcar como Terminado
                        </button>
                    </form>
                </div>

            @elseif($estatusSolicitud == 4 && !$esChambeador)
                {{-- Cliente puede confirmar cuando el chambeador lo marcó como terminado --}}
                <div class="bg-green-50 border-b border-green-200 px-4 py-2 flex items-center justify-between">
                    <span class="text-xs text-green-700 font-bold">✅ El chambeador marcó el trabajo como terminado</span>
                    <form action="{{ route('chat.confirmar-trabajo', $canal->id_canal) }}" method="POST" class="form-confirmar-accion">
                        @csrf
                        <button type="submit"
                            data-mensaje="¿Confirmas que el trabajo fue completado satisfactoriamente?"
                            class="bg-green-600 hover:bg-green-700 text-white font-bold text-xs py-1.5 px-4 rounded-lg transition">
                            🎉 Confirmar Completado
                        </button>
                    </form>
                </div>

            @elseif($estatusSolicitud == 9)
                {{-- Trabajo finalizado — mostrar badge + botón calificar si no ha calificado --}}
                @php
                    $bannerId = "banner-calificar-" . ($solicitudActual->id_solicitud ?? '0');
                @endphp
                <div id="banner-calificar"
                    class="bg-gray-50 border-b border-gray-200 px-4 py-2 hidden items-center justify-between">
                    <span class="text-xs text-gray-500 font-bold">🎉 Chambita finalizada</span>
                    <div class="flex items-center gap-2">
                        @if(!$yaCalifico)
                            <a href="{{ $rutaCalificar }}"
                                class="bg-yellow-400 hover:bg-yellow-500 text-white font-bold text-xs py-1.5 px-4 rounded-lg transition">
                                ⭐ Calificar
                            </a>
                        @else
                            <span class="text-xs text-green-600 font-bold flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Ya calificaste
                            </span>
                        @endif
                        <button onclick="dismissRatingBanner()" class="text-gray-400 hover:text-gray-600 transition-colors ml-1 p-1"
                            title="Cerrar notificación">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <script>
                    (function () {
                        const storageKey = "{{ $bannerId }}";
                        const banner = document.getElementById('banner-calificar');
                        if (!localStorage.getItem(storageKey)) {
                            banner.classList.remove('hidden');
                            banner.classList.add('flex');
                        }

                        window.dismissRatingBanner = function () {
                            localStorage.setItem(storageKey, 'true');
                            banner.remove();
                        };
                    })();
                </script>
            @endif
        @endif

        {{-- Oferta Directa (Acepción por parte del Chambeador) --}}
        @if($esChambeador && $ofertaDirecta)
            <div class="bg-blue-50 border-b border-blue-200 px-4 py-3 flex items-center justify-between">
                <div>
                    <span class="block text-xs text-blue-800 font-bold italic">🎁 ¡Tienes una oferta directa!</span>
                    <span class="block text-[10px] text-blue-600 font-medium">El cliente te ha propuesto este trabajo.
                        ¿Aceptas?</span>
                </div>
                <div class="flex items-center gap-2">
                    <form action="{{ route('chambeador.oferta.reject', $ofertaDirecta->id_propuesta) }}" method="POST" class="form-confirmar-accion">
                        @csrf
                        <button type="submit"
                            data-mensaje="¿Estás seguro que deseas rechazar este trabajo? No podrás deshacer esta acción."
                            class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold text-[10px] py-2 px-3 rounded-lg transition-all active:scale-95">
                            ✖ Rechazar
                        </button>
                    </form>
                    <form action="{{ route('chambeador.oferta.accept', $ofertaDirecta->id_propuesta) }}" method="POST" class="form-confirmar-accion">
                        @csrf
                        <button type="submit"
                            data-mensaje="¿Confirmas que aceptas este trabajo con las condiciones propuestas?"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold text-[10px] py-2 px-4 rounded-lg shadow-md shadow-blue-500/20 transition-all transform active:scale-95">
                            💎 Aceptar Oferta
                        </button>
                    </form>
                </div>
            </div>
        @endif

        <div id="messages-container" class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50 dark:bg-slate-900/50">
            <div class="flex justify-center h-full items-center">
                <span class="text-gray-400 text-sm dark:text-slate-500">Cargando historial...</span>
            </div>
        </div>

        <div class="bg-white p-3 border-t border-gray-200 z-20 dark:bg-slate-800 dark:border-slate-700">
            <form id="chat-form" class="flex flex-col gap-1">
                <div class="flex gap-2 relative">
                    @csrf
                    {{-- Botón hamburguesa --}}
                    <button type="button" onclick="openHamburgerMenu()" id="hamburger-btn"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-full p-2 w-10 h-10 flex items-center justify-center transition flex-shrink-0 dark:bg-slate-700 dark:hover:bg-slate-600 dark:text-slate-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <input type="text" id="message-input" maxlength="250"
                        class="flex-1 border border-gray-300 rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-slate-900 dark:border-slate-600 dark:text-white dark:placeholder-slate-400"
                        placeholder="Escribe un mensaje..." autocomplete="off">
                    <button type="submit" id="submit-btn"
                        class="bg-blue-600 hover:bg-blue-700 text-white rounded-full p-2 w-10 h-10 flex items-center justify-center transition disabled:opacity-50 dark:bg-blue-600 dark:hover:bg-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path
                                d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                        </svg>
                    </button>
                </div>
                <div id="char-counter" class="text-[10px] text-gray-400 px-4 text-right dark:text-slate-500">0 / 250</div>
            </form>
        </div>

        {{-- PANELES DEL MENÚ HAMBURGUESA --}}
        {{-- Overlay oscuro --}}
        <div id="menu-overlay" class="hidden absolute inset-0 bg-black/40 z-30 rounded-2xl" onclick="closeHamburgerMenu()">
        </div>

        {{-- Panel principal del menú --}}
        <div id="hamburger-panel"
            class="absolute bottom-0 left-0 right-0 bg-white rounded-t-3xl shadow-2xl z-40 transform translate-y-full transition-transform duration-300 max-h-full md:max-h-[85%] overflow-y-auto pb-6 md:pb-4 dark:bg-slate-800">

            {{-- Handle + botón cerrar --}}
            <div class="flex items-center justify-between px-6 md:px-5 pt-4 md:pt-3 pb-2">
                <h3 class="text-lg md:text-base font-black text-gray-800 dark:text-gray-100">Opciones del chat</h3>
                <button onclick="closeHamburgerMenu()"
                    class="p-3 md:p-2 hover:bg-gray-100 rounded-2xl md:rounded-xl transition text-gray-500 dark:hover:bg-slate-700 dark:text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            @if($esChambeador)
                {{-- ============ MENU PARA CHAMBEADOR ============ --}}
                <ul class="divide-y divide-gray-100 px-2 pb-4">
                    @if($soloDenunciar)
                        {{-- Opción: Denunciar (Solo esta opción aparece en estados finales o iniciales) --}}
                        <li>
                            <button onclick="openReportChatModal({{ $otroUsuario->id_usuario ?? 0 }}, '{{ addslashes($otroUsuario->nombre_completo ?? 'Usuario') }}')" 
                                class="w-full flex items-center justify-between px-4 py-4 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-xl transition text-left group">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-red-100 rounded-xl flex items-center justify-center dark:bg-red-900/40">
                                        <i data-lucide="flag" class="w-5 h-5 text-red-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-red-600">Reportar Usuario</p>
                                        <p class="text-xs text-gray-500">Denunciar comportamiento inapropiado</p>
                                    </div>
                                </div>
                                <i data-lucide="chevron-right" class="w-4 h-4 text-gray-300"></i>
                            </button>
                        </li>
                    @else
                        {{-- Opción: Ver mi propuesta --}}
                        @if($propuestaChambeador)
                            <li>
                                <button onclick="openSubPanel('panel-mi-propuesta')"
                                    class="w-full flex items-center justify-between px-4 py-4 hover:bg-gray-50 dark:hover:bg-slate-700/50 rounded-xl transition text-left">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 bg-blue-100 rounded-xl flex items-center justify-center dark:bg-blue-900/40">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-gray-800">Mi propuesta enviada</p>
                                            <p class="text-xs text-gray-500">Ver la cotización que enviaste</p>
                                        </div>
                                    </div>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </li>
                        @endif
                        {{-- Opción: Mostrar detalles de la solicitud --}}
                        @if($solicitudActual)
                            <li>
                                <button onclick="openSubPanel('panel-detalles-solicitud')"
                                    class="w-full flex items-center justify-between px-4 py-4 hover:bg-gray-50 dark:hover:bg-slate-700/50 rounded-xl transition text-left">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 bg-purple-100 rounded-xl flex items-center justify-center dark:bg-purple-900/40">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-purple-600" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-gray-800">Mostrar detalles</p>
                                            <p class="text-xs text-gray-500">Ver descripción del trabajo</p>
                                        </div>
                                    </div>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </li>
                        @endif
                    @endif
                </ul>

            @else
                {{-- ============ MENU PARA CLIENTE ============ --}}
                <ul class="divide-y divide-gray-100 px-2 pb-4">
                    @if($soloDenunciar)
                        {{-- Opción: Denunciar (Solo esta opción aparece en estados finales o iniciales) --}}
                        <li>
                            <button onclick="openReportChatModal({{ $otroUsuario->id_usuario ?? 0 }}, '{{ addslashes($otroUsuario->nombre_completo ?? 'Usuario') }}')" 
                                class="w-full flex items-center justify-between px-4 py-4 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-xl transition text-left group">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-red-100 rounded-xl flex items-center justify-center dark:bg-red-900/40">
                                        <i data-lucide="flag" class="w-5 h-5 text-red-600 dark:text-red-400"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-red-600">Reportar Usuario</p>
                                        <p class="text-xs text-gray-500">Denunciar comportamiento inapropiado</p>
                                    </div>
                                </div>
                                <i data-lucide="chevron-right" class="w-4 h-4 text-gray-300"></i>
                            </button>
                            </button>
                        </li>
                        {{-- Opción: Hacer una propuesta directa --}}
                        @if($otroUsuario)
                            <li>
                                <a href="{{ route('cliente.crear-propuesta', $otroUsuario->id_usuario) }}"
                                    class="w-full flex items-center justify-between px-4 py-4 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-xl transition text-left group">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-9 h-9 bg-blue-100 rounded-xl flex items-center justify-center group-hover:bg-blue-200 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M13 10V3L4 14h7v7l9-11h-7z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-blue-600 tracking-tight">Hacer una oferta</p>
                                            <p class="text-xs text-blue-400">Enviar propuesta directa de trabajo</p>
                                        </div>
                                    </div>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-300" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </li>
                        @endif
                    @else
                        {{-- Opción: Descripción de la chamba --}}
                        @if($solicitudActual)
                            <li>
                                <button onclick="openSubPanel('panel-descripcion')"
                                    class="w-full flex items-center justify-between px-4 py-4 hover:bg-gray-50 dark:hover:bg-slate-700/50 rounded-xl transition text-left">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 bg-green-100 rounded-xl flex items-center justify-center dark:bg-green-900/40">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-600 dark:text-green-400" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-gray-800 dark:text-gray-100">Descripción de la chamba</p>
                                            <p class="text-xs text-gray-500 dark:text-slate-400">Ver detalles de lo que pediste</p>
                                        </div>
                                    </div>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </li>
                        @endif
                        {{-- Opción: Ver Cotización (solo si el chambeador envió una) --}}
                        @if($propuestaChambeador)
                            <li>
                                <button onclick="openSubPanel('panel-cotizacion')"
                                    class="w-full flex items-center justify-between px-4 py-4 hover:bg-gray-50 dark:hover:bg-slate-700/50 rounded-xl transition text-left">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 bg-yellow-100 rounded-xl flex items-center justify-center dark:bg-yellow-900/40">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-yellow-600 dark:text-yellow-400" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-gray-800 dark:text-gray-100">Ver cotización</p>
                                            <p class="text-xs text-gray-500 dark:text-slate-400">Propuesta enviada por el chambeador</p>
                                        </div>
                                    </div>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </li>
                        @endif
                        {{-- Opción: Hacer una propuesta directa --}}
                        @if($otroUsuario)
                            <li>
                                <a href="{{ route('cliente.crear-propuesta', $otroUsuario->id_usuario) }}"
                                    class="w-full flex items-center justify-between px-4 py-4 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-xl transition text-left group">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-9 h-9 bg-blue-100 rounded-xl flex items-center justify-center group-hover:bg-blue-200 transition dark:bg-blue-900/40 dark:group-hover:bg-blue-900/60">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M13 10V3L4 14h7v7l9-11h-7z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-blue-600 uppercase tracking-tight dark:text-blue-400">Hacer una oferta</p>
                                            <p class="text-xs text-blue-400 dark:text-blue-300">Enviar propuesta directa de trabajo</p>
                                        </div>
                                    </div>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-300" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </li>
                        @endif
                    @endif
                </ul>
            @endif
        </div>

        {{-- ===== SUB-PANELES ===== --}}

        {{-- Sub-panel: Descripción de la chamba (Cliente) --}}
        @if(!$esChambeador && $solicitudActual)
            <div id="panel-descripcion"
                class="absolute bottom-0 left-0 right-0 bg-white rounded-t-3xl shadow-2xl z-50 transform translate-y-full transition-transform duration-300 max-h-full md:max-h-[85%] overflow-y-auto pb-6 dark:bg-slate-800">
                <div class="flex justify-center pt-3 pb-1">
                    <div class="w-10 h-1 bg-gray-300 rounded-full dark:bg-slate-600"></div>
                </div>
                <div class="px-5 py-3 flex items-center gap-3 border-b border-gray-100 dark:border-slate-700">
                    <button onclick="closeSubPanel('panel-descripcion')" class="p-2 hover:bg-gray-100 rounded-xl transition dark:hover:bg-slate-700/50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-600 dark:text-slate-400" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <h3 class="text-base font-black text-gray-800 dark:text-white">Descripción de la chamba</h3>
                </div>
                <div class="p-5 space-y-4">
                    <div>
                        <p class="text-xs font-extrabold text-blue-500 uppercase tracking-widest mb-1 dark:text-blue-400">Título</p>
                        <p class="text-sm font-bold text-gray-800 dark:text-gray-100">{{ $solicitudActual->titulo_problema }}</p>
                    </div>
                    @if($solicitudActual->descripcion_detallada)
                        <div>
                            <p class="text-xs font-extrabold text-blue-500 uppercase tracking-widest mb-1 dark:text-blue-400">Descripción</p>
                            <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap dark:text-slate-300">
                                {{ $solicitudActual->descripcion_detallada }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- Sub-panel: Ver cotización (Cliente) --}}
        @if(!$esChambeador && $propuestaChambeador)
            <div id="panel-cotizacion"
                class="absolute bottom-0 left-0 right-0 bg-white rounded-t-3xl shadow-2xl z-50 transform translate-y-full transition-transform duration-300 max-h-full md:max-h-[85%] overflow-y-auto pb-6 dark:bg-slate-800">
                <div class="flex justify-center pt-3 pb-1">
                    <div class="w-10 h-1 bg-gray-300 rounded-full dark:bg-slate-600"></div>
                </div>
                <div class="px-5 py-3 flex items-center gap-3 border-b border-gray-100 dark:border-slate-700">
                    <button onclick="closeSubPanel('panel-cotizacion')" class="p-2 hover:bg-gray-100 rounded-xl transition dark:hover:bg-slate-700/50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-600 dark:text-slate-400" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <h3 class="text-base font-black text-gray-800 dark:text-white">Cotización del chambeador</h3>
                </div>
                <div class="p-5 space-y-4">
                    <div class="flex items-center gap-4">
                        <div class="flex-1 bg-green-50 border border-green-200 rounded-2xl p-4 text-center dark:bg-green-900/20 dark:border-green-800">
                            <p class="text-xs text-green-600 font-extrabold uppercase tracking-widest mb-1 dark:text-green-400">Monto ofrecido</p>
                            <p class="text-3xl font-black text-green-700 dark:text-green-300">
                                ${{ number_format($propuestaChambeador->monto_presupuestado, 2) }}</p>
                        </div>
                    </div>
                    @php
                        $comentarioOriginal = $propuestaChambeador->comentario_propuesta ?? '';
                        // Intentar extraer la descripción buscando los posibles separadores
                        $separadores = ["\n\nLlegada programada:", "\n\nProgramado para:", "\n\nTiempo estimado:"];
                        $descripcionPropuesta = $comentarioOriginal;
                        $tiempoPropuesta = null;

                        foreach ($separadores as $sep) {
                            if (Str::contains($comentarioOriginal, $sep)) {
                                $partes = explode($sep, $comentarioOriginal);
                                $descripcionPropuesta = trim($partes[0]);
                                $tiempoPropuesta = trim($partes[1]);
                                break;
                            }
                        }
                    @endphp
                    @if($tiempoPropuesta)
                        <div class="bg-blue-50 border border-blue-200 rounded-2xl px-4 py-3 dark:bg-blue-900/20 dark:border-blue-800">
                            <p class="text-xs text-blue-600 font-extrabold uppercase tracking-widest mb-1 dark:text-blue-400">Llegada / Programación
                            </p>
                            <p class="text-sm font-bold text-blue-800 dark:text-blue-300">⏱ {{ $tiempoPropuesta }}</p>
                        </div>
                    @endif
                    @if($descripcionPropuesta)
                        <div>
                            <p class="text-xs font-extrabold text-gray-500 uppercase tracking-widest mb-1 dark:text-gray-400">Detalles</p>
                            <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap dark:text-gray-300">
                                {!! nl2br(e($descripcionPropuesta)) !!}</p>
                        </div>
                    @endif
                    <p class="text-xs text-gray-400 text-center">Cotización #{{
                $propuestaChambeador->id_propuesta }} &middot; Estatus:
                        @php
                            $estatusPropuesta = match ((int) $propuestaChambeador->id_estatus_propuesta) {
                                1 => 'Pendiente', 2 => 'Aceptada', 3 => 'Rechazada', default => 'Desconocido'
                            };
                        @endphp
                        {{ $estatusPropuesta }}
                    </p>
                </div>
            </div>
        @endif

        {{-- Sub-panel: Mi propuesta enviada (Chambeador) --}}
        @if($esChambeador && $propuestaChambeador)
            <div id="panel-mi-propuesta"
                class="absolute bottom-0 left-0 right-0 bg-white rounded-t-3xl shadow-2xl z-50 transform translate-y-full transition-transform duration-300 max-h-full md:max-h-[85%] overflow-y-auto pb-6 dark:bg-slate-800">
                <div class="flex justify-center pt-3 pb-1">
                    <div class="w-10 h-1 bg-gray-300 rounded-full dark:bg-slate-600"></div>
                </div>
                <div class="px-5 py-3 flex items-center gap-3 border-b border-gray-100 dark:border-slate-700">
                    <button onclick="closeSubPanel('panel-mi-propuesta')" class="p-2 hover:bg-gray-100 rounded-xl transition dark:hover:bg-slate-700/50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-600 dark:text-slate-400" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <h3 class="text-base font-black text-gray-800 dark:text-white">Tu propuesta enviada</h3>
                </div>
                <div class="p-5 space-y-4">
                    <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 text-center dark:bg-blue-900/20 dark:border-blue-800">
                        <p class="text-xs text-blue-600 font-extrabold uppercase tracking-widest mb-1 dark:text-blue-400">Tu oferta</p>
                        <p class="text-3xl font-black text-blue-700 dark:text-blue-300">
                            ${{ number_format($propuestaChambeador->monto_presupuestado, 2) }}</p>
                    </div>
                    @php
                        $comentarioCh = $propuestaChambeador->comentario_propuesta ?? '';
                        $separadoresCh = ["\n\nLlegada programada:", "\n\nProgramado para:", "\n\nTiempo estimado:"];
                        $descCh = $comentarioCh;
                        $tiempoCh = null;

                        foreach ($separadoresCh as $sep) {
                            if (Str::contains($comentarioCh, $sep)) {
                                $partesCh = explode($sep, $comentarioCh);
                                $descCh = trim($partesCh[0]);
                                $tiempoCh = trim($partesCh[1]);
                                break;
                            }
                        }
                    @endphp
                    @if($tiempoCh)
                        <div class="bg-purple-50 border border-purple-200 rounded-2xl px-4 py-3 dark:bg-purple-900/20 dark:border-purple-800">
                            <p class="text-xs text-purple-600 font-extrabold uppercase tracking-widest mb-1 dark:text-purple-400">Llegada / Programación
                            </p>
                            <p class="text-sm font-bold text-purple-800 dark:text-purple-300">⏱ {{ $tiempoCh }}</p>
                        </div>
                    @endif
                    @if($descCh)
                        <div>
                            <p class="text-xs font-extrabold text-gray-500 uppercase tracking-widest mb-1 dark:text-slate-400">Tu mensaje</p>
                            <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap dark:text-gray-300">{!! nl2br(e($descCh)) !!}</p>
                        </div>
                    @endif
                    <p class="text-xs text-gray-400 text-center">Propuesta #{{ $propuestaChambeador->id_propuesta }} &middot;
                        @php
                            $estatusText = match ((int) $propuestaChambeador->id_estatus_propuesta) {
                                1 => '⏳ Pendiente', 2 => '✅ Aceptada', 3 => '❌ Rechazada', default => 'Desconocido'
                            };
                        @endphp
                        {{ $estatusText }}
                    </p>
                </div>
            </div>
        @endif

        {{-- Sub-panel: Mostrar Detalles de la solicitud (Chambeador) --}}
        @if($esChambeador && $solicitudActual)
            <div id="panel-detalles-solicitud"
                class="absolute bottom-0 left-0 right-0 bg-white rounded-t-3xl shadow-2xl z-50 transform translate-y-full transition-transform duration-300 max-h-full md:max-h-[85%] overflow-y-auto pb-6 dark:bg-slate-800">
                <div class="flex justify-center pt-3 pb-1">
                    <div class="w-10 h-1 bg-gray-300 rounded-full dark:bg-slate-600"></div>
                </div>
                <div class="px-5 py-3 flex items-center gap-3 border-b border-gray-100 dark:border-slate-700">
                    <button onclick="closeSubPanel('panel-detalles-solicitud')"
                        class="p-2 hover:bg-gray-100 rounded-xl transition dark:hover:bg-slate-700/50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-600 dark:text-slate-400" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <h3 class="text-base font-black text-gray-800 dark:text-white">Detalles del trabajo</h3>
                </div>
                <div class="p-5 space-y-4">
                    <div>
                        <p class="text-xs font-extrabold text-blue-500 uppercase tracking-widest mb-1 dark:text-blue-400">Título</p>
                        <p class="text-sm font-bold text-gray-800 dark:text-gray-100">{{ $solicitudActual->titulo_problema }}</p>
                    </div>
                    @if($solicitudActual->descripcion_detallada)
                        <div>
                            <p class="text-xs font-extrabold text-blue-500 uppercase tracking-widest mb-1 dark:text-blue-400">Descripción del cliente
                            </p>
                            <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap dark:text-slate-300">
                                {{ $solicitudActual->descripcion_detallada }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @endif

    </div>

    @push('scripts')
        <script>
            // ===== MENÚ HAMBURGUESA =====
            function openHamburgerMenu() {
                const panel = document.getElementById('hamburger-panel');
                const overlay = document.getElementById('menu-overlay');
                overlay.classList.remove('hidden');
                requestAnimationFrame(() => {
                    panel.classList.remove('translate-y-full');
                });
            }

            function closeHamburgerMenu() {
                const panel = document.getElementById('hamburger-panel');
                const overlay = document.getElementById('menu-overlay');
                panel.classList.add('translate-y-full');
                setTimeout(() => overlay.classList.add('hidden'), 300);
            }

            function openSubPanel(id) {
                // Esconder panel principal sin animación (ya está debajo)
                document.getElementById('hamburger-panel').classList.add('translate-y-full');
                // Abrir sub-panel
                const sub = document.getElementById(id);
                if (sub) {
                    requestAnimationFrame(() => sub.classList.remove('translate-y-full'));
                }
            }

            function closeSubPanel(id) {
                const sub = document.getElementById(id);
                if (sub) sub.classList.add('translate-y-full');
                // Volver al menú principal
                setTimeout(() => {
                    document.getElementById('hamburger-panel').classList.remove('translate-y-full');
                }, 150);
            }

            // Cerrar todo al presionar Escape
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeHamburgerMenu();
                    ['panel-descripcion', 'panel-cotizacion', 'panel-mi-propuesta', 'panel-detalles-solicitud'].forEach(id => {
                        const el = document.getElementById(id);
                        if (el) el.classList.add('translate-y-full');
                    });
                    document.getElementById('menu-overlay')?.classList.add('hidden');
                }
            });
            // ===== FIN MENÚ HAMBURGUESA =====

            const canalId = "{{ $canal->id_canal }}";
            const currentUserId = "{{ Auth::id() }}";
            const messagesContainer = document.getElementById('messages-container');
            const chatForm = document.getElementById('chat-form');
            const messageInput = document.getElementById('message-input');
            const charCounter = document.getElementById('char-counter');

            let lastMessageId = 0;
            let isFirstLoad = true;
            let isFetching = false;

            messageInput.addEventListener('input', () => {
                const length = messageInput.value.length;
                charCounter.textContent = `${length} / 250`;
                if (length >= 200) charCounter.className = 'text-[10px] text-red-500 px-4 text-right';
                else charCounter.className = 'text-[10px] text-gray-400 px-4 text-right';
            });

            function appendMessage(msg) {
                const isMyMessage = String(msg.id_remitente_usuario) === String(currentUserId);

                const div = document.createElement('div');
                div.id = `msg-${msg.id_mensaje}`;
                div.className = `flex flex-col mb-2 ${isMyMessage ? 'items-end' : 'items-start'}`;

                if (!isMyMessage && msg.remitente) {
                    const senderArea = document.createElement('div');
                    senderArea.className = 'flex items-center gap-2 mb-1 ml-1';

                    const avatarDiv = document.createElement('div');
                    avatarDiv.className = 'w-5 h-5 rounded-full bg-blue-500 flex items-center justify-center text-white text-[8px] font-bold overflow-hidden';
                    if (msg.remitente.avatar) {
                        const img = document.createElement('img');
                        img.src = msg.remitente.avatar;
                        img.className = 'w-full h-full object-cover';
                        avatarDiv.appendChild(img);
                    } else {
                        avatarDiv.textContent = msg.remitente.nombre_completo.charAt(0).toUpperCase();
                    }

                    const nameSpan = document.createElement('span');
                    nameSpan.className = 'text-[10px] text-gray-500 font-bold uppercase';
                    nameSpan.textContent = msg.remitente.nombre_completo.split(' ')[0];

                    senderArea.appendChild(avatarDiv);
                    senderArea.appendChild(nameSpan);
                    div.appendChild(senderArea);
                }

                const bubble = document.createElement('div');
                bubble.className = `max-w-[80%] rounded-2xl px-4 py-2 shadow-sm relative text-sm ${isMyMessage ? 'bg-blue-600 text-white rounded-br-none dark:bg-blue-700' : 'bg-white text-gray-800 border border-gray-200 rounded-bl-none dark:bg-slate-800 dark:text-gray-100 dark:border-slate-700'}`;

                const text = document.createElement('p');
                text.className = 'whitespace-pre-wrap break-words';
                
                // Limpiar el [SID:#ID] del texto visible pero guardarlo como data-attribute
                let cuerpo = msg.cuerpo_mensaje;
                const sidMatch = cuerpo.match(/\[SID:(\d+)\]/);
                if (sidMatch) {
                    div.setAttribute('data-sid', sidMatch[1]);
                    cuerpo = cuerpo.replace(/\[SID:\d+\]/, '').trim();
                }
                text.textContent = cuerpo;

                const infoDiv = document.createElement('div');
                infoDiv.className = `flex justify-end items-center mt-1 gap-1 ${isMyMessage ? 'text-blue-100' : 'text-gray-400'}`;

                const time = document.createElement('span');
                time.className = 'text-[10px]';
                const date = new Date(msg.timestamp_envio);
                time.textContent = date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

                infoDiv.appendChild(time);

                if (isMyMessage) {
                    const statusSpan = document.createElement('span');
                    statusSpan.id = `status-${msg.id_mensaje}`;
                    statusSpan.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 7 17l-5-5"/><path d="m22 10-7.5 7.5L13 16"/></svg>`;
                    const svg = statusSpan.querySelector('svg');
                    if (msg.is_read) svg.classList.add('text-[#4ade80]');
                    else svg.classList.add('text-gray-300', 'opacity-80');
                    infoDiv.appendChild(statusSpan);
                }

                bubble.appendChild(text);
                bubble.appendChild(infoDiv);
                div.appendChild(bubble);
                messagesContainer.appendChild(div);
            }

            function scrollToBottom(force = false) {
                const threshold = 150;
                const isAtBottom = messagesContainer.scrollHeight - messagesContainer.scrollTop <= messagesContainer.clientHeight + threshold;
                if (isAtBottom || force) {
                    messagesContainer.scrollTo({
                        top: messagesContainer.scrollHeight,
                        behavior: force ? 'auto' : 'smooth'
                    });
                }
            }

            // Lógica del botón flotante
            const scrollBottomBtn = document.getElementById('scroll-bottom-btn');
            messagesContainer.addEventListener('scroll', () => {
                const threshold = 300;
                const isNearBottom = messagesContainer.scrollHeight - messagesContainer.scrollTop <= messagesContainer.clientHeight + threshold;
                if (isNearBottom) {
                    scrollBottomBtn.classList.add('hidden');
                } else {
                    scrollBottomBtn.classList.remove('hidden');
                }
            });

            scrollBottomBtn.addEventListener('click', () => {
                scrollToBottom(true);
            });

            async function fetchNewMessages() {
                if (isFetching) return;
                isFetching = true;
                try {
                    const response = await fetch(`{{ url($urlPrefix) }}/${canalId}/fetch?last_id=${lastMessageId}`);
                    const data = await response.json();

                    if (data.read_messages && data.read_messages.length > 0) {
                        data.read_messages.forEach(id => {
                            const statusSpan = document.getElementById(`status-${id}`);
                            if (statusSpan) {
                                const svg = statusSpan.querySelector('svg');
                                if (svg) {
                                    svg.classList.remove('text-gray-300', 'opacity-80');
                                    svg.classList.add('text-[#4ade80]');
                                }
                            }
                        });
                    }

                    if (data.mensajes && data.mensajes.length > 0) {
                        if (isFirstLoad || messagesContainer.innerHTML.includes('Cargando') || messagesContainer.innerHTML.includes('Di "Hola"')) {
                            messagesContainer.innerHTML = '';
                            isFirstLoad = false;
                        }
                        data.mensajes.forEach(msg => {
                            if (msg.id_mensaje > lastMessageId) {
                                appendMessage(msg);
                                lastMessageId = msg.id_mensaje;
                            }
                        });
                        scrollToBottom(true);
                    } else if (isFirstLoad) {
                        messagesContainer.innerHTML = `<div class="flex flex-col h-full items-center justify-center text-gray-400 opacity-60"><p class="text-sm">¡Di "Hola" para comenzar!</p></div>`;
                        isFirstLoad = false;
                    }
                } catch (error) { console.error(error); } finally { 
                    isFetching = false; 
                    
                    // Lógica para scroll_to_sid (solo en el primer load exitoso)
                    const urlParams = new URLSearchParams(window.location.search);
                    const scrollToSid = urlParams.get('scroll_to_sid');
                    
                    if (scrollToSid && !window.hasScrolledToSid) {
                        const targetMsg = document.querySelector(`[data-sid="${scrollToSid}"]`);
                        if (targetMsg) {
                            setTimeout(() => {
                                targetMsg.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                targetMsg.classList.add('ring-4', 'ring-blue-400', 'ring-opacity-50', 'rounded-xl', 'transition-all', 'duration-1000');
                                setTimeout(() => {
                                    targetMsg.classList.remove('ring-4', 'ring-blue-400', 'ring-opacity-50');
                                }, 3000);
                                window.hasScrolledToSid = true;
                            }, 500);
                        }
                    }
                }
            }

            chatForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const text = messageInput.value.trim();
                if (!text) return;
                const submitBtn = document.getElementById('submit-btn');
                submitBtn.disabled = true;
                try {
                    const response = await fetch(`{{ url($urlPrefix) }}/${canalId}/send`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ mensaje: text })
                    });
                    if (response.ok) {
                        messageInput.value = '';
                        charCounter.textContent = '0 / 250';
                        fetchNewMessages();
                    }
                } catch (error) { console.error(error); } finally { submitBtn.disabled = false; messageInput.focus(); }
            });

            document.querySelectorAll('.form-confirmar-accion').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const btn = this.querySelector('button[type="submit"]');
                    const text = btn ? btn.getAttribute('data-mensaje') : "¿Estás seguro de realizar esta acción?";
                    
                    Swal.fire({
                        title: '¿Estás seguro?',
                        text: text,
                        icon: 'warning',
                        width: '22rem',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Sí, continuar',
                        cancelButtonText: 'Cancelar',
                        reverseButtons: true,
                        customClass: {
                            popup: 'rounded-3xl shadow-2xl',
                            confirmButton: 'rounded-xl font-bold py-2 px-4 text-sm',
                            cancelButton: 'rounded-xl font-bold py-2 px-4 text-sm'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.submit();
                        }
                    });
                });
            });

            setInterval(fetchNewMessages, 3000);
            fetchNewMessages();
        </script>
    @endpush
    {{-- ===== MODAL DENUNCIAR (desde el chat) ===== --}}
    <div id="reportChatModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-60 z-[200] flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border-t-4 border-red-500 overflow-hidden dark:bg-slate-800 dark:border-red-600">
            <div class="px-6 pt-5 pb-4">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2 dark:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        Denunciar a <span id="chatReportNombre" class="text-gray-500 ml-1 font-normal dark:text-gray-400"></span>
                    </h3>
                    <button onclick="closeReportChatModal()" class="text-gray-400 hover:text-gray-600 transition dark:hover:text-gray-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <p class="text-sm text-gray-500 mb-4 dark:text-gray-400">Tu reporte es confidencial. Nuestro equipo lo revisará en las próximas 48 horas.</p>
                <input type="hidden" id="chatReportUserId">
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5 dark:text-gray-300">Motivo *</label>
                    <select id="chatReportCategoria" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-400 focus:outline-none dark:bg-slate-900 dark:border-slate-700 dark:text-white">
                        <option value="">Selecciona un motivo...</option>
                        @if($esChambeador)
                        <option>Cliente no pagó</option>
                        <option>Comportamiento grosero o abusivo</option>
                        <option>Cancelación injustificada</option>
                        <option>Solicitud fraudulenta</option>
                        @else
                        <option>Fraude</option>
                        <option>Identidad Falsa</option>
                        <option>Servicios de Mala Calidad</option>
                        <option>Comportamiento Inapropiado</option>
                        @endif
                        <option>Acoso</option>
                        <option>Otro</option>
                    </select>
                </div>
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5 dark:text-gray-300">Descripción <span class="text-gray-400 font-normal dark:text-slate-500">(opcional)</span></label>
                    <textarea id="chatReportDescripcion" rows="3" maxlength="500" placeholder="Cuéntanos qué pasó..."
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-400 focus:outline-none resize-none dark:bg-slate-900 dark:border-slate-700 dark:text-white dark:placeholder-slate-500"></textarea>
                </div>
                <div id="chatReportError" class="hidden bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-2.5 rounded-lg mb-4 dark:bg-red-900/20 dark:border-red-800 dark:text-red-400"></div>
                <div id="chatReportSuccess" class="hidden bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-2.5 rounded-lg mb-4 dark:bg-green-900/20 dark:border-green-800 dark:text-green-400"></div>
                <div class="flex gap-3">
                    <button onclick="closeReportChatModal()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 rounded-xl text-sm transition dark:bg-slate-700 dark:text-gray-200 dark:hover:bg-slate-600">Cancelar</button>
                    <button id="chatReportSubmitBtn" onclick="submitReportChat()" class="flex-1 bg-red-500 hover:bg-red-600 text-white font-semibold py-2.5 rounded-xl text-sm transition">Enviar Reporte</button>
                </div>
            </div>
        </div>
    </div>

    <script>
    function openReportChatModal(userId, userName) {
        document.getElementById('chatReportUserId').value = userId;
        document.getElementById('chatReportNombre').textContent = userName;
        document.getElementById('chatReportCategoria').value = '';
        document.getElementById('chatReportDescripcion').value = '';
        document.getElementById('chatReportError').classList.add('hidden');
        document.getElementById('chatReportSuccess').classList.add('hidden');
        document.getElementById('reportChatModal').classList.remove('hidden');
        closeHamburgerMenu();
    }
    function closeReportChatModal() {
        document.getElementById('reportChatModal').classList.add('hidden');
    }
    function submitReportChat() {
        const userId    = document.getElementById('chatReportUserId').value;
        const categoria = document.getElementById('chatReportCategoria').value;
        const desc      = document.getElementById('chatReportDescripcion').value;
        const errBox    = document.getElementById('chatReportError');
        const okBox     = document.getElementById('chatReportSuccess');
        const btn       = document.getElementById('chatReportSubmitBtn');
        errBox.classList.add('hidden'); okBox.classList.add('hidden');
        if (!categoria) {
            errBox.textContent = 'Por favor selecciona el motivo.';
            errBox.classList.remove('hidden');
            return;
        }
        btn.disabled = true; btn.textContent = 'Enviando...';
        fetch('{{ route("usuario.reportar") }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json', 'Content-Type': 'application/json' },
            body: JSON.stringify({ 
                id_reportado: userId, 
                categoria, 
                descripcion: desc,
                id_solicitud: '{{ $solicitudActual->id_solicitud ?? "" }}'
            })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                okBox.textContent = data.message;
                okBox.classList.remove('hidden');
                setTimeout(closeReportChatModal, 2500);
            } else {
                errBox.textContent = data.message || 'Ocurrió un error.';
                errBox.classList.remove('hidden');
            }
        })
        .finally(() => { btn.disabled = false; btn.textContent = 'Enviar Reporte'; });
    }
    </script>
@endsection
