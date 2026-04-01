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

                    {{-- Mapa preview --}}
                    <div id="map-container"
                        class="border-2 border-gray-300 rounded-2xl overflow-hidden w-full h-48 shadow-lg hidden">
                        <iframe id="map-iframe" src="" width="100%" height="100%" style="border:0;" allowfullscreen=""
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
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
            const geoBtn = document.getElementById('geo-btn');
            const geoText = document.getElementById('geo-text');
            const geoStatus = document.getElementById('geo-status');
            const latInput = document.getElementById('coordenada_latitud');
            const lonInput = document.getElementById('coordenada_longitud');
            const mapContainer = document.getElementById('map-container');
            const mapIframe = document.getElementById('map-iframe');
            const ubicInput = document.getElementById('ubicacion_nombre');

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
                    const ciudad = addr.city || addr.town || addr.municipality || addr.county || '';
                    const estado = addr.state || '';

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

                        // 1. Guardar coordenadas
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

                        // 4. Actualizar estado visual (Verde)
                        geoStatus.classList.remove('bg-blue-50', 'text-blue-800');
                        geoStatus.classList.add('bg-green-50', 'text-green-800');
                        geoText.textContent = nombreLugar ? `✓ ${nombreLugar}` : 'Ubicación obtenida correctamente';
                        geoBtn.textContent = 'Actualizar';
                        geoBtn.disabled = false;
                        geoBtn.classList.remove('bg-blue-600', 'hover:bg-blue-700');
                        geoBtn.classList.add('bg-green-600', 'hover:bg-green-700');
                    },
                    function (err) {
                        geoStatus.classList.remove('bg-blue-50', 'text-blue-800');
                        geoStatus.classList.add('bg-red-50', 'text-red-800');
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
        });
    </script>
@endsection