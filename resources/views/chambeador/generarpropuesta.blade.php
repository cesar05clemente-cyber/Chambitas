@extends('layouts.chambeador')

@section('title', 'Enviar Propuesta')

@section('header-title', 'Enviar Propuesta')

@push('styles')
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/confirmDate/confirmDate.css">
    <link rel="stylesheet" type="text/css" href="https://npmcdn.com/flatpickr/dist/themes/material_blue.css">
    <style>
        .flatpickr-input {
            background-color: #f9fafb !important;
        }
        .dark .flatpickr-input {
            background-color: #0f172a !important; /* bg-slate-900 */
            color: #ffffff !important;
            border-color: #334155 !important;
        }
        /* OK button styling */
        .flatpickr-confirm {
            background: #2563eb !important; /* blue-600 */
            color: white !important;
            padding: 10px !important;
            text-transform: uppercase;
            font-weight: bold;
            font-size: 12px;
            border-top: 1px solid #e5e7eb;
        }
        .flatpickr-confirm svg {
            display: none !important;
        }
        /* Time inputs styling */
        .flatpickr-time .flatpickr-hour, 
        .flatpickr-time .flatpickr-minute,
        .flatpickr-time .flatpickr-am-pm {
            background-color: transparent !important;
            color: #3f3f46 !important;
            border-radius: 4px;
            font-weight: bold;
            transition: all 0.2s;
        }
        .flatpickr-time .flatpickr-hour:focus, 
        .flatpickr-time .flatpickr-minute:focus,
        .flatpickr-time .flatpickr-am-pm:focus {
            background-color: #2563eb !important;
            color: white !important;
        }
        .flatpickr-time .numInputWrapper:hover, 
        .flatpickr-time .flatpickr-am-pm:hover {
            background-color: #f3f4f6 !important;
        }
        .flatpickr-time .arrowUp, .flatpickr-time .arrowDown {
            color: #9ca3af !important;
        }
        /* Close button styling */
        .flatpickr-close-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            cursor: pointer;
            font-size: 20px;
            font-weight: bold;
            color: #ef4444; /* red-500 */
            line-height: 1;
            z-index: 100;
            padding: 5px;
            background: rgba(255,255,255,0.8);
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .flatpickr-close-btn:hover {
            background: white;
            color: #dc2626;
        }
        /* ===== FLATPICKR DARK MODE OVERRIDES ===== */
        html.dark .flatpickr-calendar {
            background: #1e293b !important; /* bg-slate-800 */
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5) !important;
            border: 1px solid #334155 !important;
        }
        html.dark .flatpickr-months .flatpickr-month,
        html.dark .flatpickr-current-month,
        html.dark .flatpickr-weekdays,
        html.dark .flatpickr-weekdaycontainer,
        html.dark .flatpickr-innerContainer,
        html.dark .flatpickr-rContainer,
        html.dark .flatpickr-days,
        html.dark .dayContainer {
            background: #1e293b !important;
            color: #f8fafc !important;
            fill: #f8fafc !important;
        }
        html.dark .flatpickr-current-month input.cur-year,
        html.dark .flatpickr-current-month .flatpickr-monthDropdown-months {
            color: #f8fafc !important;
            background: #1e293b !important;
        }
        html.dark span.flatpickr-weekday {
            background: #1e293b !important;
            color: #94a3b8 !important; /* text-slate-400 */
        }
        html.dark .flatpickr-day {
            color: #cbd5e1 !important;
        }
        html.dark .flatpickr-day.inRange, 
        html.dark .flatpickr-day.prevMonthDay.inRange, 
        html.dark .flatpickr-day.nextMonthDay.inRange, 
        html.dark .flatpickr-day:hover, 
        html.dark .flatpickr-day.prevMonthDay:hover, 
        html.dark .flatpickr-day.nextMonthDay:hover, 
        html.dark .flatpickr-day:focus {
            background: #334155 !important;
            border-color: #334155 !important;
            color: #fff !important;
        }
        html.dark .flatpickr-day.today {
            border-color: #3b82f6 !important;
        }
        html.dark .flatpickr-day.selected, 
        html.dark .flatpickr-day.startRange, 
        html.dark .flatpickr-day.endRange,
        html.dark .flatpickr-day.selected.inRange, 
        html.dark .flatpickr-day.startRange.inRange, 
        html.dark .flatpickr-day.endRange.inRange, 
        html.dark .flatpickr-day.selected:focus, 
        html.dark .flatpickr-day.startRange:focus, 
        html.dark .flatpickr-day.endRange:focus, 
        html.dark .flatpickr-day.selected:hover, 
        html.dark .flatpickr-day.startRange:hover, 
        html.dark .flatpickr-day.endRange:hover, 
        html.dark .flatpickr-day.selected.prevMonthDay, 
        html.dark .flatpickr-day.startRange.prevMonthDay, 
        html.dark .flatpickr-day.endRange.prevMonthDay, 
        html.dark .flatpickr-day.selected.nextMonthDay, 
        html.dark .flatpickr-day.startRange.nextMonthDay, 
        html.dark .flatpickr-day.endRange.nextMonthDay {
            background: #2563eb !important;
            border-color: #2563eb !important;
            color: #fff !important;
        }
        html.dark .flatpickr-day.flatpickr-disabled {
            color: #475569 !important;
        }
        html.dark .flatpickr-time {
            border-top: 1px solid #334155 !important;
            background: #1e293b !important;
        }
        html.dark .flatpickr-time .numInput,
        html.dark .flatpickr-time .flatpickr-am-pm,
        html.dark .flatpickr-time .flatpickr-time-separator {
            color: #f8fafc !important;
        }
        html.dark .flatpickr-time .numInputWrapper:hover, 
        html.dark .flatpickr-time .flatpickr-am-pm:hover {
            background: #334155 !important;
        }
        html.dark .flatpickr-confirm {
            background: #1d4ed8 !important; /* bg-blue-700 */
            border-top: 1px solid #334155 !important;
        }
        html.dark .flatpickr-close-btn {
            background: #0f172a !important;
            color: #f87171 !important;
            border: 1px solid #334155 !important;
        }
        html.dark .flatpickr-close-btn:hover {
            background: #1e293b !important;
            color: #ef4444 !important;
        }
        html.dark .flatpickr-months .flatpickr-prev-month svg, 
        html.dark .flatpickr-months .flatpickr-next-month svg {
            fill: #94a3b8 !important;
        }
        html.dark .flatpickr-months .flatpickr-prev-month:hover svg, 
        html.dark .flatpickr-months .flatpickr-next-month:hover svg {
            fill: #f8fafc !important;
        }
    </style>
@endpush

@section('content')
    <div class="w-full max-w-2xl mx-auto py-6">

        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('chambeador.servicios', ['cat' => request('cat')]) }}"
                class="inline-flex items-center text-gray-500 hover:text-gray-700 dark:text-slate-400 dark:hover:text-slate-300 mb-4 transition-colors font-bold uppercase text-xs tracking-wider">
                <i data-lucide="arrow-left" class="w-4 h-4 mr-1.5"></i>
                VOLVER A BUSCAR CHAMBA
            </a>
            <h1 class="text-gray-900 dark:text-white text-3xl font-black text-left leading-tight">
                Tu propuesta para: <br>
                <span class="text-blue-600 dark:text-blue-400">{{ $solicitud['titulo'] }}</span>
            </h1>
        </div>

        @php
            // Verificar cuántas propuestas ha enviado este chambeador a esta solicitud
            $propuestasEnviadas = \App\Modules\ServicesAndProposals\Models\PropuestaCotizacion::where('id_solicitud', $solicitud['id'])
                ->where('id_tecnico_usuario', Auth::id())
                ->get();

            $totalEnviadas  = $propuestasEnviadas->count();
            $tieneActiva    = $propuestasEnviadas->whereIn('id_estatus_propuesta', [1, 2, 4, 5])->count() > 0;
            $bloqueado      = $totalEnviadas >= 2 || $tieneActiva;
            $esSegundoIntento = $totalEnviadas === 1 && !$tieneActiva;
        @endphp

        {{-- Mensaje de error de sesión --}}
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-300 text-red-700 dark:bg-red-900/40 dark:border-red-800 dark:text-red-400 rounded-xl">
                {{ session('error') }}
            </div>
        @endif

        {{-- ✅ Aviso de segundo intento --}}
        @if($esSegundoIntento)
            <div class="mb-6 p-4 bg-yellow-50 border border-yellow-300 text-yellow-800 dark:bg-yellow-900/30 dark:border-yellow-700 dark:text-yellow-400 rounded-xl flex items-start gap-3">
                <i data-lucide="alert-triangle" class="w-5 h-5 shrink-0 mt-0.5 text-yellow-600 dark:text-yellow-500"></i>
                <div>
                    <p class="font-bold text-sm">Esta es tu última oportunidad</p>
                    <p class="text-xs mt-0.5 text-yellow-700 dark:text-yellow-300">Tu primera cotización fue rechazada. Solo puedes enviar <strong>una cotización más</strong> para esta solicitud.</p>
                </div>
            </div>
        @endif

        {{-- ✅ Bloqueado — ya usó los 2 intentos --}}
        @if($bloqueado && $totalEnviadas >= 2)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-10 text-center dark:bg-slate-800 dark:border-slate-700">
                <i data-lucide="ban" class="w-12 h-12 mx-auto text-red-300 dark:text-red-500/50 mb-3"></i>
                <h2 class="text-lg font-black text-gray-800 dark:text-white mb-2">Límite alcanzado</h2>
                <p class="text-gray-500 dark:text-slate-400 text-sm">Ya enviaste 2 cotizaciones para esta solicitud. No puedes enviar más.</p>
                <a href="{{ route('chambeador.buscar') }}"
                    class="inline-block mt-6 bg-blue-600 hover:bg-blue-700 text-white dark:bg-blue-500 dark:hover:bg-blue-600 font-bold py-2.5 px-6 rounded-xl transition">
                    Buscar otras chambitas
                </a>
            </div>

        {{-- ✅ Bloqueado — tiene una propuesta activa --}}
        @elseif($bloqueado && $tieneActiva)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-10 text-center dark:bg-slate-800 dark:border-slate-700">
                <i data-lucide="clock" class="w-12 h-12 mx-auto text-yellow-300 dark:text-yellow-500/50 mb-3"></i>
                <h2 class="text-lg font-black text-gray-800 dark:text-white mb-2">Ya tienes una propuesta activa</h2>
                <p class="text-gray-500 dark:text-slate-400 text-sm">El cliente aún no ha respondido tu cotización. Espera su respuesta en el chat.</p>
                <a href="{{ route('chambeador.propuestas') }}"
                    class="inline-block mt-6 bg-blue-600 hover:bg-blue-700 text-white dark:bg-blue-500 dark:hover:bg-blue-600 font-bold py-2.5 px-6 rounded-xl transition">
                    Ver mis propuestas
                </a>
            </div>

        @else
        {{-- Formulario normal --}}
        <form action="{{ route('chambeador.propuesta.store') }}" method="POST"
            class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 space-y-6 dark:bg-slate-800 dark:border-slate-700">

            @csrf
            <input type="hidden" name="solicitud_id" value="{{ $solicitud['id'] }}">

            <!-- Costo del Servicio -->
            <div>
                <label class="block text-gray-800 dark:text-white font-bold mb-2 ml-1">Tu oferta (Precio)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="text-gray-500 font-bold dark:text-slate-400">$</span>
                    </div>
                    <input type="number" name="precio" placeholder="0.00" step="0.50" min="1" max="999999"
                        class="w-full pl-12 pr-4 py-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all font-bold text-lg text-gray-900 dark:bg-slate-900 dark:border-slate-700 dark:text-white"
                        required>
                </div>
            </div>

            <!-- Fecha y Hora de Llegada -->
            <div>
                <label class="block text-gray-800 dark:text-white font-bold mb-2 ml-1">¿Cuándo llegarás?</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i data-lucide="calendar" class="w-5 h-5 text-gray-400 dark:text-slate-500"></i>
                    </div>
                    <input type="text" name="fecha_llegada" id="fecha_llegada" placeholder="Selecciona día y hora..."
                        class="w-full pl-12 pr-4 py-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all font-medium text-gray-900 cursor-pointer dark:bg-slate-900 dark:border-slate-700 dark:text-white"
                        required readonly>
                </div>
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-2 ml-1">Haz clic para elegir el momento de tu llegada.</p>
            </div>

            <!-- Descripción / Mensaje -->
            <div>
                <label class="block text-gray-800 dark:text-white font-bold mb-2 ml-1">Detalles de tu propuesta</label>
                <textarea id="descripcion" name="descripcion" rows="4" maxlength="450"
                    placeholder="Explícale al cliente por qué eres el indicado, qué incluye tu servicio, etc."
                    class="w-full px-4 py-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none resize-none transition-all dark:bg-slate-900 dark:border-slate-700 dark:text-white"
                    required></textarea>
                <div class="flex justify-end mt-1">
                    <span id="char-count" class="text-[10px] font-bold text-gray-400 dark:text-slate-500">0 / 450</span>
                </div>
            </div>

            <!-- Ubicación del Servicio -->
            <!-- Ubicación del Servicio (Corregido para App) -->
            @php
                $lat = $solicitud['latitud'] ?? 19.4270245;
                $lon = $solicitud['longitud'] ?? -99.1676647;
                // Enlace seguro que no crashea en Android
                // El esquema 'geo:' le dice a Android que abra directamente la app de mapas sin pasar por el navegador
                mapUrlSeguro = "geo:{$lat},{$lon}?q={$lat},{$lon}";
            @endphp
            <div>
                <label class="block text-gray-800 dark:text-white font-bold mb-2 ml-1">Ubicación del Servicio</label>
                
                <!-- Botón en lugar de iframe -->
                <a href="{{ $mapUrlSeguro }}" target="_blank" 
                   class="w-full h-24 bg-blue-50 border-2 border-dashed border-blue-300 rounded-xl flex flex-col items-center justify-center hover:bg-blue-100 transition-colors dark:bg-slate-800 dark:border-slate-600 dark:hover:bg-slate-700">
                    <i data-lucide="map" class="w-6 h-6 text-blue-600 dark:text-blue-400 mb-1"></i>
                    <span class="font-bold text-blue-700 dark:text-blue-300 text-sm">Ver mapa en Google Maps</span>
                </a>
                
                <p class="text-sm text-gray-500 dark:text-slate-400 mt-2 ml-1 flex items-center">
                    <i data-lucide="map-pin" class="w-4 h-4 mr-1 text-blue-600 dark:text-blue-400"></i>
                    {{ $solicitud['ubicacion_nombre'] ?? 'Ubicación aproximada del cliente' }}
                </p>
            </div>

            <!-- Botón Enviar -->
            <div class="pt-4">
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-500/30 transition-all transform active:scale-95 text-lg flex justify-center items-center gap-2 dark:bg-blue-500 dark:hover:bg-blue-600 dark:shadow-blue-500/20">
                    <span>Enviar Propuesta</span>
                    <i data-lucide="send" class="w-5 h-5"></i>
                </button>
            </div>
        </form>
        @endif

    </div>

    @push('scripts')
    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/es.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/confirmDate/confirmDate.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Extraer fecha requerida de la descripción (si existe)
            @php
                // Nota: $solicitud['descripcion'] es el campo que suele venir del controlador
                $rawDesc = $solicitud['descripcion'] ?? $solicitud['descripcion_detallada'] ?? '';
                $fechaReqRaw = \Illuminate\Support\Str::after($rawDesc, "Fecha requerida: ");
                $hasFechaReq = !empty($fechaReqRaw) && $fechaReqRaw !== $rawDesc;
                $defaultDate = "new Date()"; // Por defecto hoy

                if ($hasFechaReq) {
                    try {
                        // El formato guardado es Y-m-d H:i, Carbon lo entiende directo
                        $carbonDate = \Carbon\Carbon::parse($fechaReqRaw);
                        $defaultDate = "'" . $carbonDate->format('Y-m-d H:i') . "'";
                    } catch (\Exception $e) {
                        $defaultDate = "new Date()";
                    }
                }
            @endphp

            // Inicializar Flatpickr
            flatpickr("#fecha_llegada", {
                enableTime: true,
                dateFormat: "Y-m-d H:i",
                altInput: true,
                altFormat: "j \\d\\e F, Y - h:i K",
                minDate: "today",
                locale: "es",
                defaultDate: {!! $defaultDate !!},
                time_24hr: false,
                minuteIncrement: 15,
                disableMobile: "true",
                plugins: [
                    new confirmDatePlugin({
                        confirmText: "OK",
                        showAlways: true,
                        theme: "material_blue"
                    })
                ],
                onReady: function(selectedDates, dateStr, instance) {
                    const closeBtn = document.createElement("div");
                    closeBtn.innerHTML = "&times;";
                    closeBtn.className = "flatpickr-close-btn";
                    closeBtn.title = "Cerrar";
                    closeBtn.onclick = function() {
                        instance.close();
                    };
                    instance.calendarContainer.appendChild(closeBtn);
                }
            });

            // Restricción para el campo de precio (evitar e, +, -, .)
            const precioInput = document.querySelector('input[name="precio"]');
            if (precioInput) {
                precioInput.addEventListener('keydown', (e) => {
                    if (['e', 'E', '+', '-'].includes(e.key)) {
                        e.preventDefault();
                    }
                });
                precioInput.addEventListener('input', () => {
                    if (precioInput.value.length > 6) {
                        precioInput.value = precioInput.value.slice(0, 6);
                    }
                    precioInput.value = precioInput.value.replace(/[eE\+\-]/g, '');
                });
            }

            // Character Counter
            const descArea = document.getElementById('descripcion');
            const countSpan = document.getElementById('char-count');
            
            function updateCounter() {
                const len = descArea.value.length;
                countSpan.textContent = `${len} / 450`;
                
                // Reiniciar clases limpiando ambas paletas
                countSpan.classList.remove('text-gray-400', 'text-orange-500', 'text-red-500', 'dark:text-slate-500', 'dark:text-orange-400', 'dark:text-red-400');
                
                if (len >= 450) {
                    countSpan.classList.add('text-red-500', 'dark:text-red-400');
                } else if (len >= 420) {
                    countSpan.classList.add('text-orange-500', 'dark:text-orange-400');
                } else {
                    countSpan.classList.add('text-gray-400', 'dark:text-slate-500');
                }
            }
            descArea.addEventListener('input', updateCounter);
            updateCounter();
        });
    </script>
    @endpush
@endsection