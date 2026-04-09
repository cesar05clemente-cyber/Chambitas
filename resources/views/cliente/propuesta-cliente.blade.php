@extends('layouts.cliente')

@section('title', 'Contraoferta')

@section('header-title', 'Contraoferta')

@push('styles')
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/confirmDate/confirmDate.css">
    <link rel="stylesheet" type="text/css" href="https://npmcdn.com/flatpickr/dist/themes/material_blue.css">
    <style>
        .flatpickr-input {
            background-color: #ffffff !important;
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

        /* --- DARK MODE FIXES FOR FLATPICKR --- */
        html.dark .flatpickr-calendar {
            background: #1e293b !important; /* slate-800 */
            box-shadow: 0 4px 6px rgba(0,0,0,0.5);
            border: 1px solid #334155; /* slate-700 */
        }
        html.dark .flatpickr-month, 
        html.dark .flatpickr-weekday,
        html.dark .flatpickr-day {
            color: #e2e8f0 !important; /* slate-200 */
        }
        html.dark .flatpickr-day.inRange, 
        html.dark .flatpickr-day.prevMonthDay.inRange, 
        html.dark .flatpickr-day.nextMonthDay.inRange, 
        html.dark .flatpickr-day.today.inRange, 
        html.dark .flatpickr-day.prevMonthDay.today.inRange, 
        html.dark .flatpickr-day.nextMonthDay.today.inRange, 
        html.dark .flatpickr-day:hover, 
        html.dark .flatpickr-day.prevMonthDay:hover, 
        html.dark .flatpickr-day.nextMonthDay:hover, 
        html.dark .flatpickr-day:focus, 
        html.dark .flatpickr-day.prevMonthDay:focus, 
        html.dark .flatpickr-day.nextMonthDay:focus {
            background: #334155 !important;
            border-color: #334155 !important;
        }
        html.dark .flatpickr-day.selected {
            background: #2563eb !important;
            border-color: #2563eb !important;
            color: white !important;
        }
        html.dark .flatpickr-day.disabled {
            color: #475569 !important; /* slate-600 */
        }
        html.dark .flatpickr-time .flatpickr-hour, 
        html.dark .flatpickr-time .flatpickr-minute,
        html.dark .flatpickr-time .flatpickr-am-pm {
            color: #e2e8f0 !important;
        }
        html.dark .flatpickr-time .flatpickr-hour:focus, 
        html.dark .flatpickr-time .flatpickr-minute:focus,
        html.dark .flatpickr-time .flatpickr-am-pm:focus {
            background: #475569 !important; 
        }
        html.dark .flatpickr-time .numInputWrapper:hover, 
        html.dark .flatpickr-time .flatpickr-am-pm:hover {
            background: #334155 !important;
        }
        html.dark .flatpickr-time .arrowUp, 
        html.dark .flatpickr-time .arrowDown {
            color: #64748b !important;
        }
        html.dark .flatpickr-confirm {
            border-top: 1px solid #334155 !important;
        }
        html.dark .flatpickr-close-btn {
            background: rgba(30,41,59,0.8);
            color: #f87171;
        }
        html.dark .flatpickr-close-btn:hover {
            background: #1e293b;
            color: #ef4444;
        }
    </style>
@endpush

@section('content')
    <div class="w-full max-w-2xl mx-auto py-6">

        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('cliente.chambeador-perfil', $oferta['chambeador']['id']) }}"
                class="inline-flex items-center text-gray-500 hover:text-gray-700 mb-4 transition-colors dark:text-slate-400 dark:hover:text-slate-300">
                <i data-lucide="arrow-left" class="w-5 h-5 mr-1"></i>
                Volver
            </a>
            <h1 class="text-gray-900 text-3xl font-black text-left leading-tight dark:text-white">
                Propuesta directa para <br>
                <span class="text-blue-600 dark:text-blue-400">{{ $oferta['chambeador']['nombre'] }}</span>
            </h1>
        </div>

        <!-- Formulario -->
        <form action="{{ route('cliente.oferta.store') }}" method="POST" id="propuesta-form"
            class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 space-y-6 dark:bg-slate-800 dark:border-slate-700">
            @csrf
            <input type="hidden" name="chambeador_id" value="{{ $oferta['chambeador']['id'] }}">

            <div class="p-4 bg-blue-50 border border-blue-100 rounded-xl mb-6 dark:bg-blue-900/20 dark:border-blue-800/50">
                <p class="text-sm text-blue-800 flex gap-2 dark:text-blue-400">
                    <i data-lucide="info" class="w-5 h-5 shrink-0"></i>
                    Envía una propuesta directa con el precio, tiempo y detalles del trabajo que necesitas.
                </p>
            </div>

            <!-- Título del Servicio -->
            <div>
                <label for="titulo" class="block text-gray-800 font-bold mb-2 ml-1 dark:text-gray-200">¿Qué necesitas que hagan?
                    (Título)</label>
                <input type="text" name="titulo" id="titulo" placeholder="Ej: Reparación de tubería en cocina" maxlength="40"
                    class="w-full bg-white border border-gray-200 rounded-xl p-4 text-gray-900 outline-none focus:ring-2 focus:ring-blue-500 dark:bg-slate-900 dark:border-slate-700 dark:text-white dark:focus:ring-blue-600"
                    required>
                <p id="error-titulo" class="text-red-500 text-xs mt-1 hidden font-bold">El título debe tener al menos 3
                    palabras reales.</p>
            </div>

            <!-- Precio Ofrecido -->
            <div>
                <label for="precio" class="block text-gray-800 font-bold mb-2 ml-1 dark:text-gray-200">Tu Presupuesto (MXN)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="text-gray-500 font-bold dark:text-slate-400">$</span>
                    </div>
                    <input type="text" name="precio" id="precio" placeholder="0.00" maxlength="6"
                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1'); if(this.value.length > 6) this.value = this.value.slice(0, 6);"
                        class="w-full pl-12 pr-4 py-4 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 text-lg font-bold outline-none text-gray-900 dark:bg-slate-900 dark:border-slate-700 dark:text-white dark:focus:ring-blue-600"
                        required>
                </div>
                <p id="error-precio" class="text-red-500 text-xs mt-1 hidden font-bold">Ingresa un monto válido (solo
                    números).</p>
            </div>

            <!-- Fecha y Hora Requerida -->
            <div>
                <label class="block text-gray-800 font-bold mb-2 ml-1 dark:text-gray-200">¿Para cuándo lo necesitas?</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i data-lucide="calendar" class="w-5 h-5 text-gray-400 dark:text-slate-500"></i>
                    </div>
                    <input type="text" name="fecha_llegada" id="fecha_llegada" placeholder="Selecciona día y hora..."
                        class="w-full pl-12 pr-4 py-4 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all font-medium text-gray-900 cursor-pointer dark:bg-slate-900 dark:border-slate-700 dark:text-white dark:focus:ring-blue-600"
                        required readonly>
                </div>
                <p class="text-xs text-gray-500 mt-2 ml-1 dark:text-slate-400">Selecciona el momento exacto en que requieres el servicio.</p>
            </div>

            <!-- Mensaje -->
            <div>
                <label for="descripcion" class="block text-gray-800 font-bold mb-2 ml-1 dark:text-gray-200">Detalles del trabajo</label>
                <textarea name="descripcion" id="descripcion" rows="4" maxlength="450" placeholder="Explica detalladamente qué necesitas..."
                    class="w-full bg-white border border-gray-200 rounded-xl p-4 shadow-sm focus:ring-2 focus:ring-blue-500 outline-none text-gray-700 resize-none dark:bg-slate-900 dark:border-slate-700 dark:text-white dark:focus:ring-blue-600 dark:placeholder-slate-500"
                    required></textarea>
                <div class="flex justify-end mt-1">
                    <span id="char-count" class="text-[10px] font-bold text-gray-400">0 / 450</span>
                </div>
                <p id="error-descripcion" class="text-red-500 text-xs mt-1 hidden font-bold">Tu descripción es demasiado
                    corta.</p>
            </div>

            <!-- Botones de Acción -->
            <div class="pt-4 space-y-4">
                <button type="submit" id="submit-btn"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-500/30 transition-all transform active:scale-95 text-lg flex justify-center items-center gap-2">
                    <span id="submit-text">Enviar Oferta Directa</span>
                    <i data-lucide="send" class="w-5 h-5"></i>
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
            document.addEventListener('DOMContentLoaded', function () {
                const form = document.getElementById('propuesta-form');
                const tituloInput = document.getElementById('titulo');
                const precioInput = document.getElementById('precio');
                const descInput = document.getElementById('descripcion');

                form.addEventListener('submit', function (e) {
                    let hasError = false;
                    let firstErrorField = null;

                    // Reset errores
                    document.querySelectorAll('[id^="error-"]').forEach(el => el.classList.add('hidden'));
                    [tituloInput, precioInput, descInput].forEach(el => el.classList.remove('border-red-500'));

                    // Validar Título
                    if (!tituloInput.value.trim()) {
                        document.getElementById('error-titulo').innerText = 'El título es requerido';
                        document.getElementById('error-titulo').classList.remove('hidden');
                        tituloInput.classList.add('border-red-500');
                        hasError = true;
                        if (!firstErrorField) firstErrorField = tituloInput;
                    }

                    // Validar Presupuesto
                    if (!precioInput.value || isNaN(precioInput.value) || parseFloat(precioInput.value) <= 0) {
                        document.getElementById('error-precio').classList.remove('hidden');
                        precioInput.classList.add('border-red-500');
                        hasError = true;
                        if (!firstErrorField) firstErrorField = precioInput;
                    }

                    // Validar Descripción
                    if (!descInput.value.trim()) {
                        document.getElementById('error-descripcion').innerText = 'La descripción es requerida';
                        document.getElementById('error-descripcion').classList.remove('hidden');
                        descInput.classList.add('border-red-500');
                        hasError = true;
                        if (!firstErrorField) firstErrorField = descInput;
                    }

                    if (hasError) {
                        e.preventDefault();
                        if (firstErrorField) firstErrorField.focus();
                    } else {
                        // --- DOUBLE SUBMISSION PREVENTION ---
                        const submitBtn = document.getElementById('submit-btn');
                        const submitText = document.getElementById('submit-text');
                        
                        submitBtn.disabled = true;
                        submitBtn.classList.add('opacity-50', 'cursor-not-allowed', 'pointer-events-none');
                        
                        if (submitText) {
                            submitText.innerText = 'Enviando...';
                        }
                        
                        const submitIcon = submitBtn.querySelector('i[data-lucide]');
                        if (submitIcon) {
                            submitIcon.setAttribute('data-lucide', 'loader-2');
                            submitIcon.classList.add('animate-spin');
                            if (window.lucide) {
                                window.lucide.createIcons();
                            }
                        }
                        // Allow the form to submit naturally
                    }
                });

                // Inicializar Flatpickr
                flatpickr("#fecha_llegada", {
                    enableTime: true,
                    dateFormat: "Y-m-d H:i",
                    altInput: true,
                    altFormat: "j \\d\\e F, Y - h:i K",
                    minDate: "today",
                    locale: "es",
                    defaultDate: new Date(),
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

                // Character Counter
                const countSpan = document.getElementById('char-count');
                
                function updateCounter() {
                    const len = descInput.value.length;
                    countSpan.textContent = `${len} / 450`;
                    if (len >= 450) {
                        countSpan.className = 'text-[10px] font-bold text-red-500';
                    } else if (len >= 420) {
                        countSpan.className = 'text-[10px] font-bold text-orange-500';
                    } else {
                        countSpan.className = 'text-[10px] font-bold text-gray-400';
                    }
                }
                descInput.addEventListener('input', updateCounter);
                updateCounter();
            });
        </script>
    @endpush
@endsection