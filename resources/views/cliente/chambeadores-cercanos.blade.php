@extends('layouts.cliente')

@section('title', 'Perfil Detallado')

@section('content')
    <div class="max-w-5xl mx-auto flex flex-col md:flex-row gap-12 items-start justify-center pt-4">

        <!-- Tarjeta de Perfil (Izquierda) -->
        <div class="w-full md:w-80 flex flex-col items-center">
            <div class="relative z-10 -mb-24">
                <div class="w-56 h-56 bg-white rounded-full border-4 border-[#E69E2E] shadow-xl flex items-center justify-center overflow-hidden dark:bg-slate-800 dark:border-slate-700">
                    @if($chambeador->avatar)
                        <img src="{{ $chambeador->avatar }}" alt="{{ $chambeador->nombre_completo }}" class="w-full h-full object-cover">
                    @else
                        <div class="flex flex-col items-center justify-center">
                            <i data-lucide="user" class="w-20 h-20 text-gray-300 dark:text-slate-600"></i>
                            <span class="text-gray-400 font-bold dark:text-slate-500">{{ strtoupper(substr($chambeador->nombre_completo, 0, 1)) }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-[#E69E2E] w-full pt-28 pb-8 px-8 rounded-2xl shadow-xl text-black dark:bg-slate-800 dark:border dark:border-orange-500/30 dark:text-white">
                <div class="text-center mb-6">
                    <h2 class="text-xl font-black mb-1 leading-tight">{{ $chambeador->nombre_completo }}</h2>

                    {{-- ✅ Promedio general REAL --}}
                    @php $promedioMostrar = $promedioGeneral > 0 ? $promedioGeneral : 0; @endphp
                    <h3 class="text-4xl font-bold">{{ number_format($promedioMostrar, 1) }}</h3>
                    <div class="flex justify-center gap-1 mt-1">
                        @php $ratingRedondo = round($promedioMostrar); @endphp
                        @for($i = 1; $i <= 5; $i++)
                            <i data-lucide="star"
                                class="{{ $i <= $ratingRedondo ? 'fill-current text-white dark:text-yellow-400' : 'text-gray-800 dark:text-slate-600' }} w-6 h-6"></i>
                        @endfor
                    </div>
                    <p class="text-xs mt-1 text-black/60 font-bold dark:text-white/60">
                        {{ $resenas->count() }} {{ $resenas->count() == 1 ? 'reseña' : 'reseñas' }}
                    </p>
                </div>

                <!-- Info de contacto -->
                <div class="space-y-4 mb-4">
                    <p class="text-sm font-bold text-center border-t border-black/10 pt-4 dark:border-white/10">Información de Ubicación</p>
                    <div class="flex items-center gap-3">
                        <i data-lucide="map-pin" class="w-5 h-5 shrink-0"></i>
                        <span class="text-xs font-bold">{{ $chambeador->ubicacion_nombre ?? 'Ubicación no especificada' }}</span>
                    </div>
                    @if($chambeador->telefono_movil)
                        <div class="flex items-center gap-3">
                            <i data-lucide="phone" class="w-5 h-5 shrink-0"></i>
                            <span class="text-xs font-bold">{{ $chambeador->telefono_movil }}</span>
                        </div>
                    @endif
                    <div class="flex items-center gap-3">
                        <i data-lucide="mail" class="w-5 h-5 shrink-0"></i>
                        <span class="text-xs font-bold break-all">{{ $chambeador->email }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información Detallada (Derecha) -->
        <div class="flex-1 pt-4 w-full">
            <div class="mb-4">
                <p class="text-xs text-orange-500 font-bold mb-6 italic dark:text-orange-400">
                    Miembro desde {{ \Carbon\Carbon::parse($chambeador->fecha_registro)->locale('es')->diffForHumans() }}
                </p>

                <div class="space-y-8">
                    @php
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

                    <!-- Oficios con promedio real por categoría -->
                    @if($chambeador->categorias->count() > 0)
                        <section>
                            <h2 class="text-gray-600 font-bold text-lg mb-1 dark:text-slate-400">Oficios Disponibles</h2>
                            <p class="text-[10px] text-orange-500 font-bold mb-4 italic uppercase tracking-wider dark:text-orange-400">
                                Presiona el oficio para ver sus reseñas
                            </p>
                            <div class="flex flex-wrap gap-2 mb-6">
                                @foreach($chambeador->categorias as $cat)
                                    @php
                                        $catCfg      = $iconMap[$cat->nombre_servicio] ?? ['icon' => 'briefcase', 'color' => '#6b7280'];
                                        $dataCat     = $resenasPorCategoria[$cat->nombre_servicio] ?? null;
                                        $promCat     = $dataCat ? $dataCat['promedio'] : null;
                                    @endphp
                                    <button
                                        onclick="abrirModalCategoria('{{ $cat->nombre_servicio }}')"
                                        class="flex items-center gap-3 px-4 py-2.5 rounded-xl border-2 transition-all duration-200 bg-white border-gray-100 text-gray-600 hover:border-blue-200 hover:scale-105 active:scale-95 shadow-sm dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300 dark:hover:border-blue-500/50">
                                        <i data-lucide="{{ $catCfg['icon'] }}" class="w-5 h-5 flex-shrink-0" style="color: {{ $catCfg['color'] }}"></i>
                                        <div class="flex flex-col items-start text-left">
                                            <span class="text-xs font-bold whitespace-nowrap">{{ $cat->nombre_servicio }}</span>
                                            <div class="flex items-center gap-1 opacity-70">
                                                <i data-lucide="star" class="w-2.5 h-2.5 text-yellow-500 fill-current"></i>
                                                <span class="text-[10px] font-black">
                                                    {{ $promCat ? number_format($promCat, 1) : 'Sin reseñas' }}
                                                </span>
                                            </div>
                                        </div>
                                    </button>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    <!-- Descripción -->
                    <section>
                        <h2 class="text-gray-600 font-bold text-lg mb-2 dark:text-slate-400">Descripción Profesional</h2>
                        <div class="text-sm leading-relaxed text-gray-700 font-medium whitespace-pre-line dark:text-slate-300">
                            {{ $chambeador->descripcion ?: 'Este chambeador aún no ha proporcionado una descripción detallada.' }}
                        </div>
                    </section>

                    <!-- ✅ Sección de Reseñas Generales -->
                    <section>
                        <h2 class="text-gray-600 font-bold text-lg mb-4 dark:text-slate-400">
                            Reseñas
                            @if($resenas->count() > 0)
                                <span class="text-sm font-normal text-gray-400 ml-2">({{ $resenas->count() }})</span>
                            @endif
                        </h2>

                        @if($resenas->count() === 0)
                            <div class="bg-gray-50 border border-gray-100 rounded-xl p-6 text-center dark:bg-slate-900/50 dark:border-slate-800">
                                <i data-lucide="message-square" class="w-8 h-8 mx-auto text-gray-300 mb-2 dark:text-slate-600"></i>
                                <p class="text-sm text-gray-400 italic dark:text-slate-500">Este chambeador aún no tiene reseñas.</p>
                            </div>
                        @else
                            <div class="space-y-4">
                                @foreach($resenas->take(5) as $resena)
                                    @php
                                        $catNombre = $resena->solicitud?->categoria?->nombre_servicio ?? 'General';
                                        $catCfg = $iconMap[$catNombre] ?? ['icon' => 'briefcase', 'color' => '#6b7280'];
                                    @endphp
                                    <div class="bg-white border border-gray-100 rounded-xl p-4 shadow-sm dark:bg-slate-800 dark:border-slate-700">
                                        <div class="flex items-start justify-between gap-3">
                                            <!-- Avatar + Nombre -->
                                            <div class="flex items-center gap-3">
                                                <div class="w-9 h-9 rounded-full bg-gray-200 overflow-hidden flex items-center justify-center shrink-0 dark:bg-slate-700">
                                                    @if($resena->cliente?->avatar)
                                                        <img src="{{ $resena->cliente->avatar }}" class="w-full h-full object-cover">
                                                    @else
                                                        <span class="text-xs font-black text-gray-500 dark:text-slate-400">
                                                            {{ strtoupper(substr($resena->cliente?->nombre_completo ?? '?', 0, 1)) }}
                                                        </span>
                                                    @endif
                                                </div>
                                                <div>
                                                    <p class="text-sm font-bold text-gray-800 dark:text-gray-200">
                                                        {{ $resena->cliente?->nombre_completo ?? 'Cliente' }}
                                                    </p>
                                                    <p class="text-[10px] text-gray-400 dark:text-gray-500">
                                                        {{ \Carbon\Carbon::parse($resena->fecha_publicacion)->diffForHumans() }}
                                                    </p>
                                                </div>
                                            </div>

                                            <!-- Chip de categoría (Estilo Filtro) -->
                                            <span class="flex items-center gap-1 px-3 py-1.5 rounded-xl border-2 transition-all duration-200 bg-white border-gray-100 text-gray-600 shrink-0 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300">
                                                <i data-lucide="{{ $catCfg['icon'] }}" class="w-3 h-3" style="color: {{ $catCfg['color'] }}"></i>
                                                <span class="text-[10px] font-bold">{{ $catNombre }}</span>
                                            </span>
                                        </div>

                                        <!-- Estrellas -->
                                        <div class="flex items-center gap-1 mt-3">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="w-4 h-4 {{ $i <= $resena->puntuacion_estrellas ? 'text-yellow-400' : 'text-gray-200 dark:text-slate-600' }}"
                                                    fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            @endfor
                                            <span class="text-xs text-gray-500 ml-1 font-bold dark:text-slate-400">{{ $resena->puntuacion_estrellas }}/5</span>
                                        </div>

                                        <!-- Comentario -->
                                        @if($resena->comentario_feedback)
                                            <p class="text-sm text-gray-600 mt-2 leading-relaxed dark:text-slate-300">
                                                "{{ $resena->comentario_feedback }}"
                                            </p>
                                        @endif
                                    </div>
                                @endforeach

                                {{-- Si hay más de 5, mostrar botón para ver todas --}}
                                @if($resenas->count() > 5)
                                    <button onclick="abrirModalTodas()"
                                        class="w-full text-center text-sm text-orange-500 font-bold hover:underline py-2 dark:text-orange-400">
                                        Ver las {{ $resenas->count() - 5 }} reseñas restantes →
                                    </button>
                                @endif
                            </div>
                        @endif
                    </section>

                    <!-- Ubicación -->
                    <section>
                        <h2 class="text-gray-600 font-bold text-lg mb-4 dark:text-slate-400">Ubicación</h2>
                        <div class="border-2 border-gray-300 rounded-lg overflow-hidden w-full h-80 shadow-md dark:border-slate-700">
                            @if($chambeador->coordenada_latitud && $chambeador->coordenada_longitud)
                                <iframe
                                    src="https://www.google.com/maps?q={{ $chambeador->coordenada_latitud }},{{ $chambeador->coordenada_longitud }}&z=15&output=embed"
                                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade" class="dark:opacity-90">
                                </iframe>
                            @else
                                <div class="w-full h-full bg-gray-100 flex flex-col items-center justify-center text-gray-400 p-8 text-center dark:bg-slate-800 dark:text-slate-500">
                                    <i data-lucide="map-slash" class="w-12 h-12 mb-2"></i>
                                    <p class="text-sm italic">Mapa no disponible para esta ubicación</p>
                                </div>
                            @endif
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>

    <!-- Botones de Acción -->
    <div class="max-w-5xl mx-auto flex justify-center gap-4 mt-12 pb-12 flex-wrap items-center">
        <a href="{{ route('cliente.crear-propuesta', ['chambeadorId' => $chambeador->id_usuario]) }}"
            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-10 rounded-xl shadow-md transition min-w-[180px] inline-block text-center">
            Hacer una oferta
        </a>
        <a href="{{ route('cliente.contactar-directo', ['id' => $chambeador->id_usuario]) }}"
            class="bg-[#3D3D3D] hover:bg-black text-white font-bold py-3 px-10 rounded-xl shadow-md transition min-w-[180px] inline-block text-center dark:bg-slate-800 dark:border dark:border-slate-600 dark:hover:bg-slate-700">
            Iniciar chat
        </a>
        @auth
        @if(auth()->id() !== $chambeador->id_usuario)
        <button
            onclick="openReportModal({{ $chambeador->id_usuario }}, '{{ addslashes($chambeador->nombre_completo) }}')"
            class="flex items-center gap-2 text-sm text-gray-400 hover:text-red-500 border border-gray-200 hover:border-red-300 rounded-xl px-5 py-3 transition font-medium bg-white shadow-sm dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700 dark:hover:text-red-400 dark:hover:border-red-500">
            <i data-lucide="flag" class="w-4 h-4"></i>
            Reportar cuenta
        </button>
        @endif
        @endauth
    </div>

    {{-- ===== MODAL RESEÑAS POR CATEGORÍA ===== --}}
    <div id="modalCategoria" class="hidden fixed inset-0 bg-gray-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[80vh] flex flex-col overflow-hidden dark:bg-slate-900">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between dark:border-slate-800">
                <div>
                    <h3 id="modalCategoriaTitulo" class="text-lg font-black text-gray-900 dark:text-white"></h3>
                    <p id="modalCategoriaSubtitulo" class="text-xs text-gray-400 mt-0.5 dark:text-slate-500"></p>
                </div>
                <button onclick="cerrarModalCategoria()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <div id="modalCategoriaBody" class="overflow-y-auto px-6 py-4 space-y-4 flex-1">
                {{-- Se llena con JS --}}
            </div>
        </div>
    </div>

    {{-- ===== MODAL TODAS LAS RESEÑAS ===== --}}
    <div id="modalTodas" class="hidden fixed inset-0 bg-gray-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[80vh] flex flex-col overflow-hidden dark:bg-slate-900">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between dark:border-slate-800">
                <h3 class="text-lg font-black text-gray-900 dark:text-white">Todas las reseñas</h3>
                <button onclick="cerrarModalTodas()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <div id="modalTodasBody" class="overflow-y-auto px-6 py-4 space-y-4 flex-1">
                {{-- Se llena con JS --}}
            </div>
        </div>
    </div>

    {{-- ===== MODAL REPORTAR ===== --}}
    <div id="reportarModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border-t-4 border-red-500 overflow-hidden dark:bg-slate-900 dark:border-red-600">
            <div class="px-6 pt-5 pb-4">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2 dark:text-white">
                        <i data-lucide="flag" class="w-5 h-5 text-red-500"></i>
                        Reportar a <span id="reportarNombre" class="text-gray-500 ml-1 font-normal dark:text-slate-400"></span>
                    </h3>
                    <button onclick="closeReportModal()" class="text-gray-400 hover:text-gray-600 transition dark:hover:text-gray-200">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <p class="text-sm text-gray-500 mb-4 dark:text-slate-400">Tu reporte es confidencial. Nuestro equipo lo revisará en las próximas 48 horas.</p>

                <input type="hidden" id="reportarUserId">

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5 dark:text-slate-300">Motivo del reporte *</label>
                    <select id="reportarCategoria" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-400 focus:outline-none dark:bg-slate-800 dark:border-slate-700 dark:text-white">
                        <option value="">Selecciona un motivo...</option>
                        <option>Fraude</option>
                        <option>Identidad Falsa</option>
                        <option>Spam</option>
                        <option>Comportamiento Inapropiado</option>
                        <option>Acoso</option>
                        <option>Servicios de Mala Calidad</option>
                        <option>Otro</option>
                    </select>
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5 dark:text-slate-300">Descripción adicional <span class="text-gray-400 font-normal dark:text-slate-500">(opcional)</span></label>
                    <textarea id="reportarDescripcion" rows="3" maxlength="500"
                        placeholder="Cuéntanos qué pasó con más detalle..."
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-400 focus:outline-none resize-none dark:bg-slate-800 dark:border-slate-700 dark:text-white"></textarea>
                </div>

                <div id="reportarError" class="hidden bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-2.5 rounded-lg mb-4 dark:bg-red-900/20 dark:border-red-800 dark:text-red-400"></div>
                <div id="reportarSuccess" class="hidden bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-2.5 rounded-lg mb-4 dark:bg-green-900/20 dark:border-green-800 dark:text-green-400"></div>

                <div class="flex gap-3">
                    <button onclick="closeReportModal()"
                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 rounded-xl text-sm transition dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700">
                        Cancelar
                    </button>
                    <button id="reportarSubmitBtn" onclick="submitReporte()"
                        class="flex-1 bg-red-500 hover:bg-red-600 text-white font-semibold py-2.5 rounded-xl text-sm transition">
                        Enviar Reporte
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    // ✅ Datos de reseñas pasados desde PHP a JS
    const resenasPorCategoria = @json($resenasPorCategoria);
    const todasLasResenas     = @json($resenas->load('cliente', 'solicitud.categoria'));

    const tradeColorMap = {
        'Plomeria':     { text: '#0369a1', bg: '#f0f9ff', border: '#bae6fd' },
        'Electricidad': { text: '#b45309', bg: '#fffbeb', border: '#fef3c7' },
        'Carpinteria':  { text: '#92400e', bg: '#fffaf0', border: '#ffedd5' },
        'Albañileria':  { text: '#374151', bg: '#f9fafb', border: '#f3f4f6' },
        'Pintura':      { text: '#6d28d9', bg: '#f5f3ff', border: '#ddd6fe' },
        'Jardineria':   { text: '#15803d', bg: '#f0fdf4', border: '#dcfce7' },
        'Limpieza':     { text: '#be185d', bg: '#fdf2f8', border: '#fce7f3' },
        'Mecanica':     { text: '#c2410c', bg: '#fff7ed', border: '#ffedd5' },
        'Tecnologia':   { text: '#0f766e', bg: '#f0fdfa', border: '#ccfbf1' },
        'Herreria':     { text: '#334155', bg: '#f8fafc', border: '#f1f5f9' },
        'Cerrajeria':   { text: '#a16207', bg: '#fefce8', border: '#fef9c3' },
    };

    function renderEstrellas(puntuacion) {
        let html = '<div class="flex gap-0.5">';
        for (let i = 1; i <= 5; i++) {
            html += `<svg class="w-3.5 h-3.5 ${i <= puntuacion ? 'text-yellow-400' : 'text-gray-200 dark:text-slate-600'}" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
            </svg>`;
        }
        html += '</div>';
        return html;
    }

    function renderTarjetaResena(r) {
        // ✅ Use icon map directly in JS like in Blade
        const iconMap = {
            'Plomeria'    : { icon: 'droplets',   color: '#0284C7' },
            'Electricidad': { icon: 'zap',        color: '#D97706' },
            'Carpinteria' : { icon: 'hammer',     color: '#92400E' },
            'Albañileria' : { icon: 'layers',     color: '#475569' },
            'Pintura'     : { icon: 'paintbrush', color: '#7C3AED' },
            'Jardineria'  : { icon: 'leaf',       color: '#16A34A' },
            'Limpieza'    : { icon: 'sparkles',   color: '#EC4899' },
            'Mecanica'    : { icon: 'wrench',     color: '#EA580C' },
            'Tecnologia'  : { icon: 'monitor',    color: '#0D9488' },
            'Herreria'    : { icon: 'settings',   color: '#64748B' },
            'Cerrajeria'  : { icon: 'key-round',  color: '#B45309' }
        };

        const catNombre = r.solicitud?.categoria?.nombre_servicio ?? 'General';
        const catCfg    = iconMap[catNombre] ?? { icon: 'briefcase', color: '#6b7280' };
        
        const inicial   = (r.cliente?.nombre_completo ?? '?').charAt(0).toUpperCase();
        const nombre    = r.cliente?.nombre_completo ?? 'Cliente';
        const comentario = r.comentario_feedback ? `<p class="text-sm text-gray-600 mt-2 leading-relaxed dark:text-slate-300">"${r.comentario_feedback}"</p>` : '';

        return `
        <div class="bg-white border border-gray-100 rounded-xl p-4 shadow-sm dark:bg-slate-800 dark:border-slate-700">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-gray-200 flex items-center justify-center shrink-0 dark:bg-slate-700">
                        ${r.cliente?.avatar
                            ? `<img src="${r.cliente.avatar}" class="w-full h-full object-cover rounded-full">`
                            : `<span class="text-xs font-black text-gray-500 dark:text-slate-400">${inicial}</span>`}
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-800 dark:text-gray-200">${nombre}</p>
                    </div>
                </div>
                
                <!-- Chip de categoría (Estilo Filtro) -->
                <span class="flex items-center gap-1 px-3 py-1.5 rounded-xl border-2 transition-all duration-200 bg-white border-gray-100 text-gray-600 shrink-0 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300">
                    <i data-lucide="${catCfg.icon}" class="w-3 h-3" style="color: ${catCfg.color}"></i>
                    <span class="text-[10px] font-bold whitespace-nowrap">${catNombre}</span>
                </span>
            </div>
            <div class="mt-3">${renderEstrellas(r.puntuacion_estrellas)}</div>
            ${comentario}
        </div>`;
    }

    // Modal por categoría
    function abrirModalCategoria(categoria) {
        const data = resenasPorCategoria[categoria];
        const titulo = document.getElementById('modalCategoriaTitulo');
        const subtitulo = document.getElementById('modalCategoriaSubtitulo');
        const body = document.getElementById('modalCategoriaBody');

        titulo.textContent = `Reseñas de ${categoria}`;

        if (!data || data.total === 0) {
            subtitulo.textContent = 'Sin reseñas aún';
            body.innerHTML = `<div class="text-center py-8 text-gray-400 text-sm italic dark:text-slate-500">No hay reseñas para esta categoría todavía.</div>`;
        } else {
            subtitulo.textContent = `${data.total} ${data.total === 1 ? 'reseña' : 'reseñas'} · Promedio: ${data.promedio} ⭐`;
            body.innerHTML = data.resenas.map(r => renderTarjetaResena(r)).join('');
        }

        document.getElementById('modalCategoria').classList.remove('hidden');
        lucide.createIcons();
    }

    function cerrarModalCategoria() {
        document.getElementById('modalCategoria').classList.add('hidden');
    }

    // Modal todas las reseñas
    function abrirModalTodas() {
        const body = document.getElementById('modalTodasBody');
        body.innerHTML = todasLasResenas.map(r => renderTarjetaResena(r)).join('');
        document.getElementById('modalTodas').classList.remove('hidden');
        lucide.createIcons();
    }

    function cerrarModalTodas() {
        document.getElementById('modalTodas').classList.add('hidden');
    }

    // Cerrar modales con Escape
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            cerrarModalCategoria();
            cerrarModalTodas();
            closeReportModal();
        }
    });

    // Modal reportar (igual que antes)
    function openReportModal(userId, userName) {
        document.getElementById('reportarUserId').value = userId;
        document.getElementById('reportarNombre').textContent = userName;
        document.getElementById('reportarCategoria').value = '';
        document.getElementById('reportarDescripcion').value = '';
        document.getElementById('reportarError').classList.add('hidden');
        document.getElementById('reportarSuccess').classList.add('hidden');
        document.getElementById('reportarModal').classList.remove('hidden');
        lucide.createIcons();
    }

    function closeReportModal() {
        document.getElementById('reportarModal').classList.add('hidden');
    }

    function submitReporte() {
        const userId    = document.getElementById('reportarUserId').value;
        const categoria = document.getElementById('reportarCategoria').value;
        const desc      = document.getElementById('reportarDescripcion').value;
        const errBox    = document.getElementById('reportarError');
        const okBox     = document.getElementById('reportarSuccess');
        const btn       = document.getElementById('reportarSubmitBtn');

        errBox.classList.add('hidden');
        okBox.classList.add('hidden');

        if (!categoria) {
            errBox.textContent = 'Por favor selecciona el motivo del reporte.';
            errBox.classList.remove('hidden');
            return;
        }

        btn.disabled = true;
        btn.textContent = 'Enviando...';

        fetch('{{ route("usuario.reportar") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id_reportado: userId, categoria, descripcion: desc })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                okBox.textContent = data.message;
                okBox.classList.remove('hidden');
                setTimeout(closeReportModal, 2500);
            } else {
                errBox.textContent = data.message || 'Ocurrió un error.';
                errBox.classList.remove('hidden');
            }
        })
        .finally(() => {
            btn.disabled = false;
            btn.textContent = 'Enviar Reporte';
        });
    }
</script>
@endpush