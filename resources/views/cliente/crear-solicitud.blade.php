@extends('layouts.cliente')

@section('title', 'Publicar Chambita')

@push('styles')
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/confirmDate/confirmDate.css">
    <link rel="stylesheet" type="text/css" href="https://npmcdn.com/flatpickr/dist/themes/material_blue.css">
    <style>
        .flatpickr-input {
            background-color: #f9fafb !important; /* matches gray-50 */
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
    </style>
@endpush

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('cliente.mis-solicitudes') }}"
                class="inline-flex items-center text-gray-500 hover:text-gray-700 mb-4 transition-colors dark:text-slate-400 dark:hover:text-slate-300">
                <i data-lucide="arrow-left" class="w-5 h-5 mr-1"></i>
                Volver a mis solicitudes
            </a>
            <h1 class="text-3xl font-black text-gray-900 tracking-tight dark:text-white">
                {{ isset($solicitud) ? 'Editar Chambita' : 'Publicar Nueva Chambita' }}
            </h1>
            <p class="text-gray-600 mt-2 dark:text-slate-400">
                {{ isset($solicitud) ? 'Modifica los detalles de tu solicitud.' : 'Describe lo que necesitas y recibe ofertas de chambeadores cercanos.' }}
            </p>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden dark:bg-slate-800 dark:border-slate-700">
            <form action="{{ isset($solicitud) ? route('cliente.solicitud.update', $solicitud->id_solicitud) : route('cliente.solicitud.store') }}" method="POST" enctype="multipart/form-data"
                class="p-6 md:p-8 space-y-6" id="solicitud-form">
                @csrf
                @if(isset($solicitud))
                    @method('PUT')
                @endif

                <!-- Título -->
                <div class="space-y-1">
                    <label for="titulo" class="block text-sm font-bold text-gray-800 dark:text-slate-300">Título de la chambita</label>
                    <input type="text" name="titulo" id="titulo" maxlength="40"
                        value="{{ old('titulo', $solicitud->titulo_problema ?? '') }}"
                        placeholder="Ejem: Reparar fuga en cocina"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all text-gray-700 dark:bg-slate-900/50 dark:border-slate-700 dark:text-white dark:placeholder-slate-500"
                        required>
                    @error('titulo')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Fecha y Hora Requerida -->
                <div class="space-y-1">
                    <label for="fecha_requerida" class="block text-sm font-bold text-gray-800 dark:text-slate-300">¿Para cuándo lo necesitas?</label>
                    <div class="relative">
                        <input type="text" name="fecha_requerida" id="fecha_requerida" 
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all text-gray-700 pr-10 dark:bg-slate-900/50 dark:border-slate-700 dark:text-white dark:placeholder-slate-500"
                            placeholder="Selecciona fecha y hora" required>
                        <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-400 dark:text-slate-500">
                            <i data-lucide="calendar" class="w-5 h-5"></i>
                        </div>
                    </div>
                </div>

                <!-- Categoría -->
                <div class="space-y-1 relative" id="categoria-container">
                    <label class="block text-sm font-bold text-gray-800 dark:text-slate-300">Categoría</label>
                    
                    <!-- Hidden input to store chosen ID for the backend -->
                    <input type="hidden" name="categoria" id="categoria-hidden" value="{{ old('categoria', $solicitud->id_categoria_servicio ?? '') }}" required>
                    
                    <!-- Search Input / Display -->
                    <div class="relative cursor-pointer" id="categoria-display" tabindex="0">
                        <input type="text" id="categoria-search" autocomplete="off"
                            value="{{ isset($solicitud) ? $solicitud->categoria->nombre_servicio : '' }}"
                            placeholder="Buscar categoría..."
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all text-gray-700 cursor-text pr-10 dark:bg-slate-900/50 dark:border-slate-700 dark:text-white dark:placeholder-slate-500">
                        <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500 dark:text-slate-400">
                            <i data-lucide="chevron-down" class="w-5 h-5 transition-transform duration-200" id="categoria-icon"></i>
                        </div>
                    </div>

                    <!-- Dropdown List -->
                    <div id="categoria-dropdown" 
                        class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-xl shadow-lg max-h-60 overflow-y-auto hidden dark:bg-slate-800 dark:border-slate-700">
                        <ul id="categoria-list" class="py-1">
                            @foreach ($categorias as $cat)
                                <li class="px-4 py-3 hover:bg-blue-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-100 last:border-0 dark:text-slate-300 dark:hover:bg-slate-700/50 dark:border-slate-700"
                                    data-value="{{ $cat->id_categoria }}" data-label="{{ mb_strtolower($cat->nombre_servicio) }}">
                                    {{ $cat->nombre_servicio }}
                                </li>
                            @endforeach
                            <li id="categoria-no-results" class="px-4 py-3 text-gray-500 text-sm hidden dark:text-slate-400">
                                No se encontraron coincidencias.
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Script for custom searchable dropdown -->
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const container = document.getElementById('categoria-container');
                        const searchInput = document.getElementById('categoria-search');
                        const hiddenInput = document.getElementById('categoria-hidden');
                        const dropdown = document.getElementById('categoria-dropdown');
                        const listItems = document.querySelectorAll('#categoria-list li[data-value]');
                        const noResults = document.getElementById('categoria-no-results');
                        const icon = document.getElementById('categoria-icon');
                        
                        let isOpen = false;
                        let highlightedIndex = -1;

                        function getVisibleItems() {
                            return Array.from(listItems).filter(item => !item.classList.contains('hidden'));
                        }

                        function setHighlight(index) {
                            const visible = getVisibleItems();
                            visible.forEach(item => item.classList.remove('bg-blue-100'));
                            highlightedIndex = index;
                            if (index >= 0 && index < visible.length) {
                                visible[index].classList.add('bg-blue-100');
                                visible[index].scrollIntoView({ block: 'nearest' });
                            }
                        }

                        function selectItem(item) {
                            hiddenInput.value = item.getAttribute('data-value');
                            searchInput.value = item.textContent.trim();
                            toggleDropdown(false);
                            hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
                        }

                        function toggleDropdown(forceState) {
                            isOpen = forceState !== undefined ? forceState : !isOpen;
                            
                            if (isOpen) {
                                dropdown.classList.remove('hidden');
                                icon.style.transform = 'rotate(180deg)';
                                filterList(searchInput.value);
                            } else {
                                dropdown.classList.add('hidden');
                                icon.style.transform = 'rotate(0deg)';
                                highlightedIndex = -1;
                                getVisibleItems().forEach(item => item.classList.remove('bg-blue-100'));
                            }
                        }

                        // Open on click
                        searchInput.addEventListener('click', () => {
                            if (!isOpen) toggleDropdown(true);
                        });

                        // Filter list on type
                        function filterList(searchTerm) {
                            const term = searchTerm.toLowerCase().trim();
                            let visibleCount = 0;

                            listItems.forEach(item => {
                                const label = item.getAttribute('data-label');
                                if (label.includes(term)) {
                                    item.classList.remove('hidden');
                                    visibleCount++;
                                } else {
                                    item.classList.add('hidden');
                                }
                            });

                            if (visibleCount === 0) {
                                noResults.classList.remove('hidden');
                            } else {
                                noResults.classList.add('hidden');
                            }
                        }

                        searchInput.addEventListener('input', (e) => {
                            toggleDropdown(true);
                            filterList(e.target.value);
                            hiddenInput.value = '';
                            highlightedIndex = -1;
                        });

                        // ─── KEYBOARD NAVIGATION ───────────────────────────────────────
                        searchInput.addEventListener('keydown', (e) => {
                            const visible = getVisibleItems();

                            if (e.key === 'ArrowDown') {
                                e.preventDefault();
                                if (!isOpen) toggleDropdown(true);
                                setHighlight(Math.min(highlightedIndex + 1, visible.length - 1));
                            } else if (e.key === 'ArrowUp') {
                                e.preventDefault();
                                setHighlight(Math.max(highlightedIndex - 1, 0));
                            } else if (e.key === 'Enter') {
                                e.preventDefault(); // evita que el form se envíe
                                if (!isOpen) {
                                    toggleDropdown(true);
                                    return;
                                }
                                // Selecciona el ítem resaltado; si no hay, el primero visible
                                const target = highlightedIndex >= 0 ? visible[highlightedIndex] : visible[0];
                                if (target) selectItem(target);
                            } else if (e.key === 'Escape') {
                                toggleDropdown(false);
                                searchInput.blur();
                            }
                        });
                        // ───────────────────────────────────────────────────────────────

                        // Select Option (click)
                        listItems.forEach(item => {
                            item.addEventListener('click', () => selectItem(item));
                        });

                        // Close when clicking outside
                        document.addEventListener('click', (e) => {
                            if (!container.contains(e.target)) {
                                toggleDropdown(false);
                                
                                if (!hiddenInput.value) {
                                    searchInput.value = '';
                                } else {
                                    const selectedItem = document.querySelector(`#categoria-list li[data-value="${hiddenInput.value}"]`);
                                    if(selectedItem) {
                                        searchInput.value = selectedItem.textContent.trim();
                                    }
                                }
                            }
                        });
                    });
                </script>

                @push('styles')
                <!-- Flatpickr ConfirmDate Plugin CSS -->
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/confirmDate/confirmDate.css">
                @endpush

                @push('scripts')
                <!-- Flatpickr JS -->
                <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
                <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>
                <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/confirmDate/confirmDate.js"></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        // --- Flatpickr Integration ---
                        @php
                            $defaultDate = now()->format('Y-m-d H:i');
                            if (old('fecha_requerida')) {
                                $defaultDate = old('fecha_requerida');
                            } elseif (isset($solicitud) && Str::contains($solicitud->descripcion_detallada, 'Fecha requerida: ')) {
                                $rawFecha = Str::afterLast($solicitud->descripcion_detallada, 'Fecha requerida: ');
                                try {
                                    $defaultDate = \Carbon\Carbon::parse($rawFecha)->format('Y-m-d H:i');
                                } catch (\Exception $e) {
                                    $defaultDate = now()->format('Y-m-d H:i');
                                }
                            }
                        @endphp
                        flatpickr("#fecha_requerida", {
                            enableTime: true,
                            dateFormat: "Y-m-d H:i",
                            altInput: true,
                            altFormat: "j \\d\\e F, Y - h:i K",
                            locale: "es",
                            minDate: "today",
                            defaultDate: "{{ $defaultDate }}",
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
                    });
                </script>
                @endpush

                <!-- Descripción -->
                <div class="space-y-1">
                    <label for="descripcion" class="block text-sm font-bold text-gray-800 dark:text-slate-300">Detalles del trabajo</label>
                    <textarea name="descripcion" id="descripcion" rows="4" maxlength="450"
                        placeholder="Describe los detalles: qué falló, horario preferido, herramientas necesarias, etc."
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all placeholder-gray-400 resize-none dark:bg-slate-900/50 dark:border-slate-700 dark:text-white dark:placeholder-slate-500"
                        required>{{ old('descripcion', $solicitud->descripcion_detallada ?? '') }}</textarea>
                    <div class="flex justify-end mt-1">
                        <span id="char-count" class="text-[10px] font-bold text-gray-400 dark:text-slate-500">0 / 450</span>
                    </div>
                </div>

                <!-- Ubicación (Oculta) -->
                <input type="hidden" name="latitud" id="latitud" value="{{ old('latitud', $solicitud->coordenada_latitud ?? '') }}">
                <input type="hidden" name="longitud" id="longitud" value="{{ old('longitud', $solicitud->coordenada_longitud ?? '') }}">
                
                <div class="bg-blue-50 text-blue-800 p-3 rounded-xl text-sm flex items-center justify-between gap-2 border border-blue-200 dark:bg-slate-900/50 dark:text-blue-300 dark:border-blue-900/50" id="geo-status">
                    <div class="flex items-center gap-2">
                        <i data-lucide="map-pin" class="w-5 h-5 shrink-0 text-blue-600"></i>
                        <span id="geo-text">Obteniendo tu ubicación para mostrarte chambeadores cercanos...</span>
                    </div>
                    <button type="button" id="retry-geo-btn" class="hidden text-xs bg-blue-600 text-white px-3 py-1.5 rounded-lg hover:bg-blue-700 transition font-bold shrink-0 shadow-sm">
                        Reintentar
                    </button>
                </div>

                <!-- Submit Buttons -->
                <div class="pt-6 flex flex-col sm:flex-row gap-4">
                    <button type="submit" id="submit-btn" disabled
                        class="w-full sm:flex-1 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-500/30 transform active:scale-95 transition-all flex justify-center items-center gap-2 opacity-50 cursor-not-allowed">
                        <span id="submit-text">
                            {{ isset($solicitud) ? 'Guardar Cambios' : 'Publicar Solicitud' }}
                        </span>
                        <i data-lucide="{{ isset($solicitud) ? 'save' : 'send' }}" class="w-5 h-5"></i>
                    </button>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        const latInput = document.getElementById('latitud');
                        const lonInput = document.getElementById('longitud');
                        const statusDiv = document.getElementById('geo-status');
                        const geoText = document.getElementById('geo-text');
                        const retryBtn = document.getElementById('retry-geo-btn');
                        const submitBtn = document.getElementById('submit-btn');

                        function updateGeoUI(type, message) {
                            statusDiv.classList.remove('bg-blue-50', 'text-blue-800', 'bg-red-50', 'text-red-800', 'bg-green-50', 'text-green-800', 'bg-yellow-50', 'text-yellow-800', 'border-blue-200', 'border-green-200', 'border-red-200');
                            retryBtn.classList.add('hidden');
                            
                            if (type === 'success') {
                                statusDiv.classList.add('bg-green-50', 'text-green-800', 'border-green-200');
                                geoText.textContent = message;
                                submitBtn.disabled = false;
                                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                            } else if (type === 'error') {
                                statusDiv.classList.add('bg-red-50', 'text-red-800', 'border-red-200');
                                geoText.textContent = message;
                                retryBtn.classList.remove('hidden');
                                submitBtn.disabled = true;
                                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                            } else {
                                statusDiv.classList.add('bg-blue-50', 'text-blue-800', 'border-blue-200');
                                geoText.textContent = message;
                            }
                            if (window.lucide) window.lucide.createIcons();
                        }

                        function requestLocation() {
                            if (!navigator.geolocation) {
                                updateGeoUI('error', 'Tu navegador no soporta geolocalización.');
                                return;
                            }
                            
                            updateGeoUI('pending', 'Obteniendo ubicación...');
                            
                            navigator.geolocation.getCurrentPosition(
                                (position) => {
                                    latInput.value = position.coords.latitude;
                                    lonInput.value = position.coords.longitude;
                                    updateGeoUI('success', 'Ubicación agregada correctamente.');
                                    checkFormChanges();
                                },
                                (error) => {
                                    console.warn('Geolocation failed:', error);
                                    let msg = 'No se pudo obtener tu ubicación.';
                                    if (error.code === 1) msg = 'Permiso de ubicación denegado. Actívalo para continuar.';
                                    updateGeoUI('error', msg);
                                },
                                { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
                            );
                        }

                        retryBtn.addEventListener('click', requestLocation);
                        requestLocation();

                        // --- EDIT MODE: Change Detection Logic ---
                        const isEditMode = {{ isset($solicitud) ? 'true' : 'false' }};
                        
                        // We store the initial values when the page loads
                        const form = document.getElementById('solicitud-form');
                        const initialValues = {
                            titulo: document.getElementById('titulo').value,
                            fecha_requerida: document.getElementById('fecha_requerida').value,
                            categoria: document.getElementById('categoria-hidden').value,
                            descripcion: document.getElementById('descripcion').value,
                            latitud: document.getElementById('latitud').value,
                            longitud: document.getElementById('longitud').value,
                        };

                        function checkFormChanges() {
                            // En modo creación, el geolocation por encima habilita el botón por defecto.
                            if (!isEditMode) return; 

                            const currentValues = {
                                titulo: document.getElementById('titulo').value,
                                fecha_requerida: document.getElementById('fecha_requerida').value,
                                categoria: document.getElementById('categoria-hidden').value,
                                descripcion: document.getElementById('descripcion').value,
                                latitud: document.getElementById('latitud').value,
                                longitud: document.getElementById('longitud').value,
                            };

                            let hasChanged = false;
                            for (const key in initialValues) {
                                if (initialValues[key] !== currentValues[key]) {
                                    hasChanged = true;
                                    break;
                                }
                            }

                            if (hasChanged) {
                                submitBtn.disabled = false;
                                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                            } else {
                                submitBtn.disabled = true;
                                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                            }
                        }

                        // Attach listeners to fields
                        document.getElementById('titulo').addEventListener('input', checkFormChanges);
                        document.getElementById('fecha_requerida').addEventListener('change', checkFormChanges);
                        document.getElementById('descripcion').addEventListener('input', checkFormChanges);
                        document.getElementById('categoria-hidden').addEventListener('change', checkFormChanges);

                        // Initial counter update
                        const descripcionTextarea = document.getElementById('descripcion');
                        const charCountSpan = document.getElementById('char-count');
                        
                        function updateCharCount() {
                            const length = descripcionTextarea.value.length;
                            charCountSpan.textContent = `${length} / 450`;
                            
                            if (length >= 450) {
                                charCountSpan.classList.remove('text-gray-400', 'text-orange-500');
                                charCountSpan.classList.add('text-red-500');
                            } else if (length >= 420) {
                                charCountSpan.classList.remove('text-gray-400', 'text-red-500');
                                charCountSpan.classList.add('text-orange-500');
                            } else {
                                charCountSpan.classList.remove('text-red-500', 'text-orange-500');
                                charCountSpan.classList.add('text-gray-400');
                            }
                        }

                        descripcionTextarea.addEventListener('input', () => {
                            updateCharCount();
                            checkFormChanges();
                        });
                        
                        updateCharCount();

                        // --- DOUBLE SUBMISSION PREVENTION ---
                        form.addEventListener('submit', (e) => {
                            if (submitBtn.disabled) {
                                e.preventDefault();
                                return;
                            }
                            
                            // Check standard HTML5 validity if needed (though browser usually does this)
                            if (!form.checkValidity()) {
                                return;
                            }

                            // Normal submission continues, but we disable button
                            submitBtn.disabled = true;
                            submitBtn.classList.add('opacity-50', 'cursor-not-allowed', 'pointer-events-none');
                            
                            const submitText = document.getElementById('submit-text');
                            if (submitText) {
                                submitText.innerText = 'Procesando...';
                            }
                            
                            const submitIcon = submitBtn.querySelector('i[data-lucide]');
                            if (submitIcon) {
                                submitIcon.setAttribute('data-lucide', 'loader-2');
                                submitIcon.classList.add('animate-spin');
                                if (window.lucide) {
                                    window.lucide.createIcons();
                                }
                            }
                        });

                        // Inicializar el estado si estamos en modo edición (deshabilitar el botón si los valores iniciales son idénticos)
                        if(isEditMode) {
                            checkFormChanges();
                        }
                    });
                </script>

            </form>
        </div>
    </div>
@endsection