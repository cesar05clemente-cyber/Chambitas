@extends('layouts.chambeador')

@section('title', 'Buscar Chamba')

@section('header-title', 'Buscar Chamba')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($solicitudes as $solicitud)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full">
                            {{ $solicitud->categoria->nombre_servicio ?? 'General' }}
                        </span>
                        <span class="text-gray-400 text-xs">
                            {{ $solicitud->fecha_creacion instanceof \Carbon\Carbon ? $solicitud->fecha_creacion->diffForHumans() : \Carbon\Carbon::parse($solicitud->fecha_creacion)->diffForHumans() }}
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-gray-900 mb-2 truncate" title="{{ $solicitud->titulo_problema }}">
                        {{ $solicitud->titulo_problema }}
                    </h3>
                    
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3 h-16">
                        {{ $solicitud->descripcion_detallada }}
                    </p>

                    <div class="flex items-center text-gray-500 text-sm mb-4">
                        <i data-lucide="map-pin" class="w-4 h-4 mr-1"></i>
                        <span class="truncate">Ubicación proporcionada</span>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex gap-3">
                         {{-- Enlace al chat que auto-crea la propuesta --}}
                        <a href="{{ route('chambeador.chat.iniciar', $solicitud->id_solicitud) }}" 
                           class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg text-center transition-colors flex items-center justify-center gap-2">
                            <i data-lucide="message-circle" class="w-4 h-4"></i>
                            Contactar
                        </a>
                        {{-- Botón de detalles (Opcional, podría ir a detalle-servicio) --}}
                        {{-- <a href="#" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors">
                            <i data-lucide="eye" class="w-5 h-5"></i>
                        </a> --}}
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center">
                <div class="bg-gray-50 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="search-x" class="w-8 h-8 text-gray-400"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900">No hay chambitas disponibles</h3>
                <p class="text-gray-500 mt-1">Intenta más tarde o verifica otras categorías.</p>
            </div>
        @endforelse
    </div>
@endsection
