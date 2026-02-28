@extends(request()->is('chambeador*') ? 'layouts.chambeador' : 'layouts.cliente')

@section('content')
<div class="flex flex-col h-[75vh] bg-gray-100 rounded-2xl overflow-hidden shadow-lg border border-gray-200">
    <!-- Header del Chat -->
    <div class="bg-white shadow px-4 py-3 flex items-center justify-between z-10">
        <div class="flex items-center">
            @php
                $prefix = request()->is('chambeador*') ? 'chambeador.chat.' : 'cliente.chat.';
                $urlPrefix = request()->is('chambeador*') ? 'chambeador/mensajes' : 'cliente/chat';
            @endphp
            <a href="{{ route($prefix . 'index') }}" class="mr-4 text-gray-500 hover:text-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h2 class="text-lg font-bold text-gray-800">
                    {{ $canal->solicitud->titulo_problema ?? 'Solicitud #' . $canal->solicitud->id_solicitud }}
                </h2>
                <span class="text-xs text-green-600 font-semibold">En línea</span>
            </div>
        </div>
    </div>

    <!-- Área de Mensajes -->
    <div id="messages-container" class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50">
        <!-- Los mensajes se cargarán aquí dinámicamente -->
        <div class="flex justify-center h-full items-center">
            <span class="text-gray-400 text-sm">Cargando historial...</span>
        </div>
    </div>

    <!-- Input de Mensaje -->
    <div class="bg-white p-3 border-t border-gray-200 z-20">
        <form id="chat-form" class="flex gap-2">
            @csrf
            <input type="text" id="message-input" 
                class="flex-1 border border-gray-300 rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="Escribe un mensaje..." autocomplete="off">
            <button type="submit" 
                class="bg-blue-600 hover:bg-blue-700 text-white rounded-full p-2 w-10 h-10 flex items-center justify-center transition disabled:opacity-50">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                </svg>
            </button>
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
    
    let lastMessageId = 0;
    let isFirstLoad = true;
    let isFetching = false;

    // Función para renderizar mensaje
    function appendMessage(msg) {
        // Force string comparison to avoid type issues
        const isMyMessage = String(msg.id_remitente_usuario) === String(currentUserId);
        
        const div = document.createElement('div');
        div.id = `msg-${msg.id_mensaje}`;
        div.className = `flex flex-col mb-2 ${isMyMessage ? 'items-end' : 'items-start'}`;
        
        // Sender Name (Only for received messages)
        if (!isMyMessage && msg.remitente) {
            const nameSpan = document.createElement('span');
            nameSpan.className = 'text-[10px] text-gray-500 ml-2 mb-0.5';
            nameSpan.textContent = msg.remitente.nombre_completo.split(' ')[0]; // First name
            div.appendChild(nameSpan);
        }

        const bubble = document.createElement('div');
        bubble.className = `max-w-[80%] rounded-2xl px-4 py-2 shadow-sm relative text-sm ${
            isMyMessage 
                ? 'bg-blue-600 text-white rounded-br-none' 
                : 'bg-white text-gray-800 border border-gray-200 rounded-bl-none'
        }`;
        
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
            // Double checkmark SVG
            statusSpan.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 7 17l-5-5"/><path d="m22 10-7.5 7.5L13 16"/></svg>`;
            
            // Estilos para "Leído" vs "Enviado/Entregado"
            const svg = statusSpan.querySelector('svg');
            if (msg.is_read) {
                // Color azul/celeste brillante para leído sobre fondo azul
                svg.classList.add('text-[#4ade80]'); // Un verde claro brillante resalta sobre azul "tipo whatsapp"
            } else {
                svg.classList.add('text-gray-300', 'opacity-80'); 
            }
            infoDiv.appendChild(statusSpan);
        }

        bubble.appendChild(text);
        bubble.appendChild(infoDiv);
        div.appendChild(bubble);
        
        messagesContainer.appendChild(div);
    }

    // Scroll al fondo
    function scrollToBottom() {
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    // Fetch mensajes nuevos
    async function fetchNewMessages() {
        if (isFetching) return;
        isFetching = true;

        try {
            const response = await fetch(`{{ url($urlPrefix) }}/${canalId}/fetch?last_id=${lastMessageId}`);
            const data = await response.json();
            
            // Actualizar estado de "Leído" de los mensajes que enviamos
            if (data.read_messages && data.read_messages.length > 0) {
                data.read_messages.forEach(id => {
                    const statusSpan = document.getElementById(`status-${id}`);
                    if (statusSpan) {
                        const svg = statusSpan.querySelector('svg');
                        if (svg && !svg.classList.contains('text-[#4ade80]')) {
                            svg.classList.remove('text-gray-300', 'opacity-80');
                            svg.classList.add('text-[#4ade80]');
                        }
                    }
                });
            }

            if (data.mensajes.length > 0) {
                // Si es la primera carga, limpiar el "Cargando..."
                if (isFirstLoad) {
                    messagesContainer.innerHTML = '';
                    isFirstLoad = false;
                }

                data.mensajes.forEach(msg => {
                    // Evitar duplicados por si acaso (idempotencia)
                    if (!document.getElementById(`msg-${msg.id_mensaje}`)) {
                        // Asignar ID al div para check de duplicados
                        // Nota: appendMessage no asignaba ID, lo haremos ahora modificando ligeramente appendMessage si fuera necesario, 
                        // pero por ahora confiaremos en lastMessageId y el flag isFetching. 
                        // Mejor aún: verificamos lastMessageId aquí mismo.
                        if (msg.id_mensaje > lastMessageId) {
                            appendMessage(msg);
                            lastMessageId = msg.id_mensaje;
                        }
                    }
                });
                scrollToBottom();
            } else if (isFirstLoad) {
                 // Si no hay mensajes y es primera carga
                 messagesContainer.innerHTML = `
                    <div class="flex flex-col h-full items-center justify-center text-gray-400 opacity-60">
                        <i data-lucide="message-circle" class="w-12 h-12 mb-2"></i>
                        <p class="text-sm">¡Di "Hola" para comenzar!</p>
                    </div>
                 `;
                 if(typeof lucide !== 'undefined') lucide.createIcons();
                 isFirstLoad = false;
            }
        } catch (error) {
            console.error('Error fetching messages:', error);
        } finally {
            isFetching = false;
        }
    }

    // Enviar mensaje
    chatForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const text = messageInput.value.trim();
        if (!text) return;

        // Deshabilitar botón para prevenir doble envío
        const submitBtn = chatForm.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-50', 'cursor-not-allowed');

        try {
            const response = await fetch(`{{ url($urlPrefix) }}/${canalId}/send`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ mensaje: text })
            });
            
            if (response.ok) {
                messageInput.value = '';
                // Forzar fetch inmediato
                fetchNewMessages();
            } else {
                alert('Error al enviar mensaje');
            }
        } catch (error) {
            console.error('Error sending message:', error);
            alert('Error de conexión');
        } finally {
            // Re-habilitar botón y foco
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            messageInput.focus();
        }
    });

    // Iniciar polling
    fetchNewMessages(); // Carga inicial
    setInterval(fetchNewMessages, 3000); // Polling cada 3 segundos

</script>
@endpush
@endsection
