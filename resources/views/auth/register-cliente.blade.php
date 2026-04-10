@extends('layouts.guest')

@section('title', 'Registro Cliente - Chambitas')

@push('styles')
    <style>
        .bg-chambitas-blue {
            background-color: #2563EB;
        }

        .text-chambitas-blue {
            color: #2563EB;
        }

        /* Hover effects */
        button:hover,
        a:hover {
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }
    </style>
@endpush

@section('content')
    <div class="flex-1 flex items-center justify-center p-4 md:p-8 dark:bg-slate-950 transition-colors duration-300">
        <div
            class="bg-blue-600 w-full max-w-lg rounded-3xl shadow-2xl p-8 md:p-12 dark:bg-slate-900 dark:border dark:border-blue-600/30">

            <!-- Header -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-white mb-4 dark:bg-slate-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600 dark:text-blue-400" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <h1 class="text-3xl font-black text-white tracking-tight">
                    Nuevo Cliente
                </h1>
                <p class="text-blue-100 mt-2 dark:text-blue-400/80">Regístrate para encontrar profesionales</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <!-- Hidden Role -->
                <input type="hidden" name="role" value="cliente">

                <!-- Full Name -->
                <div>
                    <label class="block text-white font-semibold ml-1 mb-1 text-sm dark:text-blue-400">Nombre
                        completo</label>
                    <input type="text" name="nombre_completo" id="nombre_completo" value="{{ old('nombre_completo') }}"
                        required
                        class="w-full px-4 py-3 bg-white rounded-xl border-none focus:ring-2 focus:ring-yellow-400 outline-none shadow-sm text-gray-900 @error('nombre_completo') ring-2 ring-red-500 @enderror dark:bg-slate-800 dark:text-white dark:placeholder-slate-500"
                        placeholder="Ej: Juan Pérez">
                    <p id="nombre-error" class="text-red-300 text-xs mt-1 ml-1 hidden"></p>
                    @error('nombre_completo')
                        <p class="text-red-300 text-xs mt-1 ml-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-white font-semibold ml-1 mb-1 text-sm dark:text-blue-400">Correo
                        electrónico</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full px-4 py-3 bg-white rounded-xl border-none focus:ring-2 focus:ring-yellow-400 outline-none shadow-sm text-gray-900 @error('email') ring-2 ring-red-500 @enderror dark:bg-slate-800 dark:text-white dark:placeholder-slate-500"
                        placeholder="ejemplo@correo.com">
                    @error('email')
                        <p class="text-red-300 text-xs mt-1 ml-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-white font-semibold ml-1 mb-1 text-sm dark:text-blue-400">Teléfono</label>
                    <input type="tel" name="telefono" value="{{ old('telefono') }}" maxlength="10" minlength="10"
                        pattern="[0-9]{10}" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        class="w-full px-4 py-3 bg-white rounded-xl border-none focus:ring-2 focus:ring-yellow-400 outline-none shadow-sm text-gray-900 @error('telefono') ring-2 ring-red-500 @enderror dark:bg-slate-800 dark:text-white dark:placeholder-slate-500"
                        placeholder="Solo números (10 dígitos)">
                    @error('telefono')
                        <p class="text-red-300 text-xs mt-1 ml-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Ubicación -->
                <div
                    class="bg-blue-700/40 p-5 rounded-2xl border border-blue-400/50 space-y-4 dark:bg-slate-800/40 dark:border-slate-700">
                    <label
                        class="block text-white font-bold ml-1 mb-1 text-sm uppercase tracking-wider text-blue-100 dark:text-blue-400">Ubicación</label>

                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-blue-200 ml-1 dark:text-slate-400">Nombre del lugar
                            (Automático)</label>
                        <input type="text" name="ubicacion_nombre" id="ubicacion_nombre"
                            value="{{ old('ubicacion_nombre') }}" placeholder="Presiona 'Obtener' para llenar"
                            class="w-full px-4 py-3 bg-white/90 border-none rounded-xl focus:ring-yellow-400 outline-none shadow-sm text-gray-900 cursor-not-allowed dark:bg-slate-700 dark:text-white"
                            readonly required>
                        @error('ubicacion_nombre') <p class="text-red-300 text-xs mt-1 ml-1 font-semibold">{{ $message }}
                        </p> @enderror
                    </div>

                    {{-- Hidden coord inputs --}}
                    <input type="hidden" name="coordenada_latitud" id="coordenada_latitud"
                        value="{{ old('coordenada_latitud') }}">
                    <input type="hidden" name="coordenada_longitud" id="coordenada_longitud"
                        value="{{ old('coordenada_longitud') }}">

                    {{-- Geo Status & Button --}}
                    <div class="bg-blue-900/40 text-blue-100 p-3 rounded-xl text-sm flex items-center gap-2 border border-blue-400/30 dark:border-slate-600"
                        id="geo-status">
                        <i data-lucide="map-pin" class="w-5 h-5 shrink-0 text-blue-300 dark:text-blue-400"></i>
                        <span id="geo-text" class="font-medium text-xs">Obtener mi ubicación actual automáticamente</span>
                        <button type="button" id="geo-btn"
                            class="ml-auto text-xs bg-yellow-400 text-blue-900 px-4 py-2 rounded-lg hover:bg-yellow-300 transition font-bold shrink-0 shadow-md">
                            Obtener
                        </button>
                    </div>

                    {{-- Mapa preview + Botón Abrir en Maps --}}
                    <div id="map-container" class="hidden space-y-2">
                        <div
                            class="border-2 border-blue-400/30 rounded-2xl overflow-hidden w-full h-40 shadow-inner dark:border-slate-700">
                            <iframe id="map-iframe" src="" width="100%" height="100%" style="border:0;" allowfullscreen=""
                                loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                        <a id="maps-btn" href="#" target="_blank"
                            class="flex items-center justify-center gap-2 w-full py-2.5 bg-white/10 hover:bg-white/20 border border-blue-400/40 text-white text-xs font-bold rounded-xl transition dark:bg-slate-800/40 dark:border-slate-700 dark:text-slate-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-green-300 dark:text-green-400"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                            </svg>
                            Abrir en Maps
                        </a>
                    </div>
                </div>

                <!-- Passwords -->
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label
                            class="block text-white font-semibold ml-1 mb-1 text-sm dark:text-blue-400">Contraseña</label>
                        <div class="relative">
                            <input type="password" name="password" id="password" required
                                oninput="this.value = this.value.replace(/\s/g, '')"
                                class="w-full px-4 py-3 bg-white rounded-xl border-none focus:ring-2 focus:ring-yellow-400 outline-none shadow-sm text-gray-900 pr-10 @error('password') ring-2 ring-red-500 @enderror dark:bg-slate-800 dark:text-white dark:placeholder-slate-500"">
                                <button type=" button" onclick="togglePassword('password', 'eye-icon-pass')"
                                class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500 hover:text-gray-700 focus:outline-none">
                            <svg id="eye-icon-pass" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-red-300 text-xs mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-white font-semibold ml-1 mb-1 text-sm dark:text-blue-400">Confirmar
                            Contraseña</label>
                        <div class="relative">
                            <input type="password" name="password_confirmation" id="password_confirmation" required
                                oninput="this.value = this.value.replace(/\s/g, '')"
                                class="w-full px-4 py-3 bg-white rounded-xl border-none focus:ring-2 focus:ring-yellow-400 outline-none shadow-sm text-gray-900 pr-10 dark:bg-slate-800 dark:text-white dark:placeholder-slate-500"">
                                <button type=" button" onclick="togglePassword('password_confirmation', 'eye-icon-conf')"
                                class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500 hover:text-gray-700 focus:outline-none">
                            <svg id="eye-icon-conf" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Terms -->
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="terms" name="terms" type="checkbox" required
                            oninvalid="this.setCustomValidity('te falta marcar esta casilla')"
                            oninput="this.setCustomValidity('')"
                            class="focus:ring-yellow-400 h-4 w-4 text-yellow-500 border-gray-300 rounded @error('terms') ring-2 ring-red-500 @enderror">
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="terms" class="font-medium text-white dark:text-slate-300">
                            Acepto los <a href="{{ route('legal.terminos-cliente') }}" target="_blank"
                                class="text-yellow-300 hover:text-yellow-100 underline decoration-yellow-300 dark:text-yellow-500">Términos</a>
                            y <a href="{{ route('legal.privacidad') }}" target="_blank"
                                class="text-yellow-300 hover:text-yellow-100 underline decoration-yellow-300 dark:text-yellow-500">Privacidad</a>
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-6">
                    <button type="submit"
                        class="w-full block bg-yellow-400 hover:bg-yellow-300 text-blue-900 font-black py-4 rounded-xl shadow-lg transform active:scale-95 transition-all text-lg text-center">
                        Crear Cuenta Cliente
                    </button>

                    <div class="relative flex py-2 items-center">
                        <div class="flex-grow border-t border-blue-400 dark:border-slate-700"></div>
                        <span class="flex-shrink-0 mx-4 text-blue-200 text-sm dark:text-slate-400">O continúa con</span>
                        <div class="flex-grow border-t border-blue-400 dark:border-slate-700"></div>
                    </div>

                    <a href="{{ route('auth.google', ['role' => 'cliente', 'action' => 'register']) }}"
                        id="google-register-btn"
                        class="w-full bg-white hover:bg-gray-50 text-gray-900 font-bold py-4 rounded-xl shadow-lg transform active:scale-95 transition-all flex items-center justify-center gap-3 dark:bg-slate-800 dark:border-slate-700 dark:text-white dark:hover:bg-slate-700">
                        <svg class="w-6 h-6" viewBox="0 0 24 24">
                            <path
                                d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                                fill="#4285F4" />
                            <path
                                d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                                fill="#34A853" />
                            <path
                                d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"
                                fill="#FBBC05" />
                            <path
                                d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"
                                fill="#EA4335" />
                        </svg>
                        <span>Google</span>
                    </a>
                    <div class="mt-4 flex justify-center">
                        <a href="{{ route('welcome') }}"
                            class="text-sm font-bold text-blue-200 hover:text-white transition flex items-center gap-2 dark:text-slate-400 dark:hover:text-blue-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Volver
                        </a>
                    </div>
                </div>

                <!-- Links -->
                <div class="text-center mt-6 space-y-2">
                    <a href="{{ route('login') }}"
                        class="block text-sm font-bold text-white hover:text-yellow-300 transition dark:text-blue-400/80 dark:hover:text-yellow-500">
                        ¿Ya tienes cuenta? Inicia sesión
                    </a>
                    <a href="{{ route('register.chambeador') }}"
                        class="block text-xs text-blue-200 hover:text-white transition dark:text-slate-400 dark:hover:text-yellow-500">
                        ¿Buscas trabajo? Regístrate como Chambeador
                    </a>
                </div>

            </form>
        </div>
    </div>

    <script>
        // ── Validación de nombre ──────────────────────────────────────────────
        function validarNombreCompleto(input, errorId) {
            const val = input.value.trim();
            const words = val.split(/\s+/).filter(w => /[a-záéíóúüñA-ZÁÉÍÓÚÜÑ]{3,}/u.test(w));
            const errorEl = document.getElementById(errorId);
            if (words.length < 2) {
                errorEl.textContent = 'Escribe tu nombre completo (mínimo 2 palabras con al menos 3 letras cada una). Ej: Juan Pérez';
                errorEl.classList.remove('hidden');
                input.classList.add('ring-2', 'ring-red-500');
                input.classList.add('animate-shake');
                setTimeout(() => input.classList.remove('animate-shake'), 500);
                return false;
            }
            errorEl.classList.add('hidden');
            input.classList.remove('ring-2', 'ring-red-500');
            return true;
        }

        document.querySelector('form').addEventListener('submit', function (e) {
            const input = document.querySelector('[name="nombre_completo"]');
            if (!validarNombreCompleto(input, 'nombre-error')) e.preventDefault();
        });

        document.querySelector('[name="nombre_completo"]').addEventListener('input', function () {
            document.getElementById('nombre-error').classList.add('hidden');
            this.classList.remove('ring-2', 'ring-red-500');
            let s = this.selectionStart, e = this.selectionEnd;
            this.value = this.value.split(' ').map(w => w.charAt(0).toUpperCase() + w.slice(1)).join(' ');
            this.setSelectionRange(s, e);
        });

        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />';
            } else {
                input.type = 'password';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />';
            }
        }

        document.getElementById('google-register-btn').addEventListener('click', function (e) {
            const cb = document.getElementById('terms');
            if (!cb.checked) {
                e.preventDefault();
                alert('Debes aceptar los Términos y Condiciones para continuar.');
                cb.focus();
                cb.classList.add('ring-4', 'ring-red-500');
                setTimeout(() => cb.classList.remove('ring-4', 'ring-red-500'), 2000);
            }
        });

        window.addEventListener('DOMContentLoaded', () => {
            const firstError = document.querySelector('.ring-red-500');
            if (firstError) { firstError.focus(); firstError.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
        });

        // ── Geolocalización (nativa en Capacitor, browser en web) ─────────────
        document.addEventListener('DOMContentLoaded', function () {
            const geoBtn = document.getElementById('geo-btn');
            const geoText = document.getElementById('geo-text');
            const geoStatus = document.getElementById('geo-status');
            const latInput = document.getElementById('coordenada_latitud');
            const lonInput = document.getElementById('coordenada_longitud');
            const mapContainer = document.getElementById('map-container');
            const mapIframe = document.getElementById('map-iframe');
            const mapsBtn = document.getElementById('maps-btn');
            const ubicInput = document.getElementById('ubicacion_nombre');

            // Detectar si estamos en la app nativa de Capacitor
            const isNative = !!(window.CapacitorPlugins && window.CapacitorPlugins.Geolocation
                && window.Capacitor && window.Capacitor.isNativePlatform
                && window.Capacitor.isNativePlatform());

            // Reverse-geocoding con Nominatim (gratis, sin API key)
            async function obtenerNombreLugar(lat, lon) {
                try {
                    const res = await fetch(
                        `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lon}&zoom=18&addressdetails=1`,
                        { headers: { 'Accept-Language': 'es' } }
                    );
                    const data = await res.json();
                    const addr = data.address || {};
                    const colonia = addr.suburb || addr.neighbourhood || addr.quarter || addr.village || addr.hamlet || '';
                    const ciudad = addr.city || addr.town || addr.municipality || addr.county || '';
                    const estado = addr.state || '';
                    const partes = [colonia, ciudad, estado].filter(Boolean);
                    return partes.length ? partes.join(', ') : (data.display_name?.split(',').slice(0, 4).join(',').trim() || '');
                } catch { return ''; }
            }

            // Actualizar UI cuando tenemos coordenadas
            async function onCoordsObtained(lat, lon) {
                latInput.value = lat;
                lonInput.value = lon;
                geoText.textContent = 'Obteniendo dirección...';

                const nombre = await obtenerNombreLugar(lat, lon);
                if (nombre) {
                    ubicInput.value = nombre;
                    ubicInput.classList.add('ring-2', 'ring-yellow-400');
                }

                // Embed del mapa (funciona tanto en web como en WebView)
                mapIframe.src = `https://maps.google.com/maps?q=${lat},${lon}&z=16&output=embed`;
                mapContainer.classList.remove('hidden');

                // Botón "Abrir en Maps"
                // En mobile abre la app nativa de Google Maps, en desktop abre en pestaña
                const mapsUrl = isNative
                    ? `geo:${lat},${lon}?q=${lat},${lon}`           // intent nativo Android
                    : `https://www.google.com/maps?q=${lat},${lon}`; // web
                mapsBtn.href = mapsUrl;

                // UI: éxito
                geoStatus.className = 'bg-green-900/40 text-green-100 p-3 rounded-xl text-sm flex items-center gap-2 border border-green-400/30';
                geoText.textContent = nombre ? `✓ ${nombre}` : 'Ubicación obtenida correctamente';
                geoBtn.textContent = 'Actualizar';
                geoBtn.disabled = false;
                geoBtn.className = 'ml-auto text-xs bg-green-500 hover:bg-green-400 text-white px-4 py-2 rounded-lg transition font-bold shrink-0 shadow-md';
            }

            // UI: error
            function onError(msg) {
                geoStatus.className = 'bg-red-900/40 text-red-100 p-3 rounded-xl text-sm flex items-center gap-2 border border-red-400/30';
                geoText.textContent = msg;
                geoBtn.textContent = 'Reintentar';
                geoBtn.disabled = false;
                geoBtn.className = 'ml-auto text-xs bg-red-500 hover:bg-red-400 text-white px-4 py-2 rounded-lg transition font-bold shrink-0 shadow-md';
            }

            geoBtn.addEventListener('click', async function () {
                geoText.textContent = 'Obteniendo ubicación...';
                geoBtn.disabled = true;
                geoBtn.textContent = '...';

                if (isNative) {
                    try {
                        const { Geolocation } = window.CapacitorPlugins;
                        const pos = await Geolocation.getCurrentPosition({
                            enableHighAccuracy: true,
                            timeout: 15000,
                        });

                        await onCoordsObtained(pos.coords.latitude, pos.coords.longitude);
                    } catch (e) {
                        const msg = e.message || '';
                        if (msg.toLowerCase().includes('denied') || msg.toLowerCase().includes('permission')) {
                            onError('Permiso denegado. Actívalo en Configuración → Chambitas → Ubicación');
                        } else {
                            onError('Error al obtener ubicación: ' + (msg || 'intenta de nuevo'));
                        }
                    }

                } else {
                    // ── WEB: usar navigator.geolocation (igual que antes) ─────
                    if (!navigator.geolocation) {
                        onError('Tu navegador no soporta geolocalización.');
                        return;
                    }
                    navigator.geolocation.getCurrentPosition(
                        async (pos) => await onCoordsObtained(pos.coords.latitude, pos.coords.longitude),
                        (err) => {
                            const msgs = { 1: 'Permiso denegado. Actívalo en tu navegador.', 2: 'Ubicación no disponible.', 3: 'Tiempo agotado.' };
                            onError(msgs[err.code] || 'Error al obtener ubicación.');
                        },
                        { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
                    );
                }
            });
        });
    </script>
@endsection