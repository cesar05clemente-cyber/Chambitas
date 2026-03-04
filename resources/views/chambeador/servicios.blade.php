@extends('layouts.chambeador')

@section('title', 'Servicios Disponibles')

@section('header-title', 'Servicios Disponibles')

@section('content')
    <div class="mb-6 flex overflow-x-auto pb-2 gap-2 hide-scrollbar">
        <button class="px-4 py-2 bg-blue-600 text-white rounded-full text-sm font-medium whitespace-nowrap shadow-sm">
            Todos
        </button>
        <button class="px-4 py-2 bg-white text-gray-600 border border-gray-200 rounded-full text-sm font-medium whitespace-nowrap hover:bg-gray-50">
            Cercanía
        </button>
        <button class="px-4 py-2 bg-white text-gray-600 border border-gray-200 rounded-full text-sm font-medium whitespace-nowrap hover:bg-gray-50">
            Recientes
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($solicitudes as $solicitud)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow flex flex-col h-full">
                <div class="p-6 flex-1">
                    <div class="flex justify-between items-start mb-4">
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full">
                            {{ $solicitud->categoria->nombre_servicio ?? 'General' }}
                        </span>
                        <span class="text-gray-400 text-xs">
                           {{ $solicitud->fecha_creacion->diffForHumans() }}
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-1" title="{{ $solicitud->titulo_problema }}">
                        {{ $solicitud->titulo_problema }}
                    </h3>
                    
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                        {{ $solicitud->descripcion_detallada }}
                    </p>

                    <div class="flex items-center text-gray-500 text-sm mb-4">
                        <i data-lucide="map-pin" class="w-4 h-4 mr-1"></i>
                        {{-- Cambié el texto estático por la ubicación real si existe --}}
                        <span class="truncate">{{ $solicitud->ubicacion_texto ?? 'Ubicación proporcionada' }}</span>
                    </div>
                </div>

                <div class="p-4 border-t border-gray-100 bg-gray-50">
                    @php
                        // Buscamos si tú (chambeador) ya tienes una propuesta en esta solicitud
                        // Usamos la relación 'propuestas' definida en tu modelo SolicitudServicio
                        $miPropuesta = $solicitud->propuestas
                            ->where('id_tecnico_usuario', auth()->id())
                            ->whereIn('id_estatus_propuesta', [1, 2, 4, 5])
                            ->first();

                        $yaPropuso = !is_null($miPropuesta);
                    @endphp

                    @if($yaPropuso)
                        {{-- YA ENVIÓ PROPUESTA: El botón lo lleva al chat (Ruta corregida) --}}
                        <div class="flex flex-col gap-2">
                            <a href="{{ route('chambeador.chat.iniciar', $solicitud->id_solicitud) }}" 
                               class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-4 rounded-lg text-center transition-colors flex items-center justify-center gap-2">
                                <i data-lucide="message-circle" class="w-4 h-4"></i>
                                <span>Ver Chat / Cotización</span>
                            </a>
                            <p class="text-[10px] text-center text-blue-500 font-semibold">
                                Cotización enviada: ${{ number_format($miPropuesta->monto_presupuestado, 2) }}
                            </p>
                        </div>
                    @else
                        {{-- NO HA ENVIADO: El botón lo lleva al formulario para abrir el chat --}}
                        <a href="{{ route('chambeador.generarpropuesta', $solicitud->id_solicitud) }}" 
                           class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 px-4 rounded-lg text-center transition-colors flex items-center justify-center gap-2">
                            <i data-lucide="send" class="w-4 h-4"></i>
                            <span>Enviar Propuesta</span>
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center">
                <div class="bg-gray-100 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="search-x" class="w-10 h-10 text-gray-400"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900">No hay chambitas disponibles</h3>
                <p class="text-gray-500 mt-2 max-w-sm mx-auto">Vuelve a intentar más tarde o cambia tus filtros.</p>
            </div>
        @endforelse
    </div>
@endsection