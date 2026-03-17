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
    @endphp

    {{-- Barra de búsqueda + filtros rápidos --}}
    <div class="mb-5 flex flex-wrap items-center gap-2">

        {{-- Buscador --}}
        <div class="relative flex-1 min-w-[200px]">
            <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"></i>
            <input id="search-input"
                   type="text"
                   placeholder="Buscar trabajo o categoría..."
                   class="w-full pl-9 pr-4 py-2 text-sm bg-white border border-gray-200 rounded-full shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-300 transition">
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
                class="px-4 py-2 bg-white text-gray-600 border border-gray-200 rounded-full text-sm font-medium whitespace-nowrap">
            Recientes
        </button>
    </div>

    {{-- Pills de categorías (clickeables) --}}
    <div class="mb-6 flex flex-wrap gap-2" id="category-pills">
        @foreach($categoriaConfig as $nombre => $cfg)
            @php $slug = $catSlug[$nombre] ?? 'general'; @endphp
            <button onclick="filterCategory('{{ $nombre }}')"
                    data-cat="{{ $nombre }}"
                    class="category-pill badge-{{ $slug }} inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold border-2 border-transparent cursor-pointer transition-all">
                <span class="btn-cat-{{ $slug }} w-2.5 h-2.5 rounded-full inline-block shadow-sm"></span>
                {{ $nombre }}
            </button>
        @endforeach
    </div>

    {{-- Grid de tarjetas --}}
    <div id="cards-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($solicitudes as $solicitud)
            @php
                $catNombre = $solicitud->categoria->nombre_servicio ?? 'General';
                $slug      = $catSlug[$catNombre] ?? 'general';
                $icon      = $catIcon[$slug] ?? 'briefcase';

                $miPropuesta = $solicitud->propuestas
                    ->where('id_tecnico_usuario', auth()->id())
                    ->whereIn('id_estatus_propuesta', [1, 2, 4, 5])
                    ->first();
                $yaPropuso = !is_null($miPropuesta);
            @endphp

            <div class="job-card card-{{ $slug }} bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-all flex flex-col h-full"
                 data-cat="{{ $catNombre }}"
                 data-titulo="{{ strtolower($solicitud->titulo_problema) }}"
                 data-desc="{{ strtolower($solicitud->descripcion_detallada) }}"
                 data-fecha="{{ $solicitud->fecha_creacion->toISOString() }}">

                <div class="p-5 flex-1">
                    {{-- Badge + timestamp --}}
                    <div class="flex justify-between items-center mb-4">
                        <span class="badge-{{ $slug }} inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold">
                            <i data-lucide="{{ $icon }}" class="w-3 h-3"></i>
                            {{ $catNombre }}
                        </span>
                        <span class="text-gray-400 text-xs">
                            {{ $solicitud->fecha_creacion->diffForHumans() }}
                        </span>
                    </div>

                    {{-- Título --}}
                    <h3 class="text-base font-bold text-gray-900 mb-2 line-clamp-1"
                        title="{{ $solicitud->titulo_problema }}">
                        {{ $solicitud->titulo_problema }}
                    </h3>

                    {{-- Descripción --}}
                    @php
                        $descripcionPura = Str::before($solicitud->descripcion_detallada, "\n\nFecha requerida:");
                        $fechaReqRaw = Str::after($solicitud->descripcion_detallada, "\n\nFecha requerida: ");
                        $fechaReqMatch = $fechaReqRaw;
                        
                        if (!empty($fechaReqRaw) && $fechaReqRaw !== $solicitud->descripcion_detallada) {
                            try {
                                $fechaReqMatch = \Carbon\Carbon::parse($fechaReqRaw)->locale('es')->translatedFormat('l d \d\e F, h:i A');
                            } catch (\Exception $e) {
                                $fechaReqMatch = $fechaReqRaw;
                            }
                        }
                    @endphp
                    <p class="text-gray-500 text-sm mb-4 line-clamp-3">
                        {{ $descripcionPura }}
                    </p>

                    {{-- Fecha Requerida (Separada) --}}
                    @if(!empty($fechaReqRaw) && $fechaReqRaw !== $solicitud->descripcion_detallada)
                        <div class="mb-4 bg-{{ $slug === 'general' ? 'gray' : ($slug === 'electricidad' || $slug === 'cerrajeria' || $slug === 'mecanica' ? 'orange' : ($slug === 'plomeria' || $slug === 'tecnologia' ? 'blue' : ($slug === 'jardineria' ? 'green' : ($slug === 'pintura' || $slug === 'cerrajeria' ? 'purple' : 'gray')))) }}-50 p-2.5 rounded-lg border border-{{ $slug === 'general' ? 'gray' : ($slug === 'electricidad' || $slug === 'cerrajeria' || $slug === 'mecanica' ? 'orange' : ($slug === 'plomeria' || $slug === 'tecnologia' ? 'blue' : ($slug === 'jardineria' ? 'green' : ($slug === 'pintura' || $slug === 'cerrajeria' ? 'purple' : 'gray')))) }}-100 flex items-center gap-2">
                            <i data-lucide="calendar-clock" class="w-4 h-4 loc-{{ $slug }}"></i>
                            <div class="flex flex-col">
                                <span class="text-[10px] uppercase font-black loc-{{ $slug }} tracking-wider leading-none">Llegada Requerida</span>
                                <span class="text-xs font-bold text-gray-800">{{ $fechaReqMatch }}</span>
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
                           class="btn-cat btn-cat-{{ $slug }} w-full font-bold py-2.5 px-4 rounded-lg text-center flex items-center justify-center gap-2 text-sm">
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

        {{-- Estado vacío del filtro JS (oculto por defecto) --}}
        <div id="no-filter-results" class="col-span-full py-16 text-center hidden">
            <div class="bg-gray-100 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4">
                <i data-lucide="filter-x" class="w-10 h-10 text-gray-400"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Sin resultados</h3>
            <p class="text-gray-500 mt-2 max-w-sm mx-auto">No hay trabajos que coincidan con tu búsqueda.</p>
            <button onclick="filterAll()" class="mt-4 px-5 py-2 bg-blue-600 text-white text-sm font-medium rounded-full hover:bg-blue-700 transition">Ver todos</button>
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
            pill.style.outline = isActive ? '2px solid currentColor' : '';
            pill.style.outlineOffset = isActive ? '2px' : '';
            pill.style.fontWeight   = isActive ? '700' : '';
            // No scale on hover as per previous request, but we can keep a subtle scale on active
            pill.style.transform    = isActive ? 'scale(1.03)' : '';
        });
    }

    /* ── Estado visual de botones (Todos/Recientes) ────── */
    function updateBtnTodosState(active) {
        const btn = document.getElementById('btn-todos');
        if (!btn) return;
        if (active) {
            btn.classList.add('bg-blue-600','text-white');
            btn.classList.remove('bg-white','text-gray-600','border','border-gray-200');
        } else {
            btn.classList.remove('bg-blue-600','text-white');
            btn.classList.add('bg-white','text-gray-600','border','border-gray-200');
        }
    }

    function updateBtnRecientesState(active) {
        const btn = document.getElementById('btn-recientes');
        if (!btn) return;
        if (active) {
            btn.classList.add('bg-blue-600','text-white');
            btn.classList.remove('bg-white','text-gray-600','border','border-gray-200');
        } else {
            btn.classList.remove('bg-blue-600','text-white');
            btn.classList.add('bg-white','text-gray-600','border','border-gray-200');
        }
    }
</script>
@endpush