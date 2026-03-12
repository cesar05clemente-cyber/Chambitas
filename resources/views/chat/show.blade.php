@extends(request()->is('chambeador*') ? 'layouts.chambeador' : 'layouts.cliente')

@section('content')
    <div class="flex flex-col h-[75vh] bg-gray-100 rounded-2xl overflow-hidden shadow-lg border border-gray-200">
        <div class="bg-white shadow px-4 py-3 flex items-center justify-between z-10">
            <div class="flex items-center">
                @php
                    $userId = Auth::id();
                    $prefix = request()->is('chambeador*') ? 'chambeador.chat.' : 'cliente.chat.';
                    $urlPrefix = request()->is('chambeador*') ? 'chambeador/mensajes' : 'cliente/chat';
                    $esChambeador = request()->is('chambeador*');

                    // Lógica para identificar al otro usuario
                    if ($canal->id_solicitud) {
                        $esCliente = $userId == $canal->solicitud->id_cliente_usuario;
                        $otroUsuario = $esCliente ? $canal->solicitud->tecnico : $canal->solicitud->cliente;

                        if ($esCliente && !$otroUsuario) {
                            $propuesta = $canal->solicitud->propuestas->first();
                            $otroUsuario = $propuesta ? $propuesta->tecnico : null;
                        }
                        $estatusSolicitud = $canal->solicitud->id_estatus_solicitud;
                        $jobTitle = $canal->solicitud->titulo_problema;
                    } else {
                        // Chat directo
                        if ($userId == $canal->id_cliente_usuario) {
                            $otroUsuario = \App\Models\User::find($canal->id_tecnico_usuario);
                        } else {
                            $otroUsuario = \App\Models\User::find($canal->id_cliente_usuario);
                        }
                        $estatusSolicitud = null;
                        $jobTitle = 'Chat directo';
                    }

                    // ✅ Verificar si el usuario ya calificó
                    $tipoEvaluador = $esChambeador ? 'chambeador' : 'cliente';
                    $yaCalifico = ($canal->id_solicitud && $estatusSolicitud === 9)
                        ? \App\Models\ResenaValoracion::where('id_solicitud', $canal->solicitud->id_solicitud)
                            ->where('tipo_evaluador', $tipoEvaluador)
                            ->exists()
                        : false;

                    // Ruta de calificación según rol
                    $rutaCalificar = ($canal->id_solicitud && $esChambeador)
                        ? route('chambeador.calificacion.create', $canal->solicitud->id_solicitud)
                        : (($canal->id_solicitud) ? route('cliente.calificacion.create', $canal->solicitud->id_solicitud) : '#');
                @endphp
                <a href="{{ route($prefix . 'index') }}" class="mr-4 text-gray-500 hover:text-gray-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>

                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-lg shadow-sm overflow-hidden border border-gray-100">
                        @if($otroUsuario && $otroUsuario->avatar)
                            <img src="{{ $otroUsuario->avatar }}" alt="Avatar" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($otroUsuario->nombre_completo ?? '?', 0, 1)) }}
                        @endif
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-gray-800 leading-tight">
                            {{ $otroUsuario->nombre_completo ?? 'Usuario' }}
                        </h2>
                        <div class="flex items-center gap-2">
                             <span class="text-[10px] text-green-600 font-semibold uppercase tracking-wider">En línea</span>
                             <span class="text-gray-300">|</span>
                             <span class="text-[10px] text-gray-500 font-medium">{{ $otroUsuario->email ?? '' }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <span class="text-[10px] text-gray-400 font-bold uppercase">{{ $jobTitle }}</span>
        </div>

        {{-- Barra de acciones según rol y estatus (Solo si hay solicitud) --}}
        @if($canal->id_solicitud)
            @if($estatusSolicitud == 2 && $esChambeador)
                {{-- Chambeador puede iniciar el trabajo cuando está Activa --}}
                <div class="bg-yellow-50 border-b border-yellow-200 px-4 py-2 flex items-center justify-between">
                    <span class="text-xs text-yellow-700 font-bold">⏳ Propuesta aceptada — ¿Listo para comenzar?</span>
                    <form action="{{ route('chat.iniciar-trabajo', $canal->id_canal) }}" method="POST">
                        @csrf
                        <button type="submit"
                            onclick="return confirm('¿Confirmas que vas a iniciar el trabajo?')"
                            class="bg-yellow-400 hover:bg-yellow-500 text-white font-bold text-xs py-1.5 px-4 rounded-lg transition">
                            🔧 Iniciar Trabajo
                        </button>
                    </form>
                </div>

            @elseif($estatusSolicitud == 3 && $esChambeador)
                {{-- Chambeador puede marcar como terminado --}}
                <div class="bg-blue-50 border-b border-blue-200 px-4 py-2 flex items-center justify-between">
                    <span class="text-xs text-blue-700 font-bold">🔧 Trabajo en proceso</span>
                    <form action="{{ route('chat.terminar-trabajo', $canal->id_canal) }}" method="POST">
                        @csrf
                        <button type="submit"
                            onclick="return confirm('¿Confirmas que terminaste el trabajo?')"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs py-1.5 px-4 rounded-lg transition">
                            ✅ Marcar como Terminado
                        </button>
                    </form>
                </div>

            @elseif($estatusSolicitud == 4 && !$esChambeador)
                {{-- Cliente puede confirmar cuando el chambeador lo marcó como terminado --}}
                <div class="bg-green-50 border-b border-green-200 px-4 py-2 flex items-center justify-between">
                    <span class="text-xs text-green-700 font-bold">✅ El chambeador marcó el trabajo como terminado</span>
                    <form action="{{ route('chat.confirmar-trabajo', $canal->id_canal) }}" method="POST">
                        @csrf
                        <button type="submit"
                            onclick="return confirm('¿Confirmas que el trabajo fue completado satisfactoriamente?')"
                            class="bg-green-600 hover:bg-green-700 text-white font-bold text-xs py-1.5 px-4 rounded-lg transition">
                            🎉 Confirmar Completado
                        </button>
                    </form>
                </div>

            @elseif($estatusSolicitud == 9)
                {{-- ✅ Trabajo finalizado — mostrar badge + botón calificar si no ha calificado --}}
                <div class="bg-gray-50 border-b border-gray-200 px-4 py-2 flex items-center justify-between">
                    <span class="text-xs text-gray-500 font-bold">🎉 Chambita finalizada</span>
                    @if(!$yaCalifico)
                        <a href="{{ $rutaCalificar }}"
                            class="bg-yellow-400 hover:bg-yellow-500 text-white font-bold text-xs py-1.5 px-4 rounded-lg transition">
                            ⭐ Calificar
                        </a>
                    @else
                        <span class="text-xs text-green-600 font-bold flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Ya calificaste
                        </span>
                    @endif
                </div>
            @endif
        @endif

        {{-- Oferta Directa (Acepción por parte del Chambeador) --}}
        @if($esChambeador && $ofertaDirecta)
            <div class="bg-blue-50 border-b border-blue-200 px-4 py-3 flex items-center justify-between">
                <div>
                    <span class="block text-xs text-blue-800 font-bold italic">🎁 ¡Tienes una oferta directa!</span>
                    <span class="block text-[10px] text-blue-600 font-medium">El cliente te ha propuesto este trabajo. ¿Aceptas?</span>
                </div>
                <form action="{{ route('chambeador.oferta.accept', $ofertaDirecta->id_propuesta) }}" method="POST">
                    @csrf
                    <button type="submit"
                        onclick="return confirm('¿Confirmas que aceptas este trabajo con las condiciones propuestas?')"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs py-2 px-6 rounded-xl shadow-lg shadow-blue-500/30 transition-all transform active:scale-95">
                        💎 Aceptar Oferta
                    </button>
                </form>
            </div>
        @endif

        <div id="messages-container" class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50">
            <div class="flex justify-center h-full items-center">
                <span class="text-gray-400 text-sm">Cargando historial...</span>
            </div>
        </div>

        <div class="bg-white p-3 border-t border-gray-200 z-20">
            <form id="chat-form" class="flex flex-col gap-1">
                <div class="flex gap-2">
                    @csrf
                    <input type="text" id="message-input" maxlength="250"
                        class="flex-1 border border-gray-300 rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Escribe un mensaje..." autocomplete="off">
                    <button type="submit" id="submit-btn"
                        class="bg-blue-600 hover:bg-blue-700 text-white rounded-full p-2 w-10 h-10 flex items-center justify-center transition disabled:opacity-50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                        </svg>
                    </button>
                </div>
                <div id="char-counter" class="text-[10px] text-gray-400 px-4 text-right">0 / 250</div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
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
                bubble.className = `max-w-[80%] rounded-2xl px-4 py-2 shadow-sm relative text-sm ${isMyMessage ? 'bg-blue-600 text-white rounded-br-none' : 'bg-white text-gray-800 border border-gray-200 rounded-bl-none'}`;

                const text = document.createElement('p');
                text.className = 'whitespace-pre-wrap break-words';
                text.textContent = msg.cuerpo_mensaje;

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
                    messagesContainer.scrollTop = messagesContainer.scrollHeight;
                }
            }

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
                } catch (error) { console.error(error); } finally { isFetching = false; }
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

            setInterval(fetchNewMessages, 3000);
            fetchNewMessages();
        </script>
    @endpush
@endsection