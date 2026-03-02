@extends(request()->is('chambeador*') ? 'layouts.chambeador' : 'layouts.cliente')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Mis Mensajes</h1>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        @if($chats->count() > 0)
            <ul class="divide-y divide-gray-200">
                @foreach($chats as $chat)
                    <li>
                        @php
                            $prefix = request()->is('chambeador*') ? 'chambeador.chat.' : 'cliente.chat.';
                        @endphp
                        <a href="{{ route($prefix . 'show', $chat->id_canal) }}" class="block hover:bg-gray-50 transition duration-150 ease-in-out">
                            <div class="px-4 py-4 sm:px-6">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium text-blue-600 truncate">
                                        {{ $chat->solicitud->titulo_problema ?? 'Solicitud #' . $chat->id_solicitud }}
                                    </p>
                                    <div class="ml-2 flex-shrink-0 flex">
                                        <p class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            Activo
                                        </p>
                                    </div>
                                </div>
                                <div class="mt-2 sm:flex sm:justify-between">
                                    <div class="sm:flex">
                                        <p class="flex items-center text-sm text-gray-500">
                                            @if($chat->mensajes->isNotEmpty())
                                                {{ Str::limit($chat->mensajes->first()->cuerpo_mensaje, 50) }}
                                            @else
                                                <span class="italic text-gray-400">Sin mensajes aún</span>
                                            @endif
                                        </p>
                                    </div>
                                    <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                        <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                                        </svg>
                                        <p>
                                            @if($chat->mensajes->isNotEmpty())
                                                {{ $chat->mensajes->first()->timestamp_envio->diffForHumans() }}
                                            @else
                                                {{ $chat->fecha_creacion->diffForHumans() }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="p-6 text-center text-gray-500">
                No tienes conversaciones activas.
            </div>
        @endif
    </div>
</div>
@endsection
