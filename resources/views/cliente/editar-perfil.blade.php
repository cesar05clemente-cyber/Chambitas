@extends('layouts.cliente')

@section('title', 'Editar Perfil')

@section('content')
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row gap-12 items-start pt-4">

        {{-- Tarjeta Izquierda --}}
        <div class="w-full md:w-80 flex flex-col items-center">
            <div class="relative z-10 -mb-24 group">
                <div
                    class="w-56 h-56 bg-gray-300 rounded-full border-4 border-gray-400 shadow-md flex items-center justify-center overflow-hidden relative dark:bg-slate-700 dark:border-slate-600">
                    @if($user->avatar)
                        <img id="avatar-preview" src="{{ $user->avatar }}" alt="Avatar" class="w-full h-full object-cover">
                    @else
                        <div id="avatar-placeholder" class="flex items-center justify-center w-full h-full">
                            <i data-lucide="camera" class="w-16 h-16 text-black dark:text-white"></i>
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

            {{-- Bloque Naranja —preview de datos actuales --}}
            <div class="bg-[#E69E2E] w-full pt-28 pb-8 px-8 rounded-2xl shadow-xl text-black dark:bg-slate-800 dark:text-white dark:border dark:border-orange-500/30">
                <div class="text-center mb-6">
                    @php
                        $rating = $user->promedio_estrellas ?? 0;
                    @endphp
                    <h3 class="text-4xl font-bold">{{ number_format($rating, 1, ',', '') }}</h3>
                    <div class="flex justify-center gap-1 mt-1">
                        @for($i = 1; $i <= 5; $i++)
                            <i data-lucide="star"
                                class="w-6 h-6 {{ $i <= round($rating) ? 'fill-current text-yellow-400' : 'text-gray-800 dark:text-slate-600' }}"></i>
                        @endfor
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <i data-lucide="map-pin" class="w-5 h-5 shrink-0 mt-0.5"></i>
                        <span class="text-xs font-bold" id="preview-ubicacion">
                            {{ $user->ubicacion_nombre ?: '—' }}
                        </span>
                    </div>
                    <div class="flex items-start gap-3">
                        <i data-lucide="phone" class="w-5 h-5 shrink-0"></i>
                        <span class="text-xs font-bold">
                            {{ $user->telefono_movil ?: '—' }}
                        </span>
                    </div>
                    <div class="flex items-start gap-3">
                        <i data-lucide="mail" class="w-5 h-5 shrink-0"></i>
                        <span class="text-xs font-bold break-all">
                            {{ $user->email }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Botones --}}
            <div class="mt-12 flex flex-col gap-4 w-full items-center">
                <div class="flex gap-4">
                    <button type="submit" form="perfil-form"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-10 rounded-lg shadow-md transition text-sm">
                        Guardar
                    </button>
                    <a href="{{ route('cliente.miperfil') }}"
                        class="bg-[#E53E3E] hover:bg-red-700 text-white font-bold py-2.5 px-10 rounded-lg shadow-md transition text-sm inline-block text-center">
                        Cancelar
                    </a>
                </div>
            </div>
        </div>

        {{-- Panel Derecho: Formulario --}}
        <div class="flex-1 pt-4 w-full">
            @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-800 rounded-xl px-4 py-3 text-sm dark:bg-red-900/20 dark:border-red-800 dark:text-red-400">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form id="perfil-form" action="{{ route('cliente.perfil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <input type="file" name="avatar" id="avatar-input" accept="image/*" class="hidden">

                {{-- Nombre --}}
                <div class="mb-2">
                    <div class="flex items-center gap-6 mb-1 flex-wrap">
                        <div class="flex-1">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1 dark:text-gray-400">Nombre completo</label>
                            <input type="text" name="nombre_completo" id="nombre_completo"
                                value="{{ old('nombre_completo', $user->nombre_completo) }}"
                                placeholder="Tu nombre completo"
                                class="w-full text-2xl font-bold text-gray-500 uppercase tracking-tight bg-gray-100 border-b-2 border-gray-300 outline-none pb-1 transition cursor-not-allowed dark:bg-slate-900/50 dark:border-slate-700 dark:text-slate-400"
                                readonly>
                        </div>
                    </div>
                    <p class="text-[10px] text-orange-500 font-bold mt-2 italic dark:text-orange-400">
                        Miembro desde
                        {{ $user->fecha_registro ? \Carbon\Carbon::parse($user->fecha_registro)->diffForHumans() : 'hace un momento' }}
                    </p>
                </div>

                {{-- Teléfono --}}
                <div class="space-y-1">
                    <label class="block text-sm font-bold text-gray-800 dark:text-gray-200">Teléfono (10 dígitos)</label>
                    <input type="text" name="telefono_movil" id="telefono_movil"
                        value="{{ old('telefono_movil', $user->telefono_movil) }}" maxlength="10" minlength="10"
                        pattern="[0-9]{10}" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        placeholder="Ej: 5512345678"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all text-gray-700 font-mono tracking-widest dark:bg-slate-900 dark:border-slate-700 dark:text-white dark:focus:ring-blue-600"
                        required>
                </div>

                {{-- Descripción --}}
                <div class="space-y-1">
                    <label class="block text-sm font-bold text-gray-800 dark:text-gray-200">Descripción</label>
                    <textarea name="descripcion" id="descripcion" rows="4" maxlength="1000"
                        placeholder="Cuéntanos sobre ti, qué tipo de trabajos buscas, tus preferencias, etc."
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all placeholder-gray-400 resize-none dark:bg-slate-900 dark:border-slate-700 dark:text-white dark:focus:ring-blue-600 dark:placeholder-slate-500">{{ old('descripcion', $user->descripcion) }}</textarea>
                    <div class="flex justify-end mt-1">
                        <span id="char-count" class="text-[10px] font-bold text-gray-400">0 / 1000</span>
                    </div>
                </div>

                {{-- Ubicación --}}
                <div class="space-y-3">
                    <h2 class="text-gray-600 font-bold text-sm uppercase dark:text-slate-400">Ubicación</h2>

                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-gray-600 dark:text-slate-400">Nombre del lugar</label>
                        <input type="text" name="ubicacion_nombre" id="ubicacion_nombre"
                            value="{{ old('ubicacion_nombre', $user->ubicacion_nombre) }}"
                            placeholder="Ej: San Pablo York, Puebla"
                            class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all text-gray-700 cursor-not-allowed dark:bg-slate-900/50 dark:border-slate-700 dark:text-slate-400" 
                            readonly>
                    </div>

                    {{-- Hidden coord inputs --}}
                    <input type="hidden" name="coordenada_latitud" id="coordenada_latitud"
                        value="{{ old('coordenada_latitud', $user->coordenada_latitud) }}">
                    <input type="hidden" name="coordenada_longitud" id="coordenada_longitud"
                        value="{{ old('coordenada_longitud', $user->coordenada_longitud) }}">

                    {{-- Geo Status --}}
                    <div class="bg-blue-50 text-blue-800 p-3 rounded-lg text-sm flex items-start gap-2 dark:bg-blue-900/20 dark:text-blue-400" id="geo-status">
                        <i data-lucide="map-pin" class="w-5 h-5 shrink-0"></i>
                        <span id="geo-text">Obtener mi ubicación actual automáticamente</span>
                        <button type="button" id="geo-btn"
                            class="ml-auto text-xs bg-blue-600 text-white px-3 py-1 rounded-lg hover:bg-blue-700 transition shrink-0">
                            Obtener
                        </button>
                    </div>

                    {{-- Mapa preview --}}
                    <div id="map-container" class="border-2 border-gray-300 rounded-2xl overflow-hidden w-full max-w-md h-64 shadow-lg dark:border-slate-700
                                {{ ($user->coordenada_latitud && $user->coordenada_longitud) ? '' : 'hidden' }}">
                        <iframe id="map-iframe" src="{{ ($user->coordenada_latitud && $user->coordenada_longitud)
        ? 'https://maps.google.com/maps?q=' . $user->coordenada_latitud . ',' . $user->coordenada_longitud . '&z=15&output=embed'
        : '' }}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>

            </form>
        </div>
    </div>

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
            const previewUbic = document.getElementById('preview-ubicacion');

            // Preview de Avatar
            const avatarInput = document.getElementById('avatar-input');
            const avatarPreview = document.getElementById('avatar-preview');
            const avatarPlaceholder = document.getElementById('avatar-placeholder');

            avatarInput.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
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
                    countSpan.className = 'text-[10px] font-bold text-gray-400';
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

                        // 1. Guardar coordenadas en inputs ocultos
                        latInput.value = lat;
                        lonInput.value = lon;

                        // 2. Obtener nombre del lugar con colonia incluida
                        geoText.textContent = 'Obteniendo dirección...';
                        const nombreLugar = await obtenerNombreLugar(lat, lon);
                        if (nombreLugar) {
                            ubicInput.value = nombreLugar;
                            ubicInput.classList.add('ring-2', 'ring-green-400');
                            if (previewUbic) previewUbic.textContent = nombreLugar;
                        }

                        // 3. Actualizar mapa
                        mapIframe.src = `https://maps.google.com/maps?q=${lat},${lon}&z=16&output=embed`;
                        mapContainer.classList.remove('hidden');

                        // 4. Actualizar estado visual (Verde)
                        geoStatus.classList.remove('bg-blue-50', 'text-blue-800', 'dark:bg-blue-900/20', 'dark:text-blue-400');
                        geoStatus.classList.add('bg-green-50', 'text-green-800', 'dark:bg-green-900/20', 'dark:text-green-400');
                        geoText.textContent = nombreLugar ? `✓ ${nombreLugar}` : 'Ubicación obtenida correctamente';
                        geoBtn.textContent = 'Actualizar';
                        geoBtn.disabled = false;
                        geoBtn.classList.remove('bg-blue-600', 'hover:bg-blue-700');
                        geoBtn.classList.add('bg-green-600', 'hover:bg-green-700');
                    },
                    function (err) {
                        geoStatus.classList.remove('bg-blue-50', 'text-blue-800', 'dark:bg-blue-900/20', 'dark:text-blue-400');
                        geoStatus.classList.add('bg-red-50', 'text-red-800', 'dark:bg-red-900/20', 'dark:text-red-400');
                        let msg = 'Error al obtener ubicación.';
                        if (err.code === 1) msg = 'Permiso de ubicación denegado. Actívalo en tu navegador.';
                        else if (err.code === 2) msg = 'Ubicación no disponible. Verifica tu conexión.';
                        else if (err.code === 3) msg = 'Tiempo agotado. Intenta de nuevo.';
                        geoText.textContent = msg;
                        geoBtn.textContent = 'Reintentar';
                        geoBtn.disabled = false;
                        geoBtn.classList.remove('bg-blue-600', 'hover:bg-blue-700');
                        geoBtn.classList.add('bg-red-600', 'hover:bg-red-700');
                    },
                    { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
                );
            });

            // Prevent form submission if no coordinates
            const profileForm = document.getElementById('perfil-form');
            profileForm.addEventListener('submit', function (e) {
                if (!latInput.value || !lonInput.value) {
                    e.preventDefault();
                    geoStatus.classList.remove('bg-blue-50', 'bg-green-50', 'dark:bg-blue-900/20', 'dark:bg-green-900/20');
                    geoStatus.classList.add('bg-red-50', 'border-red-500', 'ring-2', 'ring-red-200', 'dark:bg-red-900/20', 'dark:border-red-800', 'dark:ring-red-900/50');
                    geoText.textContent = '¡La ubicación es obligatoria! Presiona "Obtener".';
                    geoBtn.focus();
                }
            });
        });
    </script>
@endsection