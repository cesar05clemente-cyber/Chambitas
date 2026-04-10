@extends('layouts.cliente')

@section('title', 'Mis Solicitudes')
@section('header-title', 'Mis Solicitudes')

@section('content')
    <!-- Action Bar -->
    <div class="flex justify-between items-center mb-6">
        <p class="text-gray-600 text-sm dark:text-slate-400">Gestiona tus trabajos solicitados.</p>
        <a href="{{ route('cliente.solicitud.create') }}"
            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-4 rounded-xl shadow-lg shadow-blue-500/30 transition-all transform active:scale-95">
            <i data-lucide="plus" class="w-5 h-5"></i>
            <span class="hidden sm:inline">Publicar Chambita</span>
            <span class="sm:hidden">Publicar</span>
        </a>
    </div>

    <!-- Cuadrícula de Tarjetas de Solicitud -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 pb-32 md:pb-12">

        @forelse ($solicitudes as $solicitud)
            @php
                $catColorMap = [
                    'Plomeria'     => '#0284C7',
                    'Electricidad' => '#D97706',
                    'Carpinteria'  => '#92400E',
                    'Albañileria'  => '#475569',
                    'Pintura'      => '#7C3AED',
                    'Jardineria'   => '#16A34A',
                    'Limpieza'     => '#EC4899',
                    'Mecanica'     => '#EA580C',
                    'Tecnologia'   => '#0D9488',
                    'Herreria'     => '#64748B',
                    'Cerrajeria'   => '#B45309',
                ];
                
                $catNombre = $solicitud->categoria?->nombre_servicio ?? 'General';
                $catColor = $catColorMap[$catNombre] ?? '#556096'; // Color por defecto si no match

                $badgeClasses = match($solicitud->id_estatus_solicitud) {
                    1 => 'bg-gray-100 text-gray-600 dark:bg-slate-700 dark:text-slate-300',       // Pendiente
                    2 => 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300',        // Activa
                    3 => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-300',    // En Proceso
                    4 => 'bg-purple-100 text-purple-800 dark:bg-purple-900/40 dark:text-purple-300',    // Completada
                    9 => 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300',      // Finalizada
                    5 => 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300',          // Cancelada
                    default => 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300',
                };
 
                // ✅ Verificar si el cliente ya calificó esta chambita
                $yaCalifico = $solicitud->id_estatus_solicitud === 9
                    ? \App\Models\ResenaValoracion::where('id_solicitud', $solicitud->id_solicitud)
                        ->where('tipo_evaluador', 'cliente')
                        ->exists()
                    : false;
            @endphp
 
            <div class="flex flex-col bg-white p-4 rounded-lg shadow-sm dark:bg-slate-800 dark:border dark:border-slate-700">
                <!-- Imagen de Cabecera -->
                <div class="w-full h-32 rounded-sm mb-3 shadow-inner flex items-center justify-center" style="background-color: {{ $catColor }}">
                    <span class="text-white font-black text-xs uppercase tracking-widest">{{ $catNombre }}</span>
                </div>

                <!-- Info (Fecha y Estado) -->
                <div class="flex items-start gap-3 mb-2 justify-between w-full">
                    <div>
                        <h3 class="font-bold text-sm leading-none dark:text-white">{{ $solicitud->titulo_problema }}</h3>
                        <p class="text-[10px] text-gray-500 mt-1 dark:text-slate-400">
                            {{ $solicitud->fecha_creacion->format('d M Y') }}
                        </p>
                    </div>
                    <span class="text-[9px] px-2 py-1 rounded {{ $badgeClasses }} font-bold whitespace-nowrap">
                        {{ $solicitud->estatus?->nombre_estatus ?? 'Pendiente' }}
                    </span>
                </div>

                <!-- Descripción -->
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
                <p class="text-[10px] leading-tight text-gray-600 mb-2 line-clamp-3 dark:text-slate-300">
                    {{ $descripcionPura }}
                </p>

                @if(!empty($fechaReqRaw) && $fechaReqRaw !== $solicitud->descripcion_detallada)
                    <div class="flex items-center gap-1.5 mb-4 bg-blue-50/50 px-2 py-1.5 rounded-lg border border-blue-100/50 w-fit dark:bg-blue-900/30 dark:border-blue-800/50">
                        <i data-lucide="calendar-clock" class="w-3 h-3 text-blue-500 dark:text-blue-400"></i>
                        <span class="text-[9px] font-bold text-blue-700 dark:text-blue-300">Req: {{ $fechaReqMatch }}</span>
                    </div>
                @endif

                <!-- Detalles -->
                <div class="flex justify-between items-start mb-4 px-1 mt-auto">
                    <div>
                        <p class="text-[9px] font-bold text-black dark:text-slate-400">Cotizaciones: {{ $solicitud->propuestas->count() }}</p>
                    </div>
                </div>

                <!-- Botones de Acción -->
                <div class="flex gap-2 w-full mt-2">
                    <button type="button"
                        onclick="abrirModalDetalles('{{ addslashes($solicitud->titulo_problema) }}', '{{ addslashes($descripcionPura) }}', '{{ addslashes($solicitud->cliente->nombre_completo) }}', '{{ $solicitud->coordenada_latitud }}', '{{ $solicitud->coordenada_longitud }}', '{{ $solicitud->fecha_creacion->format('d M Y') }}', '{{ $solicitud->estatus?->nombre_estatus ?? 'Pendiente' }}', '{{ $solicitud->categoria?->nombre_servicio ?? 'Servicio' }}', '{{ addslashes($fechaReqMatch) }}')"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold h-8 rounded text-[10px] shadow-sm transition flex-1 flex items-center justify-center whitespace-nowrap overflow-hidden">
                        <span class="truncate">Ver Detalles</span>
                    </button>

                    {{-- Botón Ver Cotizaciones (solo si tiene propuestas y no está finalizada) --}}
                    @if($solicitud->propuestas->count() > 0 && $solicitud->id_estatus_solicitud !== 9)
                        <a href="{{ route('cliente.ver-oferta', $solicitud->id_solicitud) }}"
                            title="Ver Cotizaciones"
                            class="bg-yellow-400 hover:bg-yellow-500 text-white font-bold h-8 w-10 shrink-0 rounded shadow-sm transition flex items-center justify-center">
                            <i data-lucide="mail-open" class="w-3.5 h-3.5"></i>
                        </a>
                    @endif

                    {{-- ✅ Botón Calificar (solo cuando está Finalizada y no ha calificado aún) --}}
                    @if($solicitud->id_estatus_solicitud === 9 && !$yaCalifico)
                        <a href="{{ route('cliente.calificacion.create', $solicitud->id_solicitud) }}"
                            title="Calificar Chambita"
                            class="bg-yellow-400 hover:bg-yellow-500 text-white font-bold h-8 w-10 shrink-0 rounded shadow-sm transition flex items-center justify-center">
                            <i data-lucide="star" class="w-3.5 h-3.5"></i>
                        </a>
                    @elseif($solicitud->id_estatus_solicitud === 9 && $yaCalifico)
                        {{-- Ya calificó — solo muestra badge informativo --}}
                        <span title="Ya calificaste esta chambita"
                            class="bg-green-100 text-green-600 font-bold h-8 w-10 shrink-0 rounded shadow-sm flex items-center justify-center">
                            <i data-lucide="check-circle" class="w-3.5 h-3.5"></i>
                        </span>
                    @endif

                    {{-- Botón Editar y Eliminar (solo si está Pendiente - 1) --}}
                    @if($solicitud->id_estatus_solicitud === 1)
                        <a href="{{ route('cliente.solicitud.edit', $solicitud->id_solicitud) }}"
                            title="Editar Solicitud"
                            class="bg-emerald-50 hover:bg-emerald-100 text-emerald-600 border border-emerald-200 font-bold h-8 w-10 shrink-0 rounded shadow-sm transition flex items-center justify-center">
                            <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                        </a>

                        <form action="{{ route('cliente.solicitud.destroy', $solicitud->id_solicitud) }}" method="POST"
                            class="shrink-0 w-10 h-8 form-eliminar">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                title="Eliminar Solicitud"
                                class="bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 font-bold w-full h-full rounded shadow-sm transition flex items-center justify-center">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <i data-lucide="clipboard-list" class="w-12 h-12 mx-auto text-gray-300 mb-3 dark:text-slate-600"></i>
                <p class="text-gray-500 dark:text-slate-400">No tienes solicitudes activas.</p>
                <a href="{{ route('cliente.solicitud.create') }}" class="text-blue-600 font-bold text-sm hover:underline mt-2 dark:text-blue-400">
                    ¡Publica tu primera chambita!
                </a>
            </div>
        @endforelse

    </div>

    <!-- Modal de Detalles de Solicitud -->
    <div id="modalDetalles" class="fixed inset-0 z-50 hidden bg-gray-900/60 backdrop-blur-sm overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true" onclick="cerrarModalDetalles()"></div>

            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full ring-1 ring-black ring-opacity-5 dark:bg-slate-800 dark:border dark:border-slate-700">

                <!-- Modal Header -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-6 py-4 flex justify-between items-center dark:from-blue-900 dark:to-slate-950">
                    <h3 class="text-lg leading-6 font-black text-white flex items-center gap-2" id="modalTitulo">
                        <i data-lucide="clipboard-list" class="w-5 h-5 text-blue-200"></i>
                        <span>Detalles de la Solicitud</span>
                    </h3>
                    <button type="button" onclick="cerrarModalDetalles()" class="text-blue-100 hover:text-white transition-colors focus:outline-none rounded-full p-1 hover:bg-blue-700/50">
                        <span class="sr-only">Cerrar</span>
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="px-6 py-6 pb-8 bg-gray-50/50 dark:bg-slate-800">
                    <div class="space-y-6">

                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 dark:border-slate-700 pb-4">
                            <span id="modalCategoria" class="bg-blue-100 text-blue-800 text-xs font-black px-2.5 py-1 rounded-md dark:bg-blue-900/40 dark:text-blue-300">Categoría</span>
                            <div class="flex items-center gap-3 space-x-2 text-xs text-gray-500 font-medium dark:text-slate-400">
                                <span id="modalFecha" class="flex items-center gap-1 group" title="Fecha de publicación">
                                    <i data-lucide="calendar" class="w-3.5 h-3.5 text-gray-400 group-hover:text-blue-500 transition-colors dark:text-slate-500"></i>
                                    Fecha
                                </span>
                                <span id="modalEstatus" class="bg-gray-100 text-gray-700 font-bold px-2 py-0.5 rounded shadow-sm border border-gray-200 dark:bg-slate-700 dark:text-slate-300 dark:border-slate-600">Status</span>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-xl font-bold text-gray-900 mb-1 dark:text-white" id="modalTituloProblema">Título</h4>
                            <p class="text-sm font-medium text-gray-500 flex items-center gap-1.5 mt-2 bg-white px-3 py-2 rounded-lg border border-gray-100 shadow-sm w-fit dark:bg-slate-900/50 dark:border-slate-700 dark:text-slate-400">
                                <i data-lucide="user" class="w-4 h-4 text-blue-500 shrink-0"></i>
                                Publicado por: <span id="modalClienteNombre" class="text-gray-900 font-bold dark:text-white">Nombre</span>
                            </p>
                        </div>

                        <div id="modalFechaReqContainer" class="bg-blue-50 p-4 rounded-xl border border-blue-100 shadow-sm relative overflow-hidden hidden dark:bg-blue-900/20 dark:border-blue-900/50">
                            <div class="absolute top-0 left-0 w-1 h-full bg-blue-500"></div>
                            <h5 class="text-xs font-black text-blue-800 uppercase tracking-wider mb-2 flex items-center gap-1 dark:text-blue-400">
                                <i data-lucide="calendar-clock" class="w-3.5 h-3.5 text-blue-600 dark:text-blue-500"></i>
                                Fecha y Hora Requerida
                            </h5>
                            <p class="text-sm text-blue-900 font-bold dark:text-blue-300" id="modalFechaReqValue">
                                ...
                            </p>
                        </div>

                        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm relative overflow-hidden group dark:bg-slate-900/50 dark:border-slate-700">
                            <div class="absolute top-0 left-0 w-1 h-full bg-blue-500"></div>
                            <h5 class="text-xs font-black text-gray-800 uppercase tracking-wider mb-2 flex items-center gap-1 dark:text-slate-300">
                                <i data-lucide="align-left" class="w-3.5 h-3.5 text-blue-600"></i>
                                Descripción del Trabajo
                            </h5>
                            <p class="text-sm text-gray-600 whitespace-pre-line leading-relaxed dark:text-slate-400" id="modalDescripcion">
                                Descripción detallada...
                            </p>
                        </div>

                        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm relative overflow-hidden dark:bg-slate-900/50 dark:border-slate-700">
                            <h5 class="text-xs font-black text-gray-800 uppercase tracking-wider mb-3 flex items-center gap-1 dark:text-slate-300">
                                <i data-lucide="map-pin" class="w-3.5 h-3.5 text-red-500"></i>
                                Ubicación (Aproximada)
                            </h5>
                            <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center bg-gray-50 p-3 rounded-lg border border-gray-100 dark:bg-slate-800 dark:border-slate-600">
                                <div class="bg-red-100 p-2.5 rounded-lg shrink-0 dark:bg-red-900/30">
                                    <i data-lucide="map" class="w-5 h-5 text-red-600 dark:text-red-400"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 mb-0.5 font-medium dark:text-slate-400">Coordenadas del servicio:</p>
                                    <p class="text-sm font-bold text-gray-800 font-mono tracking-tight break-all dark:text-white">
                                        Lat <span id="modalLat" class="text-blue-600 dark:text-blue-400">...</span> , Lng <span id="modalLng" class="text-blue-600 dark:text-blue-400">...</span>
                                    </p>
                                </div>
                                <a href="#" id="modalMapLink" target="_blank" class="ml-auto flex items-center gap-1.5 text-xs font-bold text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 px-3 py-2 rounded-md transition-colors w-full sm:w-auto justify-center sm:justify-start dark:bg-blue-900/30 dark:text-blue-400 dark:hover:bg-blue-900/50">
                                    Ver en mapa <i data-lucide="external-link" class="w-3 h-3"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="bg-gray-100 px-6 py-4 flex justify-end gap-3 border-t border-gray-200 dark:bg-slate-900 dark:border-slate-800">
                    <button type="button" onclick="cerrarModalDetalles()" class="w-full sm:w-auto inline-flex justify-center items-center rounded-xl border border-gray-300 shadow-sm px-6 py-2.5 bg-white text-sm font-bold text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all active:scale-95 dark:bg-slate-800 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-700">
                        Cerrar Detalles
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.form-eliminar').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: '¿Estás seguro?',
                    text: "Esta acción no se puede deshacer.",
                    icon: 'warning',
                    width: '22rem',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar',
                    reverseButtons: true,
                    customClass: {
                        popup: 'rounded-3xl shadow-2xl',
                        confirmButton: 'rounded-xl font-bold py-2 px-4 text-sm',
                        cancelButton: 'rounded-xl font-bold py-2 px-4 text-sm'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            });
        });

        function abrirModalDetalles(titulo, descripcion, nombreCliente, lat, lng, fecha, estatus, categoria, fechaReqValue = null) {
            const descripcionPura = descripcion;

            document.getElementById('modalTituloProblema').textContent = titulo;
            document.getElementById('modalDescripcion').textContent = descripcionPura;
            
            const reqContainer = document.getElementById('modalFechaReqContainer');
            if (fechaReqValue && fechaReqValue !== 'null') {
                document.getElementById('modalFechaReqValue').textContent = fechaReqValue;
                reqContainer.classList.remove('hidden');
            } else {
                reqContainer.classList.add('hidden');
            }

            document.getElementById('modalClienteNombre').textContent = nombreCliente;
            document.getElementById('modalLat').textContent = Number(lat).toFixed(6);
            document.getElementById('modalLng').textContent = Number(lng).toFixed(6);
            document.getElementById('modalFecha').innerHTML = `<i data-lucide="calendar" class="w-3.5 h-3.5 text-gray-400 group-hover:text-blue-500 transition-colors"></i> ${fecha}`;
            document.getElementById('modalEstatus').textContent = estatus;
            document.getElementById('modalCategoria').textContent = categoria;
            document.getElementById('modalMapLink').href = `https://www.google.com/maps/search/?api=1&query=${lat},${lng}`;

            const modal = document.getElementById('modalDetalles');
            modal.classList.remove('hidden');
            requestAnimationFrame(() => { modal.classList.add('opacity-100'); });
            lucide.createIcons();
            document.body.style.overflow = 'hidden';
        }

        function cerrarModalDetalles() {
            const modal = document.getElementById('modalDetalles');
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') { cerrarModalDetalles(); }
        });
    </script>
@endsection