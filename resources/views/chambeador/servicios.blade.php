@extends('layouts.chambeador')

@section('title', 'Servicios Disponibles')
@section('header-title', 'Servicios Disponibles')

{{-- ─── ESTILOS DE CATEGORÍAS (Sin expresiones Blade en CSS) ──────────────── --}}
@push('styles')
<style>
    /* Bordes izquierdos por categoría */
    .card-plomeria     { border-left: 4px solid #0284C7; }
    .card-electricidad { border-left: 4px solid #f59e0b; }
    .card-carpinteria  { border-left: 4px solid #b45309; }
    .card-albanileria  { border-left: 4px solid #475569; }
    .card-pintura      { border-left: 4px solid #7c3aed; }
    .card-jardineria   { border-left: 4px solid #22c55e; }
    .card-limpieza     { border-left: 4px solid #ec4899; }
    .card-mecanica     { border-left: 4px solid #f97316; }
    .card-tecnologia   { border-left: 4px solid #06b6d4; }
    .card-herreria     { border-left: 4px solid #6b7280; }
    .card-cerrajeria   { border-left: 4px solid #a855f7; }
    .card-general      { border-left: 4px solid #94a3b8; }

    /* Badges por categoría */
    .badge-plomeria     { background: #e0f2fe; color: #0369a1; }
    .badge-electricidad { background: #fef3c7; color: #92400e; }
    .badge-carpinteria  { background: #fef4e4; color: #78350f; }
    .badge-albanileria  { background: #f1f5f9; color: #334155; }
    .badge-pintura      { background: #ede9fe; color: #5b21b6; }
    .badge-jardineria   { background: #dcfce7; color: #15803d; }
    .badge-limpieza     { background: #fce7f3; color: #9d174d; }
    .badge-mecanica     { background: #fff0e6; color: #c2410c; }
    .badge-tecnologia   { background: #ccfbf1; color: #0f766e; }
    .badge-herreria     { background: #f8fafc; color: #475569; }
    .badge-cerrajeria   { background: #fef9c3; color: #92400e; }
    .badge-general      { background: #F3F4F6; color: #374151; }

    /* Botones por categoría */
    .btn-cat-plomeria     { background-color: #0284C7; }
    .btn-cat-electricidad { background-color: #D97706; }
    .btn-cat-carpinteria  { background-color: #92400E; }
    .btn-cat-albanileria  { background-color: #475569; }
    .btn-cat-pintura      { background-color: #7C3AED; }
    .btn-cat-jardineria   { background-color: #16A34A; }
    .btn-cat-limpieza     { background-color: #EC4899; }
    .btn-cat-mecanica     { background-color: #EA580C; }
    .btn-cat-tecnologia   { background-color: #0D9488; }
    .btn-cat-herreria     { background-color: #64748B; }
    .btn-cat-cerrajeria   { background-color: #B45309; }
    .btn-cat-general      { background-color: #6B7280; }

    /* Color de texto de ubicacion por categoría */
    .loc-plomeria     { color: #0369a1; }
    .loc-electricidad { color: #92400e; }
    .loc-carpinteria  { color: #78350f; }
    .loc-albanileria  { color: #334155; }
    .loc-pintura      { color: #5b21b6; }
    .loc-jardineria   { color: #15803d; }
    .loc-limpieza     { color: #9d174d; }
    .loc-mecanica     { color: #c2410c; }
    .loc-tecnologia   { color: #0f766e; }
    .loc-herreria     { color: #475569; }
    .loc-cerrajeria   { color: #92400e; }
    .loc-general      { color: #374151; }

    /* Monto cotización por categoría */
    .monto-plomeria     { color: #0369a1; }
    .monto-electricidad { color: #92400e; }
    .monto-carpinteria  { color: #78350f; }
    .monto-albanileria  { color: #334155; }
    .monto-pintura      { color: #5b21b6; }
    .monto-jardineria   { color: #15803d; }
    .monto-limpieza     { color: #9d174d; }
    .monto-mecanica     { color: #c2410c; }
    .monto-tecnologia   { color: #0f766e; }
    .monto-herreria     { color: #475569; }
    .monto-cerrajeria   { color: #92400e; }
    .monto-general      { color: #374151; }

    .btn-cat { color: #fff; }
</style>
@endpush

@section('content')

    @php
        /* Mapa nombre → slug CSS */
        $catSlug = [
            'Plomeria'     => 'plomeria',
            'Electricidad' => 'electricidad',
            'Carpinteria'  => 'carpinteria',
            'Albañileria'  => 'albanileria',
            'Pintura'      => 'pintura',
            'Jardineria'   => 'jardineria',
            'Limpieza'     => 'limpieza',
            'Mecanica'     => 'mecanica',
            'Tecnologia'   => 'tecnologia',
            'Herreria'     => 'herreria',
            'Cerrajeria'   => 'cerrajeria',
        ];

        $catIcon = [
            'plomeria'     => 'droplets',
            'electricidad' => 'zap',
            'carpinteria'  => 'hammer',
            'albanileria'  => 'layers',
            'pintura'      => 'paintbrush',
            'jardineria'   => 'leaf',
            'limpieza'     => 'sparkles',
            'mecanica'     => 'wrench',
            'tecnologia'   => 'monitor',
            'herreria'     => 'settings',
            'cerrajeria'   => 'key-round',
        ];

        $iconMap = [
            'Plomeria'    => ['icon' => 'droplets',   'color' => '#0284C7'],
            'Electricidad'=> ['icon' => 'zap',        'color' => '#D97706'],
            'Carpinteria' => ['icon' => 'hammer',     'color' => '#92400E'],
            'Albañileria' => ['icon' => 'layers',     'color' => '#475569'],
            'Pintura'     => ['icon' => 'paintbrush', 'color' => '#7C3AED'],
            'Jardineria'  => ['icon' => 'leaf',       'color' => '#16A34A'],
            'Limpieza'    => ['icon' => 'sparkles',   'color' => '#EC4899'],
            'Mecanica'    => ['icon' => 'wrench',     'color' => '#EA580C'],
            'Tecnologia'  => ['icon' => 'monitor',    'color' => '#0D9488'],
            'Herreria'    => ['icon' => 'settings',   'color' => '#64748B'],
            'Cerrajeria'  => ['icon' => 'key-round',  'color' => '#B45309'],
        ];
    @endphp

    {{-- Barra de búsqueda + filtros rápidos --}}
    <div class="mb-5 flex flex-wrap items-center gap-2">

        {{-- Buscador --}}
        <div class="relative flex-1 min-w-[200px]">
            <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"></i>
            <input id="search-input"
                   type="text"
                   placeholder="Buscar trabajo o categoría..."
                   class="w-full pl-9 pr-4 py-2 text-sm bg-white border border-gray-200 rounded-full shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-300 transition dark:bg-slate-800 dark:border-slate-700 dark:text-white dark:placeholder-slate-400 dark:focus:ring-blue-500">
        </div>

        {{-- Botón Todos --}}
        <button id="btn-todos"
                onclick="filterAll()"
                class="px-4 py-2 bg-blue-600 text-white rounded-full text-sm font-medium whitespace-nowrap shadow-sm">
            Todos
        </button>

        {{-- Botón Recientes --}}
        <button id="btn-recientes"
                onclick="filterRecientes()"
                class="px-4 py-2 bg-white text-gray-600 border border-gray-200 rounded-full text-sm font-medium whitespace-nowrap dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300">
            Recientes
        </button>
    </div>

    {{-- Pills de categorías (clickeables) --}}
    <div class="mb-6 flex flex-nowrap overflow-x-auto gap-2 pb-3 [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none]" id="category-pills">
        @foreach($categoriaConfig as $nombre => $cfg)
            @php $catCfg = $iconMap[$nombre] ?? ['icon' => 'briefcase', 'color' => '#6b7280']; @endphp
            <button onclick="filterCategory('{{ $nombre }}')"
                    data-cat="{{ $nombre }}"
                    class="category-pill flex items-center gap-2 px-4 py-2.5 rounded-xl border-2 transition-all duration-200 bg-white border-gray-100 text-gray-600 hover:border-blue-200 hover:scale-[1.02] active:scale-95 shadow-sm dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300 dark:hover:border-blue-500/50 cursor-pointer">
                <i data-lucide="{{ $catCfg['icon'] }}" class="w-4 h-4 flex-shrink-0" style="color: {{ $catCfg['color'] }}"></i>
                <span class="text-xs font-bold whitespace-nowrap">{{ $nombre }}</span>
            </button>
        @endforeach
    </div>

    {{-- Grid de tarjetas --}}
    <div id="cards-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 pb-28 md:pb-12">
        @forelse($solicitudes as $solicitud)
            @php
                $catNombre = $solicitud->categoria->nombre_servicio ?? 'General';
                $slug      = $catSlug[$catNombre] ?? 'general';
                $catCfg    = $iconMap[$catNombre] ?? ['icon' => 'briefcase', 'color' => '#6b7280'];
                $icon      = $catCfg['icon'];
                $color     = $catCfg['color'];

                $miPropuesta = $solicitud->propuestas
                    ->where('id_tecnico_usuario', auth()->id())
                    ->whereIn('id_estatus_propuesta', [1, 2, 4, 5])
                    ->first();
                $yaPropuso = !is_null($miPropuesta);

                // Lógica de descripción y fecha (Movida aquí para que los data-attributes la tengan)
                $descripcionPura = \Illuminate\Support\Str::before($solicitud->descripcion_detallada, "\n\nFecha requerida:");
                $fechaReqRaw = \Illuminate\Support\Str::after($solicitud->descripcion_detallada, "\n\nFecha requerida: ");
                $fechaReqMatch = $fechaReqRaw;
                
                if (!empty($fechaReqRaw) && $fechaReqRaw !== $solicitud->descripcion_detallada) {
                    try {
                        $fechaReqMatch = \Carbon\Carbon::parse($fechaReqRaw)->locale('es')->translatedFormat('l d \d\e F, h:i A');
                    } catch (\Exception $e) {
                        $fechaReqMatch = $fechaReqRaw;
                    }
                }
            @endphp

            <div id="job-{{ $solicitud->id_solicitud }}"
                 class="job-card card-{{ $slug }} bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-all flex flex-col h-full cursor-pointer dark:bg-slate-800 dark:border-slate-700"
                 onclick="openJobModal(this)"
                 data-cat="{{ $catNombre }}"
                 data-slug="{{ $slug }}"
                 data-icon="{{ $icon }}"
                 data-color="{{ $color }}"
                 data-titulo="{{ $solicitud->titulo_problema }}"
                 data-desc="{{ $solicitud->descripcion_detallada }}"
                 data-fecha="{{ $solicitud->fecha_creacion->toISOString() }}"
                 data-fecha-humana="{{ $solicitud->fecha_creacion->diffForHumans() }}"
                 data-fecha-req="{{ $fechaReqMatch ?? '' }}"
                 data-ubicacion="{{ $solicitud->cliente->ubicacion_nombre ?? 'Ubicación proporcionada' }}"
                 data-cliente-nombre="{{ $solicitud->cliente->nombre_completo ?? 'Usuario' }}"
                 data-cliente-avatar="{{ $solicitud->cliente->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($solicitud->cliente->nombre_completo ?? 'U') . '&color=7F9CF5&background=EBF4FF' }}"
                 data-cliente-url="{{ route('chambeador.cliente.perfil', ['id' => $solicitud->cliente->id_usuario ?? 0, 'solicitud' => $solicitud->id_solicitud, 'from' => 'buscar']) }}"
                 data-action-url="{{ $yaPropuso ? route('chambeador.chat.iniciar', $solicitud->id_solicitud) : route('chambeador.generarpropuesta', $solicitud->id_solicitud) }}"
                 data-action-text="{{ $yaPropuso ? 'Ver Chat / Cotización' : 'Enviar Propuesta' }}"
                 data-action-icon="{{ $yaPropuso ? 'message-circle' : 'send' }}"
                 data-monto="{{ $yaPropuso ? '$' . number_format($miPropuesta->monto_presupuestado, 2) : '' }}">

                <div class="p-5 flex-1">
                    {{-- Badge + timestamp --}}
                    <div class="flex justify-between items-center mb-4">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border-2 transition-all duration-200 bg-white border-gray-100 text-gray-600 shadow-sm dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300">
                            <i data-lucide="{{ $icon }}" class="w-3 h-3" style="color: {{ $color }}"></i>
                            <span class="text-[10px] font-bold whitespace-nowrap">{{ $catNombre }}</span>
                        </span>
                        <span class="text-gray-400 text-xs dark:text-slate-500">
                            {{ $solicitud->fecha_creacion->diffForHumans() }}
                        </span>
                    </div>

                    {{-- Título --}}
                    <h3 class="text-base font-bold text-gray-900 mb-2 line-clamp-1 dark:text-white"
                        title="{{ $solicitud->titulo_problema }}">
                        {{ $solicitud->titulo_problema }}
                    </h3>

                    {{-- Descripción --}}
                    <p class="text-gray-500 text-sm mb-4 line-clamp-3 dark:text-slate-400">
                        {{ $descripcionPura }}
                    </p>

                    {{-- Fecha Requerida (Separada) --}}
                    @if(!empty($fechaReqRaw) && $fechaReqRaw !== $solicitud->descripcion_detallada)
                        <div class="mb-4 bg-{{ $slug === 'general' ? 'gray' : ($slug === 'electricidad' || $slug === 'cerrajeria' || $slug === 'mecanica' ? 'orange' : ($slug === 'plomeria' || $slug === 'tecnologia' ? 'blue' : ($slug === 'jardineria' ? 'green' : ($slug === 'pintura' || $slug === 'cerrajeria' ? 'purple' : 'gray')))) }}-50 p-2.5 rounded-lg border border-{{ $slug === 'general' ? 'gray' : ($slug === 'electricidad' || $slug === 'cerrajeria' || $slug === 'mecanica' ? 'orange' : ($slug === 'plomeria' || $slug === 'tecnologia' ? 'blue' : ($slug === 'jardineria' ? 'green' : ($slug === 'pintura' || $slug === 'cerrajeria' ? 'purple' : 'gray')))) }}-100 flex items-center gap-2 dark:bg-slate-700/30 dark:border-slate-600/50">
                            <i data-lucide="calendar-clock" class="w-4 h-4 loc-{{ $slug }}"></i>
                            <div class="flex flex-col">
                                <span class="text-[10px] uppercase font-black loc-{{ $slug }} tracking-wider leading-none">Llegada Requerida</span>
                                <span class="text-xs font-bold text-gray-800 dark:text-gray-200">{{ $fechaReqMatch }}</span>
                            </div>
                        </div>
                    @endif

                    {{-- Ubicación --}}
                    <div class="loc-{{ $slug }} flex items-center gap-1.5 text-sm">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5 flex-shrink-0"></i>
                        <span class="truncate text-xs">{{ $solicitud->cliente->ubicacion_nombre ?? 'Ubicación proporcionada' }}</span>
                    </div>
                </div>

                {{-- Botón de acción --}}
                <div class="px-5 pb-5 pt-3">
                    @if($yaPropuso)
                        <div class="flex flex-col gap-1.5">
                            <a href="{{ route('chambeador.chat.iniciar', $solicitud->id_solicitud) }}"
                               onclick="event.stopPropagation()"
                               class="btn-cat btn-cat-{{ $slug }} w-full font-bold py-2.5 px-4 rounded-lg text-center flex items-center justify-center gap-2 text-sm">
                                <i data-lucide="message-circle" class="w-4 h-4"></i>
                                <span>Ver Chat / Cotización</span>
                            </a>
                            <p class="monto-{{ $slug }} text-xs text-center font-semibold">
                                Cotización: ${{ number_format($miPropuesta->monto_presupuestado, 2) }}
                            </p>
                        </div>
                    @else
                        <a href="{{ route('chambeador.generarpropuesta', $solicitud->id_solicitud) }}"
                           onclick="event.stopPropagation()"
                           class="btn-cat btn-cat-{{ $slug }} w-full font-bold py-2.5 px-4 rounded-lg text-center flex items-center justify-center gap-2 text-sm">
                            <i data-lucide="send" class="w-4 h-4"></i>
                            <span>Enviar Propuesta</span>
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center">
                <div class="bg-gray-100 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4 dark:bg-slate-800">
                    <i data-lucide="search-x" class="w-10 h-10 text-gray-400 dark:text-slate-500"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">No hay chambitas disponibles</h3>
                <p class="text-gray-500 mt-2 max-w-sm mx-auto dark:text-slate-400">Vuelve a intentar más tarde o cambia tus filtros.</p>
            </div>
        @endforelse

        {{-- Estado vacío del filtro JS (oculto por defecto) --}}
        <div id="no-filter-results" class="col-span-full py-16 text-center hidden">
            <div class="bg-gray-100 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4 dark:bg-slate-800">
                <i data-lucide="filter-x" class="w-10 h-10 text-gray-400 dark:text-slate-500"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Sin resultados</h3>
            <p class="text-gray-500 mt-2 max-w-sm mx-auto dark:text-slate-400">No hay trabajos que coincidan con tu búsqueda.</p>
            <button onclick="filterAll()" class="mt-4 px-5 py-2 bg-blue-600 text-white text-sm font-medium rounded-full hover:bg-blue-700 transition dark:hover:bg-blue-500">Ver todos</button>
        </div>
    </div>
    
    {{-- Modal de Detalles de la Chamba --}}
    <div id="job-detail-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm transition-opacity duration-300 opacity-0">
        <div class="bg-white rounded-3xl w-full max-w-lg overflow-hidden shadow-2xl transform transition-transform duration-300 scale-95 flex flex-col max-h-[90vh] dark:bg-slate-900">
            {{-- Header del Modal --}}
            <div id="modal-header" class="p-6 pb-4 flex justify-between items-start relative">
                <div class="flex-1">
                    <span id="modal-badge" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border-2 transition-all duration-200 bg-white border-gray-100 text-gray-600 shadow-sm dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300 mb-3 w-max">
                        <span id="modal-icon-container"></span>
                        <span id="modal-cat-name" class="text-[10px] font-bold whitespace-nowrap"></span>
                    </span>
                    <h2 id="modal-title" class="text-xl font-black text-gray-900 leading-tight dark:text-white"></h2>
                </div>
                <button onclick="closeJobModal()" class="p-2 hover:bg-gray-100 rounded-full transition-colors ml-2 dark:hover:bg-slate-800">
                    <i data-lucide="x" class="w-5 h-5 text-gray-500 dark:text-slate-400"></i>
                </button>
            </div>

            {{-- Contenido Scrollable --}}
            <div class="p-6 pt-0 overflow-y-auto custom-scrollbar flex-1">
                {{-- Info del Cliente --}}
                <a id="modal-client-link" href="#" class="flex items-center justify-between mb-6 p-4 bg-gray-50 rounded-2xl border border-gray-100 hover:bg-gray-100 transition-colors cursor-pointer group dark:bg-slate-800 dark:border-slate-700 dark:hover:bg-slate-700">
                    <div class="flex items-center gap-3">
                        <img id="modal-client-avatar" src="" alt="" class="w-12 h-12 rounded-xl object-cover shadow-sm bg-white dark:bg-slate-700">
                        <div>
                            <p class="text-[10px] uppercase font-black text-gray-400 tracking-wider leading-none mb-1 dark:text-slate-500">Publicado por</p>
                            <p id="modal-client-name" class="text-sm font-bold text-gray-800 group-hover:text-blue-600 transition-colors dark:text-white dark:group-hover:text-blue-400"></p>
                            <p id="modal-post-date" class="text-[10px] text-gray-500 dark:text-slate-400"></p>
                        </div>
                    </div>
                    <i data-lucide="chevron-right" class="w-5 h-5 text-gray-400 group-hover:text-blue-500 transition-colors dark:text-slate-500"></i>
                </a>

                {{-- Descripción Completa --}}
                <div class="mb-6">
                    <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-3 dark:text-slate-500">Descripción del trabajo</h4>
                    <p id="modal-description" class="text-gray-700 text-sm leading-relaxed whitespace-pre-line dark:text-slate-300"></p>
                </div>

                {{-- Detalles Extra (Fecha/Ubicación) --}}
                <div class="grid grid-cols-1 gap-3">
                    <div id="modal-date-container" class="p-3 rounded-2xl border flex items-center gap-3">
                        <i data-lucide="calendar-clock" class="w-5 h-5"></i>
                        <div>
                            <p class="text-[10px] uppercase font-black tracking-wider leading-none mb-0.5">Llegada Requerida</p>
                            <p id="modal-req-date" class="text-xs font-bold text-gray-800 dark:text-gray-200"></p>
                        </div>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-2xl border border-gray-100 flex items-center gap-3 dark:bg-slate-800 dark:border-slate-700">
                        <i data-lucide="map-pin" class="w-5 h-5 text-gray-400 dark:text-slate-500"></i>
                        <div>
                            <p class="text-[10px] uppercase font-black text-gray-400 tracking-wider leading-none mb-0.5 dark:text-slate-500">Ubicación</p>
                            <p id="modal-location" class="text-xs font-bold text-gray-800 dark:text-gray-200"></p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer con Acción --}}
            <div class="p-6 bg-gray-50 border-t border-gray-100 dark:bg-slate-800 dark:border-slate-700">
                <div id="modal-monto-container" class="mb-3 text-center hidden">
                    <p id="modal-monto-text" class="text-xs font-bold"></p>
                </div>
                <a id="modal-action-btn" href="" class="w-full font-bold py-4 px-6 rounded-2xl text-center flex items-center justify-center gap-3 text-white transition-all transform hover:scale-[1.02] active:scale-95 shadow-lg">
                    <span id="modal-action-icon-container"></span>
                    <span id="modal-action-text"></span>
                </a>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    let activeCategory = 'TODOS';

    /* ── Al cargar la página ── */
    document.addEventListener('DOMContentLoaded', function() {
        // Inicializar iconos lucide
        if (window.lucide) {
            window.lucide.createIcons();
        }

        // Revisar si hay una categoría en la URL
        const urlParams = new URLSearchParams(window.location.search);
        const catParam = urlParams.get('cat');
        if (catParam) {
            filterCategory(catParam);
        }

        // Escucha el buscador (escritura en tiempo real)
        const searchInput = document.getElementById('search-input');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                if (this.value) {
                    activeCategory = 'TODOS';
                    updatePillState(null);
                    updateBtnTodosState(false);
                    updateBtnRecientesState(false);
                }
                applyFilter();
            });
        }
    });

    /* ── Actualizar todos los enlaces de la página para incluir el filtro actual ── */
    function updateLinksWithCategory() {
        const cards = document.querySelectorAll('.job-card');
        cards.forEach(card => {
            const links = card.querySelectorAll('a');
            links.forEach(link => {
                try {
                    let url = new URL(link.href, window.location.origin);
                    if (activeCategory !== 'TODOS') {
                        url.searchParams.set('cat', activeCategory);
                    } else {
                        url.searchParams.delete('cat');
                    }
                    link.href = url.toString();
                } catch (e) {
                    // Ignorar errores en URLs raras (javascript:void(0), etc)
                }
            });
        });
    }

    /* ── Filtrar por categoría (pill) ─────────────────── */
    function filterCategory(catName) {
        activeCategory = catName;
        const searchInput = document.getElementById('search-input');
        if (searchInput) searchInput.value = '';
        
        applyFilter();
        updatePillState(catName);
        updateBtnTodosState(false);
        updateBtnRecientesState(false);
        updateLinksWithCategory();
    }

    /* ── Mostrar todos ────────────────────────────────── */
    function filterAll() {
        activeCategory = 'TODOS';
        const searchInput = document.getElementById('search-input');
        if (searchInput) searchInput.value = '';
        
        applyFilter();
        updatePillState(null);
        updateBtnTodosState(true);
        updateBtnRecientesState(false);
        updateLinksWithCategory();
    }

    /* ── Filtrar recientes (últimas 24 horas) ─────────── */
    function filterRecientes() {
        activeCategory = 'TODOS';
        const searchInput = document.getElementById('search-input');
        if (searchInput) searchInput.value = '';

        const hace24h = Date.now() - (24 * 60 * 60 * 1000);
        document.querySelectorAll('.job-card').forEach(card => {
            const fechaPublicacion = new Date(card.dataset.fecha).getTime();
            card.style.display = fechaPublicacion >= hace24h ? '' : 'none';
        });
        
        updatePillState(null);
        updateBtnTodosState(false);
        updateBtnRecientesState(true);
        updateLinksWithCategory();
        checkEmpty();
    }

    /* ── Lógica principal de filtrado ─────────────────── */
    function applyFilter() {
        const searchInput = document.getElementById('search-input');
        const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
        const cards = document.querySelectorAll('.job-card');

        cards.forEach(card => {
            const cat    = card.dataset.cat    || '';
            const titulo = card.dataset.titulo || '';
            const desc   = card.dataset.desc   || '';

            const matchCat    = activeCategory === 'TODOS' || cat === activeCategory;
            const matchSearch = !query
                || titulo.includes(query)
                || cat.toLowerCase().includes(query)
                || desc.includes(query);

            card.style.display = (matchCat && matchSearch) ? '' : 'none';
        });

        checkEmpty();
    }

    /* ── Mostrar/ocultar mensaje sin resultados ────────── */
    function checkEmpty() {
        const visible = Array.from(document.querySelectorAll('.job-card'))
            .filter(c => c.style.display !== 'none').length;
        const noResults = document.getElementById('no-filter-results');
        if (noResults) {
            noResults.classList.toggle('hidden', visible > 0);
        }
    }

    /* ── Estado visual de las pills ────────────────────── */
    function updatePillState(activeCat) {
        document.querySelectorAll('.category-pill').forEach(pill => {
            const isActive = pill.dataset.cat === activeCat;
            if (isActive) {
                pill.classList.add('border-blue-500', 'shadow-md', 'dark:border-blue-400', 'bg-blue-50', 'dark:bg-slate-700');
                pill.classList.remove('border-gray-100', 'dark:border-slate-700', 'bg-white', 'dark:bg-slate-800');
            } else {
                pill.classList.remove('border-blue-500', 'shadow-md', 'dark:border-blue-400', 'bg-blue-50', 'dark:bg-slate-700');
                pill.classList.add('border-gray-100', 'dark:border-slate-700', 'bg-white', 'dark:bg-slate-800');
            }
        });
    }

    /* ── Estado visual de botones (Todos/Recientes) ────── */
    function updateBtnTodosState(active) {
        const btn = document.getElementById('btn-todos');
        if (!btn) return;
        if (active) {
            btn.classList.add('bg-blue-600','text-white');
            btn.classList.remove('bg-white','text-gray-600','border','border-gray-200','dark:bg-slate-800','dark:border-slate-700','dark:text-slate-300');
        } else {
            btn.classList.remove('bg-blue-600','text-white');
            btn.classList.add('bg-white','text-gray-600','border','border-gray-200','dark:bg-slate-800','dark:border-slate-700','dark:text-slate-300');
        }
    }

    function updateBtnRecientesState(active) {
        const btn = document.getElementById('btn-recientes');
        if (!btn) return;
        if (active) {
            btn.classList.add('bg-blue-600','text-white');
            btn.classList.remove('bg-white','text-gray-600','border','border-gray-200','dark:bg-slate-800','dark:border-slate-700','dark:text-slate-300');
        } else {
            btn.classList.remove('bg-blue-600','text-white');
            btn.classList.add('bg-white','text-gray-600','border','border-gray-200','dark:bg-slate-800','dark:border-slate-700','dark:text-slate-300');
        }
    }

    /* ── Lógica del Modal ─────────────────────────────── */
    const modal = document.getElementById('job-detail-modal');
    const modalContent = modal.querySelector('.transform');

    function openJobModal(card) {
        const data = card.dataset;
        const slug = data.slug;
        
        // Elementos del modal
        const badge = document.getElementById('modal-badge');
        const icon = document.getElementById('modal-icon');
        const catName = document.getElementById('modal-cat-name');
        const title = document.getElementById('modal-title');
        const desc = document.getElementById('modal-description');
        const clientAvatar = document.getElementById('modal-client-avatar');
        const clientName = document.getElementById('modal-client-name');
        const postDate = document.getElementById('modal-post-date');
        const loc = document.getElementById('modal-location');
        const reqDate = document.getElementById('modal-req-date');
        const dateContainer = document.getElementById('modal-date-container');
        const actionBtn = document.getElementById('modal-action-btn');
        const actionIcon = document.getElementById('modal-action-icon');
        const actionText = document.getElementById('modal-action-text');
        const montoContainer = document.getElementById('modal-monto-container');
        const montoText = document.getElementById('modal-monto-text');

        // Poblar datos
        catName.textContent = data.cat;
        title.textContent = data.titulo;
        desc.textContent = data.desc;
        clientAvatar.src = data.clienteAvatar;
        clientName.textContent = data.clienteNombre;
        postDate.textContent = `Publicado ${data.fechaHumana}`;
        loc.textContent = data.ubicacion;
        
        if (data.fechaReq) {
            reqDate.textContent = data.fechaReq;
            dateContainer.classList.remove('hidden');
            dateContainer.className = `p-3 bg-${slug}-50 rounded-2xl border border-${slug}-100 flex items-center gap-3`;
            
            // Fix: Re-query icon inside container safely (might be i or svg)
            const dateIcon = dateContainer.querySelector('i, svg');
            if (dateIcon) {
                dateIcon.setAttribute('class', `w-5 h-5 loc-${slug}`);
            }
        } else {
            dateContainer.classList.add('hidden');
        }

        // Colores y Iconos dinámicos
        badge.className = `badge-${slug} inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold mb-3`;
        
        // Fix: Use containers to avoid losing IDs during Lucide replacement
        const iconContainer = document.getElementById('modal-icon-container');
        if (iconContainer) {
            iconContainer.innerHTML = `<i data-lucide="${data.icon}" class="w-3 h-3" style="color: ${data.color || '#6b7280'}"></i>`;
        }
        
        document.getElementById('modal-client-link').href = data.clienteUrl;
        
        actionBtn.href = data.actionUrl;
        actionBtn.className = `w-full font-bold py-4 px-6 rounded-2xl text-center flex items-center justify-center gap-3 text-white transition-all transform hover:scale-[1.02] active:scale-95 shadow-lg btn-cat-${slug}`;
        
        const actionIconContainer = document.getElementById('modal-action-icon-container');
        if (actionIconContainer) {
            actionIconContainer.innerHTML = `<i data-lucide="${data.actionIcon}" class="w-5 h-5"></i>`;
        }

        actionText.textContent = data.actionText;

        if (data.monto) {
            montoContainer.classList.remove('hidden');
            montoText.textContent = `Cotización: ${data.monto}`;
            montoText.className = `text-xs font-bold monto-${slug}`;
        } else {
            montoContainer.classList.add('hidden');
        }

        // Mostrar modal
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            modal.classList.add('opacity-100');
            modalContent.classList.remove('scale-95');
            modalContent.classList.add('scale-100');
        }, 10);

        if (window.lucide) window.lucide.createIcons();
    }

    function closeJobModal() {
        modal.classList.add('opacity-0');
        modal.classList.remove('opacity-100');
        modalContent.classList.add('scale-95');
        modalContent.classList.remove('scale-100');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

    // Cerrar al hacer clic fuera
    modal.addEventListener('click', function(e) {
        if (e.target === modal) closeJobModal();
    });
</script>
@endpush