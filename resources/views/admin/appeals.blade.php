@extends('layouts.admin')

@section('title', 'Apelaciones de Usuarios')
@section('header-title', 'Apelaciones Pendientes')

@section('content')
<!-- Muestra mensajes de exito si existen -->
@if (session('success'))
    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
        <strong class="font-bold">¡Éxito!</strong>
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
@endif

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[800px]">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100 text-gray-500 text-sm">
                    <th class="p-4 font-semibold uppercase tracking-wider">Usuario</th>
                    <th class="p-4 font-semibold uppercase tracking-wider">Motivo de Bloqueo</th>
                    <th class="p-4 font-semibold uppercase tracking-wider">Fecha</th>
                    <th class="p-4 font-semibold uppercase tracking-wider text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($appeals as $appeal)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center overflow-hidden shrink-0">
                                @if($appeal->usuario && $appeal->usuario->avatar)
                                    <img src="{{ asset('storage/' . $appeal->usuario->avatar) }}" alt="Avatar" class="w-full h-full object-cover">
                                @else
                                    <i data-lucide="user" class="text-slate-400 w-5 h-5"></i>
                                @endif
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">{{ $appeal->usuario->nombre_completo ?? 'Desconocido' }}</p>
                                <p class="text-xs text-gray-500">{{ $appeal->usuario->email ?? '' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="p-4">
                        <p class="text-sm font-semibold text-red-600">{{ $appeal->categoria_bloqueo }}</p>
                        <p class="text-xs text-gray-600 mt-1 line-clamp-2" title="{{ $appeal->motivo_detallado }}">{{ $appeal->motivo_detallado }}</p>
                    </td>
                    <td class="p-4 text-sm text-gray-600">
                        {{ $appeal->created_at ? $appeal->created_at->format('d/m/Y H:i') : 'N/A' }}
                    </td>
                    <td class="p-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <form action="{{ route('admin.appeals.approve', $appeal->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-green-100 text-green-700 hover:bg-green-200 p-2 rounded-lg transition-colors flex items-center justify-center" title="Aprobar Apelación y Desbloquear">
                                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.appeals.reject', $appeal->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Estás seguro de rechazar la apelación? El bloqueo del usuario será permanente.');">
                                @csrf
                                <button type="submit" class="bg-red-100 text-red-700 hover:bg-red-200 p-2 rounded-lg transition-colors flex items-center justify-center" title="Rechazar Apelación">
                                    <i data-lucide="x-circle" class="w-5 h-5"></i>
                                </button>
                            </form>
                            <!-- Abrir chat de la apelación -->
                            <button onclick="openAppealChat({{ $appeal->id }}, '{{ addslashes($appeal->usuario->nombre_completo ?? 'Usuario') }}', '{{ $appeal->estado_apelacion }}')" class="bg-blue-100 text-blue-700 hover:bg-blue-200 p-2 rounded-lg transition-colors flex items-center justify-center" title="Ver conversacion de apelación">
                                <i data-lucide="message-square" class="w-5 h-5"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-12 text-center text-gray-500">
                        <i data-lucide="inbox" class="w-16 h-16 mx-auto mb-4 text-gray-300"></i>
                        <p class="text-lg font-medium text-gray-600">Sin apelaciones pendientes</p>
                        <p class="text-sm text-gray-400 mt-1">Todas las cuentas bloqueadas han sido atendidas.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <!-- Pagination -->
    @if(method_exists($appeals, 'hasPages') && $appeals->hasPages())
    <div class="p-4 border-t border-gray-100">
        {{ $appeals->links() }}
    </div>
    @endif
</div>

<!-- Modal Chat de Apelación -->
<div id="appeal-chat-modal" class="fixed inset-0 z-50 bg-black/50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl flex flex-col overflow-hidden max-h-[90vh]">
        <!-- Header del Modal -->
        <div class="bg-slate-800 p-4 flex justify-between items-center text-white">
            <div>
                <h3 class="font-bold text-lg" id="chat-modal-title">Chat de Apelación</h3>
                <p class="text-xs text-slate-300" id="chat-modal-subtitle">Cargando...</p>
            </div>
            <button onclick="closeAppealChat()" class="text-slate-300 hover:text-white transition">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
        
        <!-- Área de Mensajes -->
        <div id="admin-chat-messages" class="flex-1 overflow-y-auto p-4 bg-slate-50 flex flex-col gap-3 min-h-[300px] relative">
            <div class="absolute inset-0 flex items-center justify-center bg-slate-50/80 z-10" id="admin-chat-loader">
                <svg class="animate-spin h-8 w-8 text-slate-800" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            </div>
        </div>

        <!-- Input de Texto -->
        <div class="p-4 bg-white border-t border-slate-200 flex gap-2">
            <input type="text" id="admin-chat-input" maxlength="500" class="flex-1 bg-slate-100 border-none rounded-xl px-4 py-3 focus:ring-2 focus:ring-slate-800 outline-none text-sm" placeholder="Escribe tu respuesta al usuario (máx 500 caract.)...">
            <button id="admin-chat-send" class="bg-slate-800 hover:bg-slate-900 text-white rounded-xl px-6 font-bold shadow-md transition-all active:scale-95 flex items-center justify-center">
                Enviar
            </button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let currentAppealId = null;
    let chatInterval = null;
    const csrfToken = '{{ csrf_token() }}';

    function openAppealChat(id, userName, status) {
        currentAppealId = id;
        document.getElementById('appeal-chat-modal').classList.remove('hidden');
        document.getElementById('chat-modal-title').textContent = 'Apelación: ' + userName;
        document.getElementById('chat-modal-subtitle').textContent = 'Estado: ' + status.toUpperCase();
        
        // Limpiamos los mensajes anteriores para evitar confusiones gnl
        document.getElementById('admin-chat-messages').innerHTML = `
            <div class="absolute inset-0 flex items-center justify-center bg-slate-50/80 z-10" id="admin-chat-loader">
                <svg class="animate-spin h-8 w-8 text-slate-800" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            </div>
        `;

        loadAdminMessages();
        
        if(chatInterval) clearInterval(chatInterval);
        chatInterval = setInterval(loadAdminMessages, 5000);
    }

    function closeAppealChat() {
        document.getElementById('appeal-chat-modal').classList.add('hidden');
        currentAppealId = null;
        if(chatInterval) clearInterval(chatInterval);
    }

    function renderAdminMessage(msg, currentUserId) {
        const isMine = (msg.is_admin);
        const alignmentClass = isMine ? 'justify-end' : 'justify-start';
        const bubbleColor = isMine ? 'bg-slate-800 text-white rounded-br-none' : 'bg-white text-gray-800 border border-gray-200 rounded-bl-none shadow-sm';
        const name = isMine ? 'Staff (Tú)' : 'Usuario Bloqueado';
        
        return `
        <div class="flex w-full ${alignmentClass} mb-2">
            <div class="max-w-[75%] flex flex-col ${isMine ? 'items-end' : 'items-start'}">
                <span class="text-[10px] text-gray-400 font-bold uppercase mb-1 px-1">${name}</span>
                <div class="p-3 rounded-2xl ${bubbleColor} text-sm">
                    ${msg.cuerpo_mensaje}
                </div>
            </div>
        </div>`;
    }

    function loadAdminMessages() {
        if(!currentAppealId) return;
        fetch(`/admin/appeals/${currentAppealId}/chat/messages`)
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const container = document.getElementById('admin-chat-messages');
                    const loader = document.getElementById('admin-chat-loader');
                    
                    const wasAtBottom = container.scrollHeight - container.scrollTop === container.clientHeight;
                    
                    container.innerHTML = data.messages.map(m => renderAdminMessage(m, data.current_user_id)).join('');
                    
                    // Solo escrollear hacia abajo si estábamos en el fondo o si había loader
                    if(wasAtBottom || loader) {
                        container.scrollTop = container.scrollHeight;
                    }
                }
            })
            .catch(console.error);
    }

    document.getElementById('admin-chat-send').addEventListener('click', () => {
        const input = document.getElementById('admin-chat-input');
        const text = input.value.trim();
        if (!text || !currentAppealId) return;
        
        input.value = '';
        input.disabled = true;

        const formData = new FormData();
        formData.append('_token', csrfToken);
        formData.append('cuerpo_mensaje', text);

        fetch(`/admin/appeals/${currentAppealId}/chat/send`, {
            method: 'POST',
            body: formData,
            headers: { 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(data => {
            input.disabled = false;
            input.focus();
            if (data.success) {
                loadAdminMessages();
            } else {
                Swal.fire('Error', data.message || 'No se pudo enviar el mensaje', 'error');
            }
        });
    });

    document.getElementById('admin-chat-input').addEventListener('keypress', (e) => {
        if(e.key === 'Enter') document.getElementById('admin-chat-send').click();
    });
</script>
@endpush
