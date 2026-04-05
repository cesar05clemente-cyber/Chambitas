@extends('layouts.guest')

@section('title', 'Completar Registro - Chambitas')

@push('styles')
    <style>
        .bg-chambitas-blue {
            background-color: #2563EB;
        }
    </style>
@endpush

@section('content')
    <div class="flex-1 flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-lg rounded-3xl shadow-xl p-8 md:p-12 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-2 bg-blue-600"></div>

            <div class="text-center mb-8">
                <h1 class="text-2xl font-black text-gray-900 tracking-tight">
                    ¡Casi listo, {{ $googleUser->name }}!
                </h1>
                <p class="text-gray-500 mt-2">Para brindarte el mejor servicio, necesitamos confirmar estos últimos datos.
                </p>
            </div>

            <form method="POST" action="{{ route('register.cliente.complete.store') }}" class="space-y-6">
                @csrf

                <!-- Phone -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2 text-sm">Teléfono (10 dígitos)</label>
                    <input type="tel" name="telefono" required pattern="[0-9]{10}" maxlength="10" minlength="10"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all font-mono tracking-widest"
                        placeholder="ej. 5512345678">
                    @error('telefono') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Ubicación --}}
                <div class="space-y-3">
                    <label class="block text-gray-700 font-bold mb-2 text-sm">Ubicación</label>

                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-gray-600">Nombre del lugar</label>
                        <input type="text" name="ubicacion_nombre" id="ubicacion_nombre"
                            value="{{ old('ubicacion_nombre') }}" placeholder="Presiona 'Obtener' para llenar"
                            class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all text-gray-700 cursor-not-allowed"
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
                            class="ml-auto text-xs bg-blue-600 text-white px-3 py-1 rounded-lg hover:bg-blue-700 transition shrink-0">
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

                <!-- Terms -->
                <div class="flex items-start pt-2">
                    <div class="flex items-center h-5">
                        <input id="terms" name="terms" type="checkbox" required
                            oninvalid="this.setCustomValidity('Falta marcar esta casilla')"
                            oninput="this.setCustomValidity('')"
                            class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded">
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="terms" class="font-medium text-gray-700">
                            Acepto los <a href="{{ route('legal.terminos-cliente') }}" target="_blank"
                                class="text-blue-600 hover:text-blue-500 underline">Términos</a>
                            y <a href="{{ route('legal.privacidad') }}" target="_blank"
                                class="text-blue-600 hover:text-blue-500 underline">Privacidad</a>
                        </label>
                        @error('terms') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-4 rounded-xl shadow-lg transform active:scale-95 transition-all text-lg">
                        Finalizar Registro
                    </button>
                    <a href="{{ route('login.cliente') }}"
                        class="block text-center mt-4 text-sm text-gray-500 hover:text-gray-800">Cancelar</a>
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
                if (nombre) { ubicInput.value = nombre; ubicInput.classList.add('ring-2', 'ring-blue-500'); }
                mapIframe.src = `https://maps.google.com/maps?q=${lat},${lon}&z=16&output=embed`;
                mapContainer.classList.remove('hidden');
                if (mapsBtn) mapsBtn.href = isNative ? `geo:${lat},${lon}?q=${lat},${lon}` : `https://www.google.com/maps?q=${lat},${lon}`;
                geoStatus.className = 'bg-green-50 text-green-800 p-3 rounded-lg text-sm flex items-start gap-2';
                geoText.textContent = nombre ? `✓ ${nombre}` : 'Ubicación obtenida correctamente';
                geoBtn.textContent = 'Actualizar'; geoBtn.disabled = false;
                geoBtn.className = 'ml-auto text-xs bg-green-600 text-white px-3 py-1 rounded-lg hover:bg-green-700 transition shrink-0';
            }

            function onGeoError(msg) {
                geoStatus.className = 'bg-red-50 text-red-800 p-3 rounded-lg text-sm flex items-start gap-2';
                geoText.textContent = msg; geoBtn.textContent = 'Reintentar'; geoBtn.disabled = false;
                geoBtn.className = 'ml-auto text-xs bg-red-600 text-white px-3 py-1 rounded-lg hover:bg-red-700 transition shrink-0';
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