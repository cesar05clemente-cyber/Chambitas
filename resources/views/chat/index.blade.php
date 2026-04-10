@extends(request()->is('chambeador*') ? 'layouts.chambeador' : 'layouts.cliente')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 dark:text-white">Mis Mensajes</h1>

    <div class="bg-white shadow-lg rounded-2xl overflow-hidden border border-gray-100 dark:bg-slate-800 dark:border-slate-700">
        @if($chats->count() > 0)
            <ul class="divide-y divide-gray-100 dark:divide-slate-700">
                @foreach($chats as $chat)
                    @php
                        // 1. Definir prefijos y IDs básicos
                        $prefix = request()->is('chambeador*') ? 'chambeador.chat.' : 'cliente.chat.';
                        $userId = Auth::id();

                        // 2. LÓGICA INTELIGENTE PARA EL OTRO USUARIO
                        if ($chat->id_solicitud) {
                            $esCliente = $userId == $chat->solicitud->id_cliente_usuario;
                            $otroUsuario = $esCliente ? $chat->solicitud->tecnico : $chat->solicitud->cliente;

                            // SI EL TÉCNICO ES NULO (Etapa de negociación), buscamos al remitente del mensaje
                            if ($esCliente && !$otroUsuario && $chat->mensajes->isNotEmpty()) {
                                $msgAjeno = $chat->mensajes->firstWhere('id_remitente_usuario', '!=', $userId);
                                if ($msgAjeno) {
                                    $otroUsuario = $msgAjeno->remitente;
                                }
                            }
                            $jobTitle = $chat->solicitud->titulo_problema ?? 'Solicitud #' . $chat->id_solicitud;
                        } else {
                            // Chat directo
                            if ($userId == $chat->id_cliente_usuario) {
                                $otroUsuario = $chat->tecnico; // Necesito asegurarme que 'tecnico' relación existe o buscarlo
                                if (!$otroUsuario) $otroUsuario = \App\Models\User::find($chat->id_tecnico_usuario);
                            } else {
                                $otroUsuario = $chat->cliente;
                                if (!$otroUsuario) $otroUsuario = \App\Models\User::find($chat->id_cliente_usuario);
                            }
                            $jobTitle = 'Chat directo';
                        }

                        $ultimoMensaje = $chat->mensajes->first();
                    @endphp
                    <li>
                        <a href="{{ route($prefix . 'show', $chat->id_canal) }}" class="block hover:bg-blue-50/50 transition duration-150 ease-in-out dark:hover:bg-slate-700/50">
                            <div class="px-4 py-5 sm:px-6 flex items-center gap-4">
                                
                                <div class="relative flex-shrink-0">
                                    <div class="w-14 h-14 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-xl shadow-sm overflow-hidden border-2 border-white">
                                        @if($otroUsuario && $otroUsuario->avatar)
                                            <img src="{{ $otroUsuario->avatar }}" alt="Avatar" class="w-full h-full object-cover">
                                        @else
                                            {{ strtoupper(substr($otroUsuario->nombre_completo ?? '?', 0, 1)) }}
                                        @endif
                                    </div>
                                    @if($otroUsuario && \Illuminate\Support\Facades\Cache::has('user-is-online-' . $otroUsuario->id_usuario))
                                        <div class="absolute bottom-0.5 right-0.5 w-3.5 h-3.5 bg-green-500 border-2 border-white rounded-full shadow-sm"></div>
                                    @endif
                                </div>

                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between mb-1">
                                        <p class="text-base font-bold text-gray-900 truncate dark:text-gray-100">
                                            {{ $otroUsuario->nombre_completo ?? 'Usuario' }}
                                        </p>
                                        <p class="text-xs text-gray-400 font-medium">
                                            @if($ultimoMensaje)
                                                {{ $ultimoMensaje->timestamp_envio->diffForHumans() }}
                                            @else
                                                {{ $chat->fecha_creacion->diffForHumans() }}
                                            @endif
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-2 mb-1">
                                        <p class="text-[10px] font-extrabold text-blue-500 uppercase tracking-tighter dark:text-blue-400">
                                            {{ $jobTitle }}
                                        </p>
                                        @if(!request()->is('chambeador*') && $otroUsuario?->oficio)
                                            <span class="text-gray-300 dark:text-slate-600">|</span>
                                            <span class="text-[10px] text-blue-600 font-extrabold uppercase tracking-tighter dark:text-blue-400">{{ $otroUsuario->oficio }}</span>
                                        @endif
                                    </div>

                                    <div class="flex items-center justify-between">
                                        <p class="text-sm truncate pr-4 {{ $ultimoMensaje && !$ultimoMensaje->is_read && $ultimoMensaje->id_remitente_usuario != $userId ? 'text-gray-900 font-bold dark:text-white' : 'text-gray-500 dark:text-slate-400' }}">
                                            @if($ultimoMensaje)
                                                <span class="opacity-60">{{ $ultimoMensaje->id_remitente_usuario == $userId ? 'Tú: ' : '' }}</span>
                                                {{ $ultimoMensaje->cuerpo_mensaje }}
                                            @else
                                                <span class="italic text-gray-400">Sin mensajes aún... ¡Saluda!</span>
                                            @endif
                                        </p>

                                        @if($ultimoMensaje && !$ultimoMensaje->is_read && $ultimoMensaje->id_remitente_usuario != $userId)
                                            <div class="ml-2 w-3 h-3 bg-blue-600 rounded-full flex-shrink-0 animate-pulse"></div>
                                        @endif
                                    </div>
                                </div>

                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="p-12 text-center">
                <div class="bg-gray-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 border border-gray-100 dark:bg-slate-800 dark:border-slate-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-300 dark:text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                </div>
                <p class="text-gray-500 font-semibold text-lg dark:text-slate-400">No hay nada por aquí</p>
                <p class="text-sm text-gray-400 mt-1 dark:text-slate-500">Cuando inicies una conversación, aparecerá en esta lista.</p>
            </div>
        @endif
    </div>
</div>
@endsection