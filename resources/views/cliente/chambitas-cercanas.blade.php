@extends('layouts.cliente')

@section('title', 'Chambeadores Cercanos')

@section('content')
    <!-- Cuadrícula de Tarjetas Reales -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($chambeadores as $chambeador)
            <div class="flex flex-col bg-white p-4 rounded-lg shadow-sm border border-gray-100 hover:shadow-md transition-shadow cursor-pointer" 
                 onclick="if(!event.target.closest('a')) window.location='{{ route('cliente.chambeador-perfil', ['id' => $chambeador->id_usuario]) }}'">
                <!-- Imagen de Cabecera (Rectángulo Azul) -->
                <div class="w-full h-32 bg-[#556096] rounded-sm mb-3 shadow-inner relative overflow-hidden">
                    <div class="absolute inset-0 opacity-20 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-white via-transparent to-transparent"></div>
                </div>

                <div class="flex items-start gap-3 mb-2">
                    <!-- Avatar Círculo (clicable) -->
                    <a href="{{ route('cliente.chambeador-perfil', ['id' => $chambeador->id_usuario]) }}"
                       class="w-10 h-10 rounded-full border border-gray-200 bg-gray-50 flex-shrink-0 overflow-hidden flex items-center justify-center hover:ring-2 hover:ring-blue-400 transition">
                        @if($chambeador->avatar)
                            <img src="{{ $chambeador->avatar }}" alt="{{ $chambeador->nombre_completo }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-blue-600 font-bold text-sm">{{ strtoupper(substr($chambeador->nombre_completo, 0, 1)) }}</span>
                        @endif
                    </a>
                    <div class="min-w-0">
                        <a href="{{ route('cliente.chambeador-perfil', ['id' => $chambeador->id_usuario]) }}"
                           class="font-bold text-sm leading-none truncate text-gray-900 hover:text-blue-600 transition block">
                            {{ $chambeador->nombre_completo }}
                        </a>
                        <p class="text-[10px] text-yellow-500 font-bold mt-1 uppercase tracking-wider flex items-center gap-1">
                            <i data-lucide="star" class="w-2.5 h-2.5 fill-current"></i>
                            Puntuación 
                            <span class="text-gray-400 font-medium normal-case ml-1">
                                {{ $chambeador->expediente->promedio_estrellas ?? '5.0' }}
                            </span>
                        </p>
                    </div>
                </div>

                <!-- Descripción -->
                <p class="text-[11px] leading-snug text-gray-600 mb-4 line-clamp-4 h-[60px]">
                    {{ $chambeador->descripcion ?: 'Este chambeador aún no ha añadido una descripción a su perfil profesional.' }}
                </p>

                <!-- Botón Contactar -->
                <div class="mt-auto">
                    <a href="{{ route('cliente.contactar-directo', ['id' => $chambeador->id_usuario]) }}"
                        class="w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-1.5 px-4 rounded-md text-xs shadow-sm transition-colors inline-block">
                        Contactar
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center bg-white rounded-xl border border-dashed border-gray-300">
                <i data-lucide="users" class="w-12 h-12 text-gray-300 mx-auto mb-3"></i>
                <p class="text-gray-500 font-medium">No se encontraron chambeadores disponibles en este momento.</p>
            </div>
        @endforelse
    </div>
@endsection