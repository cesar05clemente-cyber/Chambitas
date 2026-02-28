@extends('layouts.cliente')

@section('title', 'Mis Solicitudes')
@section('header-title', 'Mis Solicitudes')

@section('content')
    <!-- Action Bar -->
    <div class="flex justify-between items-center mb-6">
        <p class="text-gray-600 text-sm">Gestiona tus trabajos solicitados.</p>
        <a href="{{ route('cliente.solicitud.create') }}"
            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-4 rounded-xl shadow-lg shadow-blue-500/30 transition-all transform active:scale-95">
            <i data-lucide="plus" class="w-5 h-5"></i>
            <span class="hidden sm:inline">Publicar Chambita</span>
            <span class="sm:hidden">Publicar</span>
        </a>
    </div>

    <!-- Cuadrícula de Tarjetas de Solicitud -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        @forelse ($solicitudes as $solicitud)
            <div class="flex flex-col bg-white p-4 rounded-lg shadow-sm">
                <!-- Imagen de Cabecera (Placeholder o basada en categoría) -->
                <div class="w-full h-32 bg-[#556096] rounded-sm mb-3 shadow-inner flex items-center justify-center">
                    <span class="text-white font-bold text-xs">{{ $solicitud->categoria?->nombre_servicio ?? 'Servicio' }}</span>
                </div>

                <!-- Info (Fecha y Estado) -->
                <div class="flex items-start gap-3 mb-2 justify-between w-full">
                    <div>
                        <h3 class="font-bold text-sm leading-none">{{ $solicitud->titulo_problema }}</h3>
                        <p class="text-[10px] text-gray-500 mt-1">
                            {{ $solicitud->fecha_creacion->format('d M Y') }}
                        </p>
                    </div>
                    <span class="text-[9px] px-2 py-1 rounded bg-blue-100 text-blue-800 font-bold">
                        {{ $solicitud->estatus?->nombre_estatus ?? 'Pendiente' }}
                    </span>
                </div>

                <!-- Descripción -->
                <p class="text-[10px] leading-tight text-gray-600 mb-4 line-clamp-4">
                    {{ $solicitud->descripcion_detallada }}
                </p>

                <!-- Detalles -->
                <div class="flex justify-between items-start mb-4 px-1 mt-auto">
                    <div>
                        <p class="text-[9px] font-bold text-black">Cotizaciones: 0</p>
                    </div>
                </div>

                <!-- Botones de Acción -->
                <div class="flex gap-2">
                    <a href="#"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-1.5 px-2 rounded text-[10px] shadow-sm transition w-full inline-block text-center flex-1">
                        Ver Detalles
                    </a>
                    
                    <form action="{{ route('cliente.solicitud.destroy', $solicitud->id_solicitud) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que quieres eliminar esta publicación y todas sus cotizaciones? Esta acción no se puede deshacer.');" class="flex-none w-1/4">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            title="Eliminar Solicitud"
                            class="bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 font-bold py-1.5 px-2 rounded text-[10px] shadow-sm transition w-full h-full flex items-center justify-center">
                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <i data-lucide="clipboard-list" class="w-12 h-12 mx-auto text-gray-300 mb-3"></i>
                <p class="text-gray-500">No tienes solicitudes activas.</p>
                <a href="{{ route('cliente.solicitud.create') }}" class="text-blue-600 font-bold text-sm hover:underline mt-2">
                    ¡Publica tu primera chambita!
                </a>
            </div>
        @endforelse

    </div>
@endsection