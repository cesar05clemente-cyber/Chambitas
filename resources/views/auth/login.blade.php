@extends('layouts.guest')

@section('title', 'Iniciar Sesión - Chambitas')

@push('styles')
    <style>
        .bg-chambitas-yellow {
            background-color: #EAB308;
        }

        /* Amarillo vibrante de la imagen */
        .bg-form-gray {
            background-color: #D1D5DB;
        }

        /* Gris de los inputs */
        .text-chambitas-yellow {
            color: #EAB308;
        }

        /* Clase personalizada para la curva lateral */
        .curved-panel {
            border-top-left-radius: 200px;
            border-bottom-left-radius: 200px;
        }

        @media (max-width: 768px) {
            .curved-panel {
                border-top-left-radius: 100px;
                border-bottom-left-radius: 100px;
            }
        }

        /* Efectos de hover para botones */
        button:hover,
        a[class*="bg-blue"]:hover,
        a[class*="bg-chambitas"]:hover,
        a[class*="bg-red"]:hover,
        a[class*="bg-gray"]:hover,
        a[class*="bg-yellow"]:hover {
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.6), 0 0 25px rgba(59, 130, 246, 0.4);
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }

        button,
        a[class*="bg-"] {
            transition: all 0.3s ease;
        }
    </style>
@endpush

@section('content')
    <div class="flex-1 flex items-center justify-center p-4 relative dark:bg-slate-950 transition-colors duration-300">

        <!-- Background for Right Side -->
        <div
            class="hidden md:block absolute top-0 right-0 w-1/2 h-full {{ $role == 'cliente' ? 'bg-blue-600' : 'bg-chambitas-yellow' }} curved-panel">
        </div>

        <!-- Main Container -->
        <div class="w-full max-w-5xl min-h-[600px] overflow-hidden flex flex-col md:flex-row relative z-10 shadow-2xl dark:shadow-none">

            <!-- Left Side: Login Form -->
            <div class="w-full md:w-1/2 bg-white p-8 md:p-16 flex flex-col justify-center items-center dark:bg-slate-900 dark:border-r dark:border-slate-800">
                <h1
                    class="text-3xl md:text-4xl font-extrabold {{ $role == 'cliente' ? 'text-blue-600' : 'text-chambitas-yellow' }} mb-12 tracking-tight dark:text-white">
                    Iniciar Sesión
                </h1>

                @error('already_logged_in')
                    <div
                        class="w-full max-w-sm bg-red-100 border border-red-400 text-red-700 px-4 py-4 rounded-xl relative text-sm text-center mb-6 z-20 shadow-md">
                        <span class="block font-bold mb-3">{{ $message }}</span>
                        <div class="flex justify-center gap-3">
                            <a href="{{ $role == 'cliente' ? route('login.cliente') : route('login.chambeador') }}"
                                class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white font-bold rounded-lg transition-colors text-xs flex items-center">
                                Cancelar
                            </a>
                            <button type="button"
                                onclick="event.preventDefault(); document.getElementById('logout-form-modal').submit();"
                                class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg transition-colors text-xs flex items-center">
                                Cerrar sesión
                            </button>
                        </div>
                    </div>
                @enderror

                <form method="POST" action="{{ route('login') }}"
                    class="w-full max-w-sm space-y-6 flex flex-col items-center">
                    @csrf
                    <input type="hidden" name="role_view" value="{{ $role }}">
                    {{-- Detectado en JS: vale "1" si se ejecuta dentro de la app nativa Capacitor --}}
                    <input type="hidden" name="_capacitor" id="input-capacitor" value="0">
                    <!-- Email Input -->
                    <div class="relative w-full">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="ejemplo@gmail.com" required
                            class="block w-full pl-12 pr-4 py-4 bg-gray-400/30 border-none rounded-xl text-gray-800 placeholder-gray-600 focus:ring-2 {{ $role == 'cliente' ? 'focus:ring-blue-600' : 'focus:ring-yellow-500' }} outline-none transition-all @error('email') ring-2 ring-red-500 @enderror dark:bg-slate-800 dark:text-white dark:placeholder-slate-400">
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1 w-full text-left pl-2">{{ $message }}</p>
                    @enderror

                    <!-- Password Input -->
                    <div class="relative w-full">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input type="password" name="password" id="password" placeholder="contraseña" required
                            oninput="this.value = this.value.replace(/\s/g, '')"
                            class="block w-full pl-12 pr-12 py-4 bg-gray-400/30 border-none rounded-xl text-gray-800 placeholder-gray-600 focus:ring-2 {{ $role == 'cliente' ? 'focus:ring-blue-600' : 'focus:ring-yellow-500' }} outline-none transition-all @error('password') ring-2 ring-red-500 @enderror dark:bg-slate-800 dark:text-white dark:placeholder-slate-400">
                        <button type="button" tabindex="-1" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-500 hover:text-gray-900 focus:outline-none !shadow-none !transform-none transition-colors dark:hover:text-white" style="box-shadow: none !important; transform: none !important;">
                            <svg id="eye-icon-show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg id="eye-icon-hide" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    <script>
                        function togglePasswordVisibility() {
                            const pwdInput = document.getElementById('password');
                            const iconShow = document.getElementById('eye-icon-show');
                            const iconHide = document.getElementById('eye-icon-hide');
                            
                            if (pwdInput.type === 'password') {
                                pwdInput.type = 'text';
                                iconShow.classList.add('hidden');
                                iconHide.classList.remove('hidden');
                            } else {
                                pwdInput.type = 'password';
                                iconHide.classList.add('hidden');
                                iconShow.classList.remove('hidden');
                            }
                        }
                    </script>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1 w-full text-left pl-2">{{ $message }}</p>
                    @enderror

                    <!-- Forgot Password -->
                    <a href="{{ route('password.request', ['role' => $role]) }}"
                        class="text-sm font-bold text-gray-800 underline underline-offset-4 hover:text-black transition dark:text-slate-400 dark:hover:text-yellow-400">
                        Olvide mi contraseña
                    </a>

                    <!-- Submit Button -->
                    <button type="submit"
                        class="w-48 {{ $role == 'cliente' ? 'bg-blue-600 hover:bg-blue-700' : 'bg-chambitas-yellow hover:bg-yellow-600' }} text-white font-bold py-3 rounded-xl shadow-lg transform active:scale-95 transition-all mt-4 text-xl inline-block text-center">
                        Entrar
                    </button>

                    <div class="relative flex py-2 items-center w-full">
                        <div class="flex-grow border-t border-gray-400"></div>
                        <span class="flex-shrink-0 mx-4 text-gray-600 text-sm">O</span>
                        <div class="flex-grow border-t border-gray-400"></div>
                    </div>

                    <button
                        id="btn-google-login"
                        type="button"
                        data-url="{{ route('auth.google', ['role' => $role ?? 'cliente', 'action' => 'login']) }}"
                        class="w-full bg-white border border-gray-300 hover:bg-gray-50 text-gray-900 font-bold py-3 rounded-xl shadow-sm transform active:scale-95 transition-all flex items-center justify-center gap-2 dark:bg-slate-800 dark:border-slate-700 dark:text-white dark:hover:bg-slate-700">
                        <svg class="w-5 h-5" viewBox="0 0 24 24">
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
                    </button>
                </form>

                <form id="logout-form-modal" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                    <input type="hidden" name="redirect_to"
                        value="{{ $role == 'cliente' ? route('login.cliente') : route('login.chambeador') }}">
                </form>

                @if($role == 'chambeador')
                    <div class="mt-6 w-full max-w-sm flex justify-center">
                        <a href="{{ route('landing.chambeador') }}"
                            class="text-sm font-bold text-gray-500 hover:text-gray-800 transition flex items-center gap-2 dark:text-slate-400 dark:hover:text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Volver al inicio
                        </a>
                    </div>
                @endif

                @if($role == 'cliente')
                    <div class="mt-6 w-full max-w-sm flex justify-center">
                        <a href="{{ route('welcome') }}"
                            class="text-sm font-bold text-gray-500 hover:text-gray-800 transition flex items-center gap-2 dark:text-slate-400 dark:hover:text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Volver al inicio
                        </a>
                    </div>
                @endif

            </div>

            <!-- Right Side: Welcome Panel -->
            <div
                class="w-full md:w-1/2 {{ $role == 'cliente' ? 'bg-blue-600 dark:bg-blue-900/60' : 'bg-chambitas-yellow dark:bg-yellow-900/20' }} curved-panel p-8 md:p-16 flex flex-col justify-center items-center text-center text-white relative">
                <h2 class="text-3xl md:text-4xl font-black mb-8 tracking-wider">
                    {{ $role == 'cliente' ? '¡HOLA CLIENTE!' : '¡BIENVENIDO CHAMBEADOR!' }}
                </h2>

                <p class="text-lg md:text-xl font-medium max-w-xs mb-12 leading-tight">
                    <span class="font-bold">¿Aún no tienes una cuenta?</span> Ingresa tus datos y forma parte de una
                    comunidad llena de oportunidades.
                </p>

                <a href="{{ $role == 'cliente' ? route('register.cliente') : route('register.chambeador') }}"
                    class="bg-[#D1D5DB] hover:bg-gray-200 text-gray-800 font-bold py-3 px-12 rounded-xl shadow-xl transition-all transform hover:-translate-y-1 text-lg inline-block">
                    Crear Cuenta
                </a>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
/**
 * Capacitor Bridge — Login Page
 *
 * 1. Detecta si estamos en app nativa y activa el flag "_capacitor=1" en el
 *    formulario de email/password para que el servidor use mobileRedirect().
 *
 * 2. Botón Google: usa @capacitor/browser (Chrome Custom Tabs) en plataforma
 *    nativa para que Google no bloquee el login (Error 400 en WebView).
 *
 * 3. Escucha appUrlOpen para capturar el token del Custom URL Scheme
 *    com.chambitas.app://auth?token=XXX y navegarlo dentro del WebView.
 */
document.addEventListener('DOMContentLoaded', function () {

    // -----------------------------------------------------------
    // Detección de plataforma nativa
    // -----------------------------------------------------------
    const isNative = !!(window.Capacitor && window.Capacitor.isNativePlatform
        ? window.Capacitor.isNativePlatform()
        : false);

    // -----------------------------------------------------------
    // 1. Login por Email — marcar el formulario como nativo
    // -----------------------------------------------------------
    if (isNative) {
        const capacitorInput = document.getElementById('input-capacitor');
        if (capacitorInput) {
            capacitorInput.value = '1';
        }
    }

    // -----------------------------------------------------------
    // 2. Botón Google — abrir Chrome Custom Tabs en nativo
    // -----------------------------------------------------------
    const btn = document.getElementById('btn-google-login');
    if (btn) {
        btn.addEventListener('click', async function () {
            const url = btn.dataset.url;

            if (!isNative) {
                window.location.href = url;
                return;
            }

            try {
                const { Browser } = window.CapacitorPlugins || {};
                if (Browser) {
                    // Agrega el flag para que el backend sepa que es Capacitor y genere el Token
                    const mobileUrl = url + (url.indexOf('?') > -1 ? '&' : '?') + 'capacitor=1';
                    await Browser.open({ url: mobileUrl, presentationStyle: 'fullscreen' });
                } else {
                    window.open(url, '_system');
                }
            } catch (e) {
                window.location.href = url;
            }
        });
    }

});
</script>
@endpush