@extends('layouts.cliente')

@section('title', 'Chambeadores Cercanos')

@php
    $iconMap = [
        'Plomeria'    => ['icon' => 'droplets',   'color' => '#0284C7', 'bg' => '#e0f2fe'],
        'Electricidad'=> ['icon' => 'zap',        'color' => '#D97706', 'bg' => '#fef3c7'],
        'Carpinteria' => ['icon' => 'hammer',     'color' => '#92400E', 'bg' => '#fef4e4'],
        'Albañileria' => ['icon' => 'layers',     'color' => '#475569', 'bg' => '#f1f5f9'],
        'Pintura'     => ['icon' => 'paintbrush', 'color' => '#7C3AED', 'bg' => '#ede9fe'],
        'Jardineria'  => ['icon' => 'leaf',       'color' => '#16A34A', 'bg' => '#dcfce7'],
        'Limpieza'    => ['icon' => 'sparkles',   'color' => '#EC4899', 'bg' => '#fce7f3'],
        'Mecanica'    => ['icon' => 'wrench',     'color' => '#EA580C', 'bg' => '#fff0e6'],
        'Tecnologia'  => ['icon' => 'monitor',    'color' => '#0D9488', 'bg' => '#ccfbf1'],
        'Herreria'    => ['icon' => 'settings',   'color' => '#64748B', 'bg' => '#f8fafc'],
        'Cerrajeria'  => ['icon' => 'key-round',  'color' => '#B45309', 'bg' => '#fef9c3'],
    ];

    $selectedId = request('categoria_id');
@endphp

@section('content')
    <!-- Sección de Filtros por Oficio -->
    <div class="mb-8">
        <h2 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4 px-1 dark:text-slate-300">Filtrar por Oficio</h2>
        <div class="flex items-center gap-3 overflow-x-auto pb-4 -mx-1 px-1 scrollbar-hide no-scrollbar" style="-ms-overflow-style: none; scrollbar-width: none;">
            <!-- Opción: Todos -->
            <a href="{{ route('cliente.chambitas-cercanas') }}" 
               class="flex-shrink-0 flex items-center gap-2 px-4 py-2 rounded-xl border-2 transition-all duration-200 
               {{ !$selectedId ? 'bg-blue-600 border-blue-600 text-white shadow-md' : 'bg-white border-gray-100 text-gray-600 hover:border-blue-200 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300 dark:hover:border-blue-500/50' }}">
                <i data-lucide="grid" class="w-4 h-4 {{ !$selectedId ? 'text-white' : 'text-gray-400 dark:text-slate-500' }}"></i>
                <span class="text-xs font-bold whitespace-nowrap">Todos</span>
            </a>

            @foreach($categorias as $cat)
                @php 
                    $cfg = $iconMap[$cat->nombre_servicio] ?? ['icon' => 'briefcase', 'color' => '#6B7280', 'bg' => '#F3F4F6'];
                    $isActive = $selectedId == $cat->id_categoria;
                @endphp
                <a href="{{ route('cliente.chambitas-cercanas', ['categoria_id' => $cat->id_categoria]) }}" 
                   class="flex-shrink-0 flex items-center gap-2 px-4 py-2 rounded-xl border-2 transition-all duration-200 
                   {{ $isActive ? 'bg-blue-600 border-blue-600 text-white shadow-md' : 'bg-white border-gray-100 text-gray-600 hover:border-blue-200 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300 dark:hover:border-blue-500/50' }}">
                    <i data-lucide="{{ $cfg['icon'] }}" class="w-4 h-4 {{ $isActive ? 'text-white' : '' }}" style="{{ !$isActive ? 'color:'.$cfg['color'] : '' }}"></i>
                    <span class="text-xs font-bold whitespace-nowrap">{{ $cat->nombre_servicio }}</span>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Resultados -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 pb-32 md:pb-12">
        @forelse($chambeadores as $chambeador)
            <div class="flex flex-col bg-white p-4 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 group cursor-pointer dark:bg-slate-800 dark:border-slate-700" 
                 onclick="if(!event.target.closest('a')) window.location='{{ route('cliente.chambeador-perfil', ['id' => $chambeador->id_usuario]) }}'">
                
                <!-- Imagen de Cabecera (Rectángulo con degradado suave) -->
                <div class="w-full h-24 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl mb-3 relative overflow-hidden dark:from-blue-700 dark:to-indigo-900">
                    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-white via-transparent to-transparent"></div>
                    <div class="absolute -right-4 -bottom-4 w-20 h-20 bg-white/10 rounded-full blur-2xl"></div>
                </div>

                <div class="flex items-start gap-3 mb-3">
                    <!-- Avatar Círculo -->
                    <a href="{{ route('cliente.chambeador-perfil', ['id' => $chambeador->id_usuario]) }}"
                       class="w-12 h-12 rounded-2xl border-2 border-white bg-gray-50 flex-shrink-0 overflow-hidden flex items-center justify-center shadow-md group-hover:scale-105 transition-transform duration-300 -mt-10 relative z-10 dark:border-slate-800 dark:bg-slate-700">
                        @if($chambeador->avatar)
                            <img src="{{ $chambeador->avatar }}" alt="{{ $chambeador->nombre_completo }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-blue-100 flex items-center justify-center dark:bg-blue-900/50">
                                <span class="text-blue-600 font-bold text-lg dark:text-blue-400">{{ strtoupper(substr($chambeador->nombre_completo, 0, 1)) }}</span>
                            </div>
                        @endif
                    </a>
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('cliente.chambeador-perfil', ['id' => $chambeador->id_usuario]) }}"
                           class="font-bold text-sm leading-tight truncate text-gray-900 group-hover:text-blue-600 transition block dark:text-white dark:group-hover:text-blue-400">
                            {{ $chambeador->nombre_completo }}
                        </a>
                        <div class="flex items-center gap-1 mt-0.5">
                            <i data-lucide="star" class="w-3 h-3 text-yellow-500 fill-current"></i>
                            <span class="text-[11px] font-bold text-gray-700 dark:text-slate-300">
                                {{ number_format($chambeador->promedio_real ?? 0, 1) }}
                            </span>
                            <span class="text-[10px] text-gray-400 dark:text-slate-500">Rating</span>
                        </div>
                    </div>
                </div>

                <!-- Oficios (Badges con estilo de filtro) -->
                <div class="flex flex-nowrap overflow-x-auto gap-2 mb-3 min-h-[24px] pb-1 no-scrollbar" style="-ms-overflow-style: none; scrollbar-width: none;">
                    @foreach($chambeador->categorias as $cat)
                        @php $catCfg = $iconMap[$cat->nombre_servicio] ?? ['icon' => 'briefcase', 'color' => '#6b7280']; @endphp
                        <span class="flex-shrink-0 flex items-center gap-1.5 px-3 py-1.5 rounded-full border bg-white border-gray-100 text-gray-600 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300">
                            <i data-lucide="{{ $catCfg['icon'] }}" class="w-3.5 h-3.5" style="color: {{ $catCfg['color'] }}"></i>
                            <span class="text-[11px] font-bold whitespace-nowrap">{{ $cat->nombre_servicio }}</span>
                        </span>
                    @endforeach
                </div>

                <!-- Descripción -->
                <p class="text-[11px] leading-snug text-gray-500 mb-4 line-clamp-3 h-[45px] dark:text-slate-400">
                    {{ $chambeador->descripcion ?: 'Este chambeador aún no ha añadido una descripción profesional.' }}
                </p>

                <!-- Botón Contactar -->
                <div class="mt-auto">
                    <a href="{{ route('cliente.contactar-directo', ['id' => $chambeador->id_usuario]) }}"
                        class="w-full text-center bg-gray-900 group-hover:bg-blue-600 text-white font-bold py-2 rounded-xl text-xs shadow-sm transition-all duration-300 block dark:bg-slate-900 dark:border dark:border-slate-700 dark:group-hover:bg-blue-600">
                        Contactar Ahora
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center bg-white rounded-3xl border border-dashed border-gray-200 dark:bg-slate-800 dark:border-slate-700">
                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 dark:bg-slate-900">
                    <i data-lucide="users" class="w-8 h-8 text-gray-300 dark:text-slate-600"></i>
                </div>
                <h3 class="text-gray-900 font-bold mb-1 dark:text-white">Sin resultados</h3>
                <p class="text-gray-500 text-xs px-6 dark:text-slate-400">No se encontraron chambeadores con este oficio en tu zona.</p>
                <a href="{{ route('cliente.chambitas-cercanas') }}" class="mt-4 text-blue-600 font-bold text-xs inline-block dark:text-blue-400">Ver todos</a>
            </div>
        @endforelse
    </div>

    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
    </style>
@endsection