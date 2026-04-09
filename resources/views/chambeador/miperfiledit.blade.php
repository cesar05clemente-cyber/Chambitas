@extends('layouts.chambeador')

@section('title', 'Mi Perfil')

@section('header-title', 'Mi Perfil')

@section('content')
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row gap-12 items-start">

        <!-- Profile Card (Left) -->
        <div class="w-full md:w-80 flex flex-col items-center">
            <div class="relative z-10 -mb-20 group">
                <!-- Avatar Circle -->
                <div
                    class="w-48 h-48 bg-gray-300 rounded-full border-4 border-white shadow-lg flex items-center justify-center overflow-hidden relative dark:bg-slate-700 dark:border-slate-800">
                    @if($user->avatar)
                        <img id="avatar-preview" src="{{ $user->avatar }}" alt="Avatar" class="w-full h-full object-cover">
                    @else
                        <div id="avatar-placeholder" class="flex items-center justify-center w-full h-full">
                            <i data-lucide="camera" class="w-16 h-16 text-black dark:text-slate-400"></i>
                        </div>
                        <img id="avatar-preview" src="" alt="Avatar" class="w-full h-full object-cover hidden">
                    @endif

                    <!-- Overlay button -->
                    <label for="avatar-input"
                        class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                        <span
                            class="text-white font-bold text-sm bg-black bg-opacity-50 px-3 py-1 rounded-full flex items-center gap-2">
                            <i data-lucide="camera" class="w-4 h-4"></i> Cambiar
                        </span>
                    </label>
                </div>
            </div>

            <div class="bg-yellow-500 w-full pt-24 pb-10 px-6 rounded-2xl shadow-xl text-black dark:bg-slate-800 dark:border dark:border-slate-700 dark:text-white">
                <div class="text-center mb-6 flex flex-col items-center">
                    @php 
                        $rating = $user->promedio_real ?? 0; 
                        $countResenas = $user->resenasRecibidas ? $user->resenasRecibidas->count() : 0;
                    @endphp
                    <h3 class="text-3xl font-bold">{{ number_format($rating, 1, '.', '') }}</h3>
                    <div class="flex justify-center gap-1 mt-1 text-[#e5e7eb]">
                        @for($i = 1; $i <= 5; $i++)
                            <i data-lucide="star"
                                class="w-6 h-6 {{ $i <= round($rating) ? 'fill-current text-yellow-300' : 'text-[#e5e7eb] dark:text-[#e5e7eb]' }}"></i>
                        @endfor
                    </div>
                    <span class="text-sm font-bold text-[#e5e7eb] mt-2">{{ $countResenas }} {{ $countResenas == 1 ? 'Reseña' : 'Reseñas' }}</span>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <i data-lucide="map-pin" class="w-6 h-6"></i>
                        <span class="text-sm font-medium dark:text-slate-300">{{ $user->ubicacion_nombre ?: 'Ubicación no definida' }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="phone" class="w-6 h-6"></i>
                        <span class="text-sm font-medium dark:text-slate-300">{{ $user->telefono_movil ?: 'Sin teléfono' }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="mail" class="w-6 h-6"></i>
                        <span class="text-sm font-medium truncate dark:text-slate-300">{{ $user->email }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Details (Right) -->
        <div class="flex-1 py-4 w-full">
            <form id="edit-profile-form" action="{{ route('chambeador.perfil.update') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <input type="file" name="avatar" id="avatar-input" accept="image/*" class="hidden">
                <div class="flex items-center gap-6 mb-2">
                    <div class="flex-1">
                        <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1 dark:text-slate-400">Nombre completo</label>
                        <input type="text" name="nombre_completo"
                            value="{{ old('nombre_completo', $user->nombre_completo) }}"
                            class="w-full text-2xl font-bold text-gray-500 uppercase tracking-tight bg-gray-100 border-b-2 border-gray-300 outline-none pb-1 transition cursor-not-allowed dark:bg-slate-900 dark:border-slate-700 dark:text-slate-400"
                            placeholder="Nombre completo" readonly>
                    </div>
                </div>
                @error('oficios')
                    <p class="text-red-500 text-xs mb-2">{{ $message }}</p>
                @enderror
                <p class="text-xs text-orange-600 font-bold mb-4 italic dark:text-orange-400">
                    Miembro desde
                    {{ $user->fecha_registro ? \Carbon\Carbon::parse($user->fecha_registro)->diffForHumans() : 'recién' }}
                </p>

                {{-- OFICIO(S) SECTION --}}
                <section class="mb-6">
                    <h2 class="text-gray-600 font-semibold mb-3 uppercase text-xs tracking-wider flex items-center gap-2 dark:text-slate-300">
                        <span>Mis Oficios</span>
                        <span class="text-[10px] font-normal text-gray-400 normal-case">(Selecciona uno o más)</span>
                    </h2>
                    @php
                        $iconMap = [
                            'Plomeria'    => ['icon'=>'droplets',   'color'=>'#0284C7','bg'=>'#e0f2fe'],
                            'Electricidad'=> ['icon'=>'zap',        'color'=>'#D97706','bg'=>'#fef3c7'],
                            'Carpinteria' => ['icon'=>'hammer',     'color'=>'#92400E','bg'=>'#fef4e4'],
                            'Albañileria' => ['icon'=>'layers',     'color'=>'#475569','bg'=>'#f1f5f9'],
                            'Pintura'     => ['icon'=>'paintbrush', 'color'=>'#7C3AED','bg'=>'#ede9fe'],
                            'Jardineria'  => ['icon'=>'leaf',       'color'=>'#16A34A','bg'=>'#dcfce7'],
                            'Limpieza'    => ['icon'=>'sparkles',   'color'=>'#EC4899','bg'=>'#fce7f3'],
                            'Mecanica'    => ['icon'=>'wrench',     'color'=>'#EA580C','bg'=>'#fff0e6'],
                            'Tecnologia'  => ['icon'=>'monitor',    'color'=>'#0D9488','bg'=>'#ccfbf1'],
                            'Herreria'    => ['icon'=>'settings',   'color'=>'#64748B','bg'=>'#f8fafc'],
                            'Cerrajeria'  => ['icon'=>'key-round',  'color'=>'#B45309','bg'=>'#fef9c3'],
                        ];
                        $oldOficios = old('oficios', $selectedIds ?? []);
                    @endphp
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-6">
                        @foreach($categorias as $cat)
                            @php
                                $cfg  = $iconMap[$cat->nombre_servicio] ?? ['icon'=>'briefcase','color'=>'#6B7280','bg'=>'#F3F4F6'];
                                $checked = in_array($cat->id_categoria, array_map('intval', (array)$oldOficios));
                            @endphp
                            {{-- Sin atributo "for": el checkbox ya está dentro del label, el "for" era redundante
                                 y causaba que el navegador hiciera scroll-into-view al elemento sr-only --}}
                            <label class="oficio-card w-full cursor-pointer flex items-center gap-3 px-4 py-2.5 rounded-xl border-2 transition-all duration-200 select-none
                                       {{ $checked ? 'border-blue-500 ring-2 ring-blue-300 bg-blue-50 dark:bg-blue-900/30 text-blue-800 dark:text-blue-200' : 'bg-white border-gray-100 text-gray-600 hover:border-blue-200 hover:scale-105 active:scale-95 shadow-sm dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300 dark:hover:border-blue-500/50' }}">
                                <input type="checkbox"
                                    name="oficios[]"
                                    value="{{ $cat->id_categoria }}"
                                    class="oficio-checkbox"
                                    tabindex="-1"
                                    style="position:absolute;opacity:0;width:0;height:0;pointer-events:none;"
                                    {{ $checked ? 'checked' : '' }}>
                                <i data-lucide="{{ $cfg['icon'] }}" class="w-5 h-5 flex-shrink-0" style="color: {{ $cfg['color'] }}"></i>
                                <div class="flex flex-col items-start text-left">
                                    <span class="text-xs font-bold whitespace-nowrap">{{ $cat->nombre_servicio }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    <script>
                        (function() {
                            // Encontrar el contenedor scrollable
                            function getScrollContainer() {
                                return document.querySelector('main > div.overflow-y-auto') ||
                                       document.querySelector('.overflow-y-auto') ||
                                       window;
                            }

                            document.querySelectorAll('.oficio-card').forEach(function(card) {
                                // mousedown: guardar posición de scroll ANTES de que el checkbox cambie
                                card.addEventListener('mousedown', function(e) {
                                    var container = getScrollContainer();
                                    var savedScroll = (container === window) ? window.scrollY : container.scrollTop;
                                    // Restaurar la posición en el próximo tick (después del focus/scroll automático)
                                    setTimeout(function() {
                                        if (container === window) {
                                            window.scrollTo(0, savedScroll);
                                        } else {
                                            container.scrollTop = savedScroll;
                                        }
                                    }, 0);
                                });

                                // También manejar el toque en móviles
                                card.addEventListener('touchstart', function(e) {
                                    var container = getScrollContainer();
                                    var savedScroll = (container === window) ? window.scrollY : container.scrollTop;
                                    setTimeout(function() {
                                        if (container === window) {
                                            window.scrollTo(0, savedScroll);
                                        } else {
                                            container.scrollTop = savedScroll;
                                        }
                                    }, 0);
                                }, { passive: true });
                            });

                            document.querySelectorAll('.oficio-checkbox').forEach(function(cb) {
                                cb.addEventListener('change', function() {
                                    var card = this.closest('.oficio-card');
                                    if (this.checked) {
                                        card.classList.add('border-blue-500','ring-2','ring-blue-300','bg-blue-50','dark:bg-blue-900/30','text-blue-800','dark:text-blue-200');
                                        card.classList.remove('bg-white','border-gray-100','text-gray-600','hover:border-blue-200','hover:scale-105','active:scale-95','shadow-sm','dark:bg-slate-800','dark:border-slate-700','dark:text-slate-300','dark:hover:border-blue-500/50');
                                    } else {
                                        card.classList.remove('border-blue-500','ring-2','ring-blue-300','bg-blue-50','dark:bg-blue-900/30','text-blue-800','dark:text-blue-200');
                                        card.classList.add('bg-white','border-gray-100','text-gray-600','hover:border-blue-200','hover:scale-105','active:scale-95','shadow-sm','dark:bg-slate-800','dark:border-slate-700','dark:text-slate-300','dark:hover:border-blue-500/50');
                                    }
                                });
                            });
                        })();
                    </script>
                </section>

                <div class="space-y-6">
                    <section>
                        <h2 class="text-gray-600 font-semibold mb-2 uppercase text-xs tracking-wider dark:text-slate-300">Descripción</h2>
                        <textarea id="descripcion" name="descripcion" rows="4" maxlength="1000"
                            class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-500 outline-none transition-all text-sm dark:bg-slate-800 dark:border-slate-700 dark:text-white dark:focus:ring-blue-500"
                            placeholder="Cuéntanos sobre tu experiencia y servicios...">{{ old('descripcion', $user->descripcion) }}</textarea>
                        <div class="flex justify-end mt-1">
                            <span id="char-count" class="text-[10px] font-bold text-gray-300 dark:text-slate-500">0 / 1000</span>
                        </div>
                    </section>

                    <section>
                        <h2 class="text-gray-600 font-semibold mb-2 uppercase text-xs tracking-wider dark:text-slate-300">Teléfono Móvil (10
                            dígitos)</h2>
                        <input type="text" name="telefono_movil" value="{{ old('telefono_movil', $user->telefono_movil) }}"
                            maxlength="10" minlength="10" pattern="[0-9]{10}"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                            class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-500 outline-none transition-all text-sm font-mono tracking-widest dark:bg-slate-800 dark:border-slate-700 dark:text-white dark:focus:ring-blue-500"
                            placeholder="Ej: 2221234567" required>
                    </section>

                    <section>
                        <h2 class="text-gray-600 font-semibold mb-4 uppercase text-xs tracking-wider dark:text-slate-300">Ubicación</h2>

                        {{-- Field for place name --}}
                        <div class="space-y-1 mb-4">
                            <label class="block text-xs font-semibold text-gray-500 uppercase dark:text-slate-400">Nombre del lugar</label>
                            <input type="text" name="ubicacion_nombre" id="ubicacion_nombre"
                                value="{{ old('ubicacion_nombre', $user->ubicacion_nombre) }}"
                                class="w-full p-3 bg-gray-100 border border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-500 outline-none transition-all text-sm cursor-not-allowed dark:bg-slate-900 dark:border-slate-700 dark:text-slate-400"
                                placeholder="Ej: Puebla, Pue." readonly>
                        </div>

                        {{-- Hidden coord inputs --}}
                        <input type="hidden" name="coordenada_latitud" id="coordenada_latitud"
                            value="{{ old('coordenada_latitud', $user->coordenada_latitud) }}">
                        <input type="hidden" name="coordenada_longitud" id="coordenada_longitud"
                            value="{{ old('coordenada_longitud', $user->coordenada_longitud) }}">

                        {{-- Geo Status & Button (Matching Client Design) --}}
                        <div class="bg-blue-50 text-blue-800 p-3 rounded-xl text-xs flex items-center gap-2 mb-4 border border-blue-100 dark:bg-blue-900/30 dark:border-blue-800/50 dark:text-blue-200"
                            id="geo-status">
                            <i data-lucide="map-pin" class="w-4 h-4 shrink-0"></i>
                            <span id="geo-text" class="font-medium">Obtener mi ubicación actual automáticamente</span>
                            <button type="button" id="geo-btn"
                                class="ml-auto text-[10px] bg-blue-600 text-white px-3 py-1.5 rounded-lg hover:bg-blue-700 transition font-bold shrink-0 uppercase tracking-wider dark:bg-blue-500 dark:hover:bg-blue-600">
                                Obtener
                            </button>
                        </div>

                        {{-- Interactive Map Preview --}}
                        <div id="map-container"
                            class="border-2 border-gray-400 rounded-2xl overflow-hidden w-full max-w-md h-64 shadow-lg transition-all dark:border-slate-700
                                            {{ ($user->coordenada_latitud && $user->coordenada_longitud) ? '' : 'hidden' }}">
                            <iframe id="map-iframe" src="{{ ($user->coordenada_latitud && $user->coordenada_longitud)
        ? 'https://maps.google.com/maps?q=' . $user->coordenada_latitud . ',' . $user->coordenada_longitud . '&z=15&output=embed'
        : '' }}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </section>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 mt-8 pt-8 border-t border-gray-200 dark:border-slate-700 w-full justify-center pb-32 md:pb-8">
                        <button type="submit" form="edit-profile-form"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-10 rounded-xl shadow-lg transition text-center dark:bg-blue-500 dark:hover:bg-blue-600 w-full sm:w-auto text-lg order-1 sm:order-2">
                            Guardar
                        </button>
                        <a href="{{ route('chambeador.miperfil') }}"
                            class="bg-red-500 hover:bg-red-600 text-white font-bold py-3 px-10 rounded-xl shadow-md transition text-center flex items-center justify-center dark:bg-red-600 dark:hover:bg-red-700 w-full sm:w-auto text-lg order-2 sm:order-1">
                            Cancelar
                        </a>
                    </div>
                </div>
            </form>
        </div>

    </div>

    {{-- Geolocation & Map Logic --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const geoBtn = document.getElementById('geo-btn');
            const geoText = document.getElementById('geo-text');
            const geoStatus = document.getElementById('geo-status');
            const latInput = document.getElementById('coordenada_latitud');
            const lonInput = document.getElementById('coordenada_longitud');
            const mapContainer = document.getElementById('map-container');
            const mapIframe = document.getElementById('map-iframe');
            const ubicInput = document.getElementById('ubicacion_nombre');

            // Preview de Avatar
            const avatarInput = document.getElementById('avatar-input');
            const avatarPreview = document.getElementById('avatar-preview');
            const avatarPlaceholder = document.getElementById('avatar-placeholder');

            avatarInput.addEventListener('change', function () {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        avatarPreview.src = e.target.result;
                        avatarPreview.classList.remove('hidden');
                        if (avatarPlaceholder) avatarPlaceholder.classList.add('hidden');
                    }
                    reader.readAsDataURL(file);
                }
            });

            // Character Counter
            const descArea = document.getElementById('descripcion');
            const countSpan = document.getElementById('char-count');
            
            function updateCounter() {
                const len = descArea.value.length;
                countSpan.textContent = `${len} / 1000`;
                if (len >= 1000) {
                    countSpan.className = 'text-[10px] font-bold text-red-500';
                } else if (len >= 950) {
                    countSpan.className = 'text-[10px] font-bold text-orange-500';
                } else {
                    countSpan.className = 'text-[10px] font-bold text-gray-300';
                }
            }
            descArea.addEventListener('input', updateCounter);
            updateCounter();

            // ─── Reverse geocoding con Nominatim (gratuito, mayor precisión) ─────
            async function obtenerNombreLugar(lat, lon) {
                try {
                    const res = await fetch(
                        `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lon}&zoom=18&addressdetails=1&accept-language=es`,
                        { headers: { 'Accept-Language': 'es' } }
                    );
                    const data = await res.json();
                    const addr = data.address || {};

                    // Prioridad: colonia > barrio > pueblo > ciudad > municipio > estado
                    const colonia = addr.suburb || addr.neighbourhood || addr.quarter || addr.village || addr.hamlet || '';
                    const ciudad  = addr.city || addr.town || addr.municipality || addr.county || '';
                    const estado  = addr.state || '';

                    const partes = [colonia, ciudad, estado].filter(Boolean);
                    return partes.length ? partes.join(', ') : (data.display_name?.split(',').slice(0, 4).join(',').trim() || '');
                } catch (e) {
                    return '';
                }
            }
            // ─────────────────────────────────────────────────────────────────────

            geoBtn.addEventListener('click', function () {
                if (!navigator.geolocation) {
                    geoText.textContent = 'Tu navegador no soporta geolocalización.';
                    return;
                }
                geoText.textContent = 'Obteniendo ubicación...';
                geoBtn.disabled = true;

                navigator.geolocation.getCurrentPosition(
                    async function (pos) {
                        const lat = pos.coords.latitude;
                        const lon = pos.coords.longitude;

                        // 1. Guardar coordenadas en los campos ocultos
                        latInput.value = lat;
                        lonInput.value = lon;

                        // 2. Obtener nombre del lugar con colonia incluida
                        geoText.textContent = 'Obteniendo dirección...';
                        const nombreLugar = await obtenerNombreLugar(lat, lon);
                        if (nombreLugar) {
                            ubicInput.value = nombreLugar;
                            ubicInput.classList.add('ring-2', 'ring-green-400');
                        }

                        // 3. Actualizar mapa
                        mapIframe.src = `https://maps.google.com/maps?q=${lat},${lon}&z=16&output=embed`;
                        mapContainer.classList.remove('hidden');

                        // 4. Estado visual (Verde)
                        geoStatus.className = 'p-3 rounded-xl text-xs flex items-center gap-2 mb-4 border bg-green-50 text-green-800 border-green-100 dark:bg-green-900/30 dark:border-green-800/50 dark:text-green-200';
                        geoText.textContent = nombreLugar ? `✓ ${nombreLugar}` : 'Ubicación obtenida correctamente';
                        geoBtn.textContent = 'Actualizar';
                        geoBtn.disabled = false;
                        geoBtn.className = 'ml-auto text-[10px] text-white px-3 py-1.5 rounded-lg transition font-bold shrink-0 uppercase tracking-wider bg-green-600 hover:bg-green-700 dark:bg-green-500 dark:hover:bg-green-600';
                    },
                    function (err) {
                        geoStatus.className = 'p-3 rounded-xl text-xs flex items-center gap-2 mb-4 border bg-red-50 text-red-800 border-red-100 dark:bg-red-900/30 dark:border-red-800/50 dark:text-red-200';
                        let msg = 'Error al obtener ubicación.';
                        if (err.code === 1) msg = 'Permiso de ubicación denegado. Actívalo en tu navegador.';
                        else if (err.code === 2) msg = 'Ubicación no disponible. Verifica tu conexión.';
                        else if (err.code === 3) msg = 'Tiempo agotado. Intenta de nuevo.';
                        geoText.textContent = msg;
                        geoBtn.textContent = 'Reintentar';
                        geoBtn.disabled = false;
                        geoBtn.className = 'ml-auto text-[10px] text-white px-3 py-1.5 rounded-lg transition font-bold shrink-0 uppercase tracking-wider bg-red-600 hover:bg-red-700 dark:bg-red-500 dark:hover:bg-red-600';
                    },
                    { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
                );
            });

            // Prevent form submission if no coordinates
            const profileForm = document.getElementById('edit-profile-form');
            profileForm.addEventListener('submit', function (e) {
                if (!latInput.value || !lonInput.value) {
                    e.preventDefault();
                    geoStatus.className = 'p-3 rounded-xl text-xs flex items-center gap-2 mb-4 border bg-red-50 text-red-800 border-red-500 ring-2 ring-red-200 dark:bg-red-900/30 dark:border-red-600 dark:text-red-200 dark:ring-red-900';
                    geoText.textContent = '¡La ubicación es obligatoria! Presiona "Obtener".';
                    geoBtn.focus();
                }
            });
        });
    </script>
@endsection