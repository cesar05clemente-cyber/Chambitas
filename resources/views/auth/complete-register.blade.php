@extends('layouts.guest')

@section('title', 'Completar Registro - Chambitas')

@push('styles')
    <style>
        .bg-chambitas-yellow { background-color: #FBBF24; }
    </style>
@endpush

@section('content')
    <div class="flex-1 flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-lg rounded-3xl shadow-xl p-8 md:p-12 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-2 bg-chambitas-yellow"></div>

            <div class="text-center mb-8">
                <h1 class="text-2xl font-black text-gray-900 tracking-tight">
                    ¡Casi listo, {{ $googleUser->name }}!
                </h1>
                <p class="text-gray-500 mt-2">Para ser Chambeador, necesitamos validar tu identidad.</p>
            </div>

            <form method="POST" action="{{ route('register.chambeador.complete.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Phone -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2 text-sm">Teléfono Celular (10 dígitos)</label>
                    <input type="tel" name="telefono" required pattern="[0-9]{10}" maxlength="10" minlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:ring-2 focus:ring-yellow-400 outline-none transition-all"
                        placeholder="ej. 5512345678">
                     @error('telefono') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Oficios (Multi-Select Checkbox Grid) -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2 text-sm">Oficios (selecciona los que dominas)</label>
                    @error('oficios')
                        <p class="text-red-500 text-xs mb-2 font-semibold">{{ $message }}</p>
                    @enderror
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
                        $oldOficios = old('oficios', []);
                    @endphp
                    <div class="grid grid-cols-3 gap-2.5">
                        @foreach($categorias as $cat)
                            @php
                                $cfg = $iconMap[$cat->nombre_servicio] ?? ['icon'=>'briefcase','color'=>'#6B7280','bg'=>'#F3F4F6'];
                                $isChecked = in_array($cat->id_categoria, array_map('intval', (array)$oldOficios));
                            @endphp
                            <label for="cof_{{ $cat->id_categoria }}"
                                class="cof-card cursor-pointer rounded-xl border-2 p-2.5 flex flex-col items-center gap-1.5 transition-all select-none bg-gray-50
                                       {{ $isChecked ? 'border-yellow-400 ring-2 ring-yellow-300 bg-yellow-50' : 'border-gray-200 hover:border-yellow-300' }}">
                                <input type="checkbox"
                                    id="cof_{{ $cat->id_categoria }}"
                                    name="oficios[]"
                                    value="{{ $cat->id_categoria }}"
                                    class="sr-only cof-checkbox"
                                    {{ $isChecked ? 'checked' : '' }}>
                                <div class="w-9 h-9 rounded-full flex items-center justify-center" style="background:{{ $cfg['bg'] }}">
                                    <i data-lucide="{{ $cfg['icon'] }}" class="w-4 h-4" style="color:{{ $cfg['color'] }}"></i>
                                </div>
                                <span class="text-[10px] font-semibold text-center text-gray-700 leading-tight">{{ $cat->nombre_servicio }}</span>
                            </label>
                        @endforeach
                    </div>
                    <script>
                        document.querySelectorAll('.cof-checkbox').forEach(function(cb) {
                            cb.addEventListener('change', function() {
                                var card = this.closest('.cof-card');
                                if (this.checked) {
                                    card.classList.add('border-yellow-400','ring-2','ring-yellow-300','bg-yellow-50');
                                    card.classList.remove('border-gray-200');
                                } else {
                                    card.classList.remove('border-yellow-400','ring-2','ring-yellow-300','bg-yellow-50');
                                    card.classList.add('border-gray-200');
                                }
                            });
                        });
                    </script>
                </div>

                {{-- Ubicación --}}
                <div class="space-y-3">
                    <label class="block text-gray-700 font-bold mb-2 text-sm">Ubicación</label>

                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-gray-600">Nombre del lugar</label>
                        <input type="text" name="ubicacion_nombre" id="ubicacion_nombre"
                            value="{{ old('ubicacion_nombre') }}" placeholder="Presiona 'Obtener' para llenar"
                            class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-400 outline-none transition-all text-gray-700 cursor-not-allowed"
                            readonly required>
                        @error('ubicacion_nombre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Hidden coord inputs --}}
                    <input type="hidden" name="coordenada_latitud" id="coordenada_latitud"
                        value="{{ old('coordenada_latitud') }}">
                    <input type="hidden" name="coordenada_longitud" id="coordenada_longitud"
                        value="{{ old('coordenada_longitud') }}">
                    @error('coordenada_latitud') <p class="text-red-500 text-xs mt-1">Coordenadas requeridas.</p> @enderror

                    {{-- Geo Status --}}
                    <div class="bg-blue-50 text-blue-800 p-3 rounded-lg text-sm flex items-start gap-2" id="geo-status">
                        <i data-lucide="map-pin" class="w-5 h-5 shrink-0"></i>
                        <span id="geo-text">Obtener mi ubicación actual automáticamente</span>
                        <button type="button" id="geo-btn"
                            class="ml-auto text-xs bg-yellow-500 text-white px-3 py-1 rounded-lg hover:bg-yellow-600 transition shrink-0 font-bold">
                            Obtener
                        </button>
                    </div>

                    {{-- Mapa preview + Botón Abrir en Maps --}}
                    <div id="map-container" class="hidden space-y-2">
                        <div class="border-2 border-gray-300 rounded-2xl overflow-hidden w-full h-48 shadow-lg">
                            <iframe id="map-iframe" src="" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                        <a id="maps-btn" href="#" target="_blank"
                            class="flex items-center justify-center gap-2 w-full py-2.5 bg-gray-50 hover:bg-gray-100 border border-gray-300 text-gray-700 text-xs font-bold rounded-xl transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                            </svg>
                            Abrir en Maps
                        </a>
                    </div>
                </div>

                <!-- Document Upload -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2 text-sm">Foto de Identificación (INE/DNI)</label>
                    <div class="relative border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:bg-gray-50 transition-colors cursor-pointer group overflow-hidden h-64 flex items-center justify-center">
                        <input type="file" name="documento" id="documentoInput" required accept=".jpg,.jpeg,.png" 
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        
                        <!-- Placeholder -->
                        <div id="uploadPrompt" class="space-y-2 pointer-events-none transition-opacity duration-300">
                            <svg class="mx-auto h-12 w-12 text-gray-400 group-hover:text-yellow-500 transition-colors" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="text-sm text-gray-600">
                                <span class="font-medium text-yellow-600 hover:text-yellow-500">Sube un archivo</span>
                                <span class="pl-1">o arrástralo aquí</span>
                            </div>
                            <p class="text-xs text-gray-500">PNG, JPG hasta 5MB</p>
                        </div>

                        <!-- Preview -->
                        <img id="previewImage" src="#" alt="Vista previa" class="absolute inset-0 w-full h-full object-contain p-2 hidden pointer-events-none">
                    </div>
                     @error('documento') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <script>
                    document.getElementById('documentoInput').addEventListener('change', function(event) {
                        const file = event.target.files[0];
                        const prompt = document.getElementById('uploadPrompt');
                        const preview = document.getElementById('previewImage');

                        if (file) {
                            if (file.type.startsWith('image/')) {
                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    preview.src = e.target.result;
                                    preview.classList.remove('hidden');
                                    prompt.classList.add('opacity-0'); // Hide prompt visually but keep layout? Actually absolute positioning handles it.
                                    prompt.classList.add('hidden');
                                }
                                reader.readAsDataURL(file);
                            } else {
                                // For PDF or other files
                                preview.src = ''; 
                                preview.classList.add('hidden');
                                prompt.classList.remove('hidden');
                                // Could update text to show filename
                                prompt.querySelector('.text-gray-600').textContent = file.name;
                            }
                        }
                    });
                </script>

                <div class="pt-4">
                    <button type="submit"
                        class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-black py-4 rounded-xl shadow-lg transform active:scale-95 transition-all text-lg">
                        Finalizar Registro
                    </button>
                    <a href="{{ route('login') }}" class="block text-center mt-4 text-sm text-gray-500 hover:text-gray-800">Cancelar</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const geoBtn      = document.getElementById('geo-btn');
            const geoText     = document.getElementById('geo-text');
            const geoStatus   = document.getElementById('geo-status');
            const latInput    = document.getElementById('coordenada_latitud');
            const lonInput    = document.getElementById('coordenada_longitud');
            const mapContainer = document.getElementById('map-container');
            const mapIframe   = document.getElementById('map-iframe');
            const mapsBtn     = document.getElementById('maps-btn');
            const ubicInput   = document.getElementById('ubicacion_nombre');

            const isNative = !!(window.CapacitorPlugins && window.CapacitorPlugins.Geolocation
                                && window.Capacitor && window.Capacitor.isNativePlatform
                                && window.Capacitor.isNativePlatform());

            async function obtenerNombreLugar(lat, lon) {
                try {
                    const res = await fetch(
                        `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lon}&zoom=18&addressdetails=1`,
                        { headers: { 'Accept-Language': 'es' } }
                    );
                    const data = await res.json();
                    const addr = data.address || {};
                    const colonia = addr.suburb || addr.neighbourhood || addr.quarter || addr.village || addr.hamlet || '';
                    const ciudad  = addr.city || addr.town || addr.municipality || addr.county || '';
                    const estado  = addr.state || '';
                    const partes  = [colonia, ciudad, estado].filter(Boolean);
                    return partes.length ? partes.join(', ') : (data.display_name?.split(',').slice(0, 4).join(',').trim() || '');
                } catch { return ''; }
            }

            async function onCoordsObtained(lat, lon) {
                latInput.value = lat; lonInput.value = lon;
                geoText.textContent = 'Obteniendo dirección...';
                const nombre = await obtenerNombreLugar(lat, lon);
                if (nombre) { ubicInput.value = nombre; ubicInput.classList.add('ring-2', 'ring-yellow-400'); }
                mapIframe.src = `https://maps.google.com/maps?q=${lat},${lon}&z=16&output=embed`;
                mapContainer.classList.remove('hidden');
                if (mapsBtn) mapsBtn.href = isNative ? `geo:${lat},${lon}?q=${lat},${lon}` : `https://www.google.com/maps?q=${lat},${lon}`;
                geoStatus.className = 'bg-green-50 text-green-800 p-3 rounded-lg text-sm flex items-start gap-2';
                geoText.textContent = nombre ? `✓ ${nombre}` : 'Ubicación obtenida correctamente';
                geoBtn.textContent = 'Actualizar'; geoBtn.disabled = false;
                geoBtn.className = 'ml-auto text-xs bg-green-600 text-white px-3 py-1 rounded-lg hover:bg-green-700 transition shrink-0 font-bold';
            }

            function onGeoError(msg) {
                geoStatus.className = 'bg-red-50 text-red-800 p-3 rounded-lg text-sm flex items-start gap-2';
                geoText.textContent = msg; geoBtn.textContent = 'Reintentar'; geoBtn.disabled = false;
                geoBtn.className = 'ml-auto text-xs bg-red-600 text-white px-3 py-1 rounded-lg hover:bg-red-700 transition shrink-0 font-bold';
            }

            geoBtn.addEventListener('click', async function () {
                geoText.textContent = 'Obteniendo ubicación...';
                geoBtn.disabled = true; geoBtn.textContent = '...';

                if (isNative) {
                    try {
                        const { Geolocation } = window.CapacitorPlugins;
                        const pos = await Geolocation.getCurrentPosition({ enableHighAccuracy: true, timeout: 15000 });
                        await onCoordsObtained(pos.coords.latitude, pos.coords.longitude);
                    } catch (e) {
                        const msg = e.message || '';
                        if (msg.toLowerCase().includes('denied') || msg.toLowerCase().includes('permission')) {
                            onGeoError('Permiso denegado. Actívalo en Configuración → Chambitas → Ubicación');
                        } else {
                            onGeoError('Error: ' + (msg || 'intenta de nuevo'));
                        }
                    }
                } else {
                    if (!navigator.geolocation) { onGeoError('Tu navegador no soporta geolocalización.'); return; }
                    navigator.geolocation.getCurrentPosition(
                        async (pos) => await onCoordsObtained(pos.coords.latitude, pos.coords.longitude),
                        (err) => { const m={1:'Permiso denegado.',2:'Ubicación no disponible.',3:'Tiempo agotado.'}; onGeoError(m[err.code]||'Error.'); },
                        { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
                    );
                }
            });
        });
    </script>
@endsection
