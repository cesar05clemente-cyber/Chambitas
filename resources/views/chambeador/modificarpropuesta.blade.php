@extends('layouts.chambeador')

@section('title', 'Modificar Propuesta')

@section('header-title', 'Modificar Propuesta')

@push('styles')
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/confirmDate/confirmDate.css">
    <link rel="stylesheet" type="text/css" href="https://npmcdn.com/flatpickr/dist/themes/material_blue.css">
    <style>
        .flatpickr-input {
            background-color: #f9fafb !important;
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
        /* Time inputs styling */
        .flatpickr-time .flatpickr-hour, 
        .flatpickr-time .flatpickr-minute,
        .flatpickr-time .flatpickr-am-pm {
            background-color: #2563eb !important;
            color: white !important;
            border-radius: 4px;
            font-weight: bold;
        }
        .flatpickr-time .numInputWrapper:hover, 
        .flatpickr-time .flatpickr-am-pm:hover {
            background-color: #1d4ed8 !important; /* blue-700 */
        }
        .flatpickr-time .arrowUp, .flatpickr-time .arrowDown {
            color: white !important;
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
    </style>
@endpush

@section('content')
    <div class="w-full max-w-2xl mx-auto py-6">

        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('chambeador.propuestas') }}"
                class="inline-flex items-center text-gray-500 hover:text-gray-700 mb-4 transition-colors">
                <i data-lucide="arrow-left" class="w-5 h-5 mr-1"></i>
                Volver a mis propuestas
            </a>
            <h1 class="text-gray-900 text-3xl font-black text-left leading-tight">
                Editando propuesta para: <br>
                <span class="text-blue-600">{{ $propuesta['solicitud']['titulo'] }}</span>
            </h1>
            <p class="text-gray-500 mt-2">Presupuesto del cliente: <span class="font-bold text-green-600">S/.
                    {{ number_format($propuesta['solicitud']['presupuesto'], 2) }}</span></p>
        </div>

        <!-- Formulario -->
        {{-- TODO: Update action to ProposalController@update --}}
        <form action="{{ route('chambeador.propuestas') }}" method="GET"
            class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 space-y-6">

            <input type="hidden" name="propuesta_id" value="{{ $propuesta['id'] }}">

            <!-- Costo del Servicio -->
            <div>
                <label class="block text-gray-800 font-bold mb-2 ml-1">Tu oferta (Precio)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="text-gray-500 font-bold">S/.</span>
                    </div>
                    <input type="number" name="precio" placeholder="0.00" step="0.50" value="{{ $propuesta['precio'] }}" max="999999"
                        class="w-full pl-12 pr-4 py-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all font-bold text-lg text-gray-900"
                        required>
                </div>
            </div>

            <!-- Fecha y Hora de Llegada -->
            <div>
                <label class="block text-gray-800 font-bold mb-2 ml-1">¿Cuándo llegarás?</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i data-lucide="calendar" class="w-5 h-5 text-gray-400"></i>
                    </div>
                    <input type="text" name="fecha_llegada" id="fecha_llegada" placeholder="Selecciona día y hora..."
                        class="w-full pl-12 pr-4 py-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all font-medium text-gray-900 cursor-pointer"
                        required readonly>
                </div>
                <p class="text-xs text-gray-500 mt-2 ml-1">Haz clic para elegir el momento de tu llegada.</p>
            </div>

            <!-- Descripción / Mensaje -->
            <div>
                <label class="block text-gray-800 font-bold mb-2 ml-1">Detalles de tu propuesta</label>
                <textarea id="descripcion" name="descripcion" rows="4" maxlength="450" placeholder="Explícale al cliente por qué eres el indicado..."
                    class="w-full px-4 py-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none resize-none transition-all"
                    required>{{ $propuesta['descripcion'] }}</textarea>
                <div class="flex justify-end mt-1">
                    <span id="char-count" class="text-[10px] font-bold text-gray-400">0 / 450</span>
                </div>
            </div>

            <!-- Ubicación del Servicio -->
            <div>
                <label class="block text-gray-800 font-bold mb-2 ml-1">Ubicación del Servicio</label>
                <div class="w-full h-48 bg-gray-200 rounded-xl overflow-hidden relative shadow-inner">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15050.198357494488!2d-99.1676647!3d19.4270245!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d1ff35f5bd1563%3A0x6c366f0e2de02ff7!2sEl%20%C3%81ngel%20de%20la%20Independencia!5e0!3m2!1ses-419!2smx!4v1646698188151!5m2!1ses-419!2smx"
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
                <p class="text-sm text-gray-500 mt-2 ml-1 flex items-center">
                    <i data-lucide="map-pin" class="w-4 h-4 mr-1 text-blue-600"></i> 
                    Ubicación aproximada del cliente (Simulada)
                </p>

            <!-- Botón Enviar -->
            <div class="pt-4">
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-500/30 transition-all transform active:scale-95 text-lg flex justify-center items-center gap-2">
                    <span>Guardar Cambios</span>
                    <i data-lucide="check" class="w-5 h-5"></i>
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/es.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/confirmDate/confirmDate.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Extraer fecha de llegada ya guardada en la propuesta
            @php
                $rawDesc = $propuesta['descripcion'] ?? '';
                // Intentamos extraer "Llegada programada: ..."
                $fechaReqRaw = \Illuminate\Support\Str::after($rawDesc, "Llegada programada: ");
                // Limpiamos el "(Tardará: ...)" que se añade al final
                $fechaReqRaw = \Illuminate\Support\Str::before($fechaReqRaw, " (Tardará:");
                
                $hasFechaReq = !empty($fechaReqRaw) && $fechaReqRaw !== $rawDesc;
                $defaultDate = "new Date()";

                if ($hasFechaReq) {
                    try {
                        // El formato guardado en el controlador ProposalController es 'l d \d\e F, h:i A'
                        // Pero para Carbon::parse necesitamos algo más estándar o el mismo formato si Carbon lo reconoce.
                        // Sin embargo, ProposalController guarda el formato traducido.
                        // Para evitar problemas de parsing con español, lo ideal sería que el sistema ya tuviera la fecha en la BD.
                        // Por ahora, intentamos parsear. Si falla, cae al default.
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
                if (len >= 450) {
                    countSpan.classList.replace('text-gray-400', 'text-red-500');
                    countSpan.classList.replace('text-orange-500', 'text-red-500');
                } else if (len >= 420) {
                    countSpan.classList.replace('text-gray-400', 'text-orange-500');
                    countSpan.classList.replace('text-red-500', 'text-orange-500');
                } else {
                    countSpan.classList.remove('text-red-500', 'text-orange-500');
                    countSpan.classList.add('text-gray-400');
                }
            }
            descArea.addEventListener('input', updateCounter);
            updateCounter();
        });
    </script>
    @endpush
@endsection