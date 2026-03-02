@extends('layouts.cliente')

@section('title', 'Publicar Chambita')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('cliente.mis-solicitudes') }}"
                class="inline-flex items-center text-gray-500 hover:text-gray-700 mb-4 transition-colors">
                <i data-lucide="arrow-left" class="w-5 h-5 mr-1"></i>
                Volver a mis solicitudes
            </a>
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">
                {{ isset($solicitud) ? 'Editar Chambita' : 'Publicar Nueva Chambita' }}
            </h1>
            <p class="text-gray-600 mt-2">
                {{ isset($solicitud) ? 'Modifica los detalles de tu solicitud.' : 'Describe lo que necesitas y recibe ofertas de chambeadores cercanos.' }}
            </p>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <form action="{{ isset($solicitud) ? route('cliente.solicitud.update', $solicitud->id_solicitud) : route('cliente.solicitud.store') }}" method="POST" enctype="multipart/form-data"
                class="p-6 md:p-8 space-y-6" id="solicitud-form">
                @csrf
                @if(isset($solicitud))
                    @method('PUT')
                @endif

                <!-- Título (Oculto para mantener integridad del backend) -->
                <input type="hidden" name="titulo" id="titulo" value="{{ old('titulo', $solicitud->titulo_problema ?? 'Solicitud de servicio') }}">

                <!-- Categoría -->
                <div class="space-y-1 relative" id="categoria-container">
                    <label class="block text-sm font-bold text-gray-800">Categoría</label>
                    
                    <!-- Hidden input to store chosen ID for the backend -->
                    <input type="hidden" name="categoria" id="categoria-hidden" value="{{ old('categoria', $solicitud->id_categoria_servicio ?? '') }}" required>
                    
                    <!-- Search Input / Display -->
                    <div class="relative cursor-pointer" id="categoria-display" tabindex="0">
                        <input type="text" id="categoria-search" autocomplete="off"
                            value="{{ isset($solicitud) ? $solicitud->categoria->nombre_servicio : '' }}"
                            placeholder="Buscar categoría..."
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all text-gray-700 cursor-text pr-10">
                        <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500">
                            <i data-lucide="chevron-down" class="w-5 h-5 transition-transform duration-200" id="categoria-icon"></i>
                        </div>
                    </div>

                    <!-- Dropdown List -->
                    <div id="categoria-dropdown" 
                        class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-xl shadow-lg max-h-60 overflow-y-auto hidden">
                        <ul id="categoria-list" class="py-1">
                            @foreach ($categorias as $cat)
                                <li class="px-4 py-3 hover:bg-blue-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-100 last:border-0"
                                    data-value="{{ $cat->id_categoria }}" data-label="{{ mb_strtolower($cat->nombre_servicio) }}">
                                    {{ $cat->nombre_servicio }}
                                </li>
                            @endforeach
                            <li id="categoria-no-results" class="px-4 py-3 text-gray-500 text-sm hidden">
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

                        function toggleDropdown(forceState) {
                            isOpen = forceState !== undefined ? forceState : !isOpen;
                            
                            if (isOpen) {
                                dropdown.classList.remove('hidden');
                                icon.style.transform = 'rotate(180deg)';
                                // Optionally clear styling or show all when opening
                                filterList(searchInput.value);
                            } else {
                                dropdown.classList.add('hidden');
                                icon.style.transform = 'rotate(0deg)';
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
                            // Clear hidden input if they start typing to ensure they pick a valid option
                            hiddenInput.value = '';
                        });

                            // Select Option
                        listItems.forEach(item => {
                            item.addEventListener('click', () => {
                                const val = item.getAttribute('data-value');
                                const text = item.textContent.trim();
                                
                                hiddenInput.value = val;
                                searchInput.value = text;
                                toggleDropdown(false);

                                // Trigger change event for the form observer
                                hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
                            });
                        });

                        // Close when clicking outside
                        document.addEventListener('click', (e) => {
                            if (!container.contains(e.target)) {
                                toggleDropdown(false);
                                
                                // If they clicked outside without a valid selection, clear or revert
                                if (!hiddenInput.value) {
                                    searchInput.value = '';
                                } else {
                                    // Reset input to matched name if clicked out
                                    const selectedItem = document.querySelector(`#categoria-list li[data-value="${hiddenInput.value}"]`);
                                    if(selectedItem) {
                                        searchInput.value = selectedItem.textContent.trim();
                                    }
                                }
                            }
                        });
                    });
                </script>

                <!-- Descripción -->
                <div class="space-y-1">
                    <label for="descripcion" class="block text-sm font-bold text-gray-800">Detalles del trabajo</label>
                    <textarea name="descripcion" id="descripcion" rows="4"
                        placeholder="Describe los detalles: qué falló, horario preferido, herramientas necesarias, etc."
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all placeholder-gray-400 resize-none"
                        required>{{ old('descripcion', $solicitud->descripcion_detallada ?? '') }}</textarea>
                </div>

                <!-- Ubicación (Oculta) -->
                <input type="hidden" name="latitud" id="latitud" value="{{ old('latitud', $solicitud->coordenada_latitud ?? '') }}">
                <input type="hidden" name="longitud" id="longitud" value="{{ old('longitud', $solicitud->coordenada_longitud ?? '') }}">
                
                <div class="bg-blue-50 text-blue-800 p-3 rounded-lg text-sm flex items-start gap-2" id="geo-status">
                    <i data-lucide="map-pin" class="w-5 h-5 shrink-0"></i>
                    <span>Obteniendo tu ubicación para mostrarte chambeadores cercanos...</span>
                </div>

                <!-- Submit Buttons -->
                <div class="pt-6 flex flex-col sm:flex-row gap-4">
                    <button type="button" onclick="window.history.back()"
                        class="w-full sm:w-auto px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl transition-all text-center">
                        Cancelar
                    </button>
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
                        const submitBtn = document.getElementById('submit-btn');

                        // Función para habilitar submit con coordenadas
                        const enableSubmit = (lat, lon, message, isError = false) => {
                            latInput.value = lat;
                            lonInput.value = lon;
                            
                            statusDiv.classList.remove('bg-blue-50', 'text-blue-800', 'bg-red-50', 'text-red-800', 'bg-green-50', 'text-green-800');
                            
                            if (isError) {
                                statusDiv.classList.add('bg-yellow-50', 'text-yellow-800');
                                statusDiv.innerHTML = `<i data-lucide="map-pin" class="w-5 h-5 shrink-0"></i> <span>${message}</span>`;
                            } else {
                                statusDiv.classList.add('bg-green-50', 'text-green-800');
                                statusDiv.innerHTML = `<i data-lucide="check-circle" class="w-5 h-5 shrink-0"></i> <span>${message}</span>`;
                            }
                            lucide.createIcons();
                            
                            submitBtn.disabled = false;
                            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                        };

                        if (navigator.geolocation) {
                            navigator.geolocation.getCurrentPosition(
                                (position) => {
                                    enableSubmit(position.coords.latitude, position.coords.longitude, 'Ubicación agregada correctamente.');
                                    checkFormChanges(); // Re-check if valid for submit
                                },
                                (error) => {
                                    console.warn('Geolocation failed, using default CDMX coords:', error);
                                    // Coordenadas por defecto (CDMX Zócalo)
                                    enableSubmit(19.432608, -99.133209, 'Ubicación no disponible. Se usará una ubicación aproximada por defecto.', true);
                                    checkFormChanges();
                                }
                            );
                        } else {
                            // Fallback inmediato
                             enableSubmit(19.432608, -99.133209, 'Tu navegador no soporta geolocalización. Usando ubicación por defecto.', true);
                             checkFormChanges();
                        }

                        // --- EDIT MODE: Change Detection Logic ---
                        const isEditMode = {{ isset($solicitud) ? 'true' : 'false' }};
                        
                        // We store the initial values when the page loads
                        const form = document.getElementById('solicitud-form');
                        const initialValues = {
                            categoria: document.getElementById('categoria-hidden').value,
                            descripcion: document.getElementById('descripcion').value,
                            latitud: document.getElementById('latitud').value,
                            longitud: document.getElementById('longitud').value,
                        };

                        function checkFormChanges() {
                            // En modo creación, el geolocation por encima habilita el botón por defecto.
                            if (!isEditMode) return; 

                            const currentValues = {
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
                        document.getElementById('descripcion').addEventListener('input', checkFormChanges);
                        document.getElementById('categoria-hidden').addEventListener('change', checkFormChanges);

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