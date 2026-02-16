@extends('layouts.guest')

@section('title', 'Registro Chambeador - Chambitas')

@push('styles')
    <style>
        .bg-chambitas-yellow {
            background-color: #FBBF24;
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
    <div class="flex-1 flex items-center justify-center p-4 md:p-8">
        <div class="bg-chambitas-yellow w-full max-w-2xl rounded-3xl shadow-2xl p-8 md:p-12">

            <!-- Header -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-white mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-yellow-600" viewBox="0 0 24 24"
                        fill="currentColor">
                        <path
                            d="M12 2C9.24 2 7 4.24 7 7v1H6c-1.1 0-2 .9-2 2v3c0 1.1.9 2 2 2h1v-3c0-2.76 2.24-5 5-5s5 2.24 5 5v3h1c1.1 0 2-.9 2-2v-3c0-1.1-.9-2-2-2h-1V7c0-2.76-2.24-5-5-5z" />
                        <path d="M12 14c-3.31 0-6 2.69-6 6v2h12v-2c0-3.31-2.69-6-6-6z" />
                    </svg>
                </div>
                <h1 class="text-3xl font-black text-white tracking-tight">
                    Nuevo Chambeador
                </h1>
                <p class="text-yellow-900 mt-2 font-medium">Únete y empieza a encontrar trabajo</p>
            </div>

            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <!-- Hidden Role -->
                <input type="hidden" name="role" value="chambeador">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Full Name -->
                    <div class="md:col-span-2">
                        <label class="block text-yellow-900 font-bold ml-1 mb-1 text-sm">Nombre completo</label>
                        <input type="text" name="nombre_completo" required
                            class="w-full px-4 py-3 bg-white rounded-xl border-none focus:ring-2 focus:ring-blue-600 outline-none shadow-sm text-gray-900"
                            placeholder="Tu nombre completo">
                    </div>

                    <!-- Email -->
                    <div class="md:col-span-2">
                        <label class="block text-yellow-900 font-bold ml-1 mb-1 text-sm">Correo electrónico</label>
                        <input type="email" name="email" required
                            class="w-full px-4 py-3 bg-white rounded-xl border-none focus:ring-2 focus:ring-blue-600 outline-none shadow-sm text-gray-900"
                            placeholder="ejemplo@correo.com">
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="block text-yellow-900 font-bold ml-1 mb-1 text-sm">Teléfono / WhatsApp</label>
                        <input type="tel" name="telefono"
                            class="w-full px-4 py-3 bg-white rounded-xl border-none focus:ring-2 focus:ring-blue-600 outline-none shadow-sm text-gray-900"
                            placeholder="+51 999 999 999">
                    </div>

                    <!-- Category/Profession (New Field for differentiation) -->
                    <div>
                        <label class="block text-yellow-900 font-bold ml-1 mb-1 text-sm">Oficio Principal</label>
                        <select name="oficio"
                            class="w-full px-4 py-3 bg-white rounded-xl border-none focus:ring-2 focus:ring-blue-600 outline-none shadow-sm text-gray-900 appearance-none">
                            <option value="">Selecciona tu oficio...</option>
                            <option value="plomero">Plomero</option>
                            <option value="electricista">Electricista</option>
                            <option value="carpintero">Carpintero</option>
                            <option value="albanil">Albañil</option>
                            <option value="limpieza">Limpieza</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>

                    <!-- Document Upload (New) -->
                    <div class="md:col-span-2">
                        <label class="block text-yellow-900 font-bold ml-1 mb-1 text-sm">Documento de Identidad (INE/DNI)</label>
                        <input type="file" name="documento" required accept=".jpg,.jpeg,.png,.pdf"
                            class="w-full px-4 py-3 bg-white rounded-xl border-none focus:ring-2 focus:ring-blue-600 outline-none shadow-sm text-gray-900">
                        <p class="text-xs text-yellow-800 mt-1">Sube una foto clara de tu identificación. Formatos: JPG, PNG, PDF.</p>
                    </div>
                </div>

                <!-- Passwords -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-yellow-900 font-bold ml-1 mb-1 text-sm">Contraseña</label>
                        <input type="password" name="password" required
                            class="w-full px-4 py-3 bg-white rounded-xl border-none focus:ring-2 focus:ring-blue-600 outline-none shadow-sm text-gray-900">
                    </div>
                    <div>
                        <label class="block text-yellow-900 font-bold ml-1 mb-1 text-sm">Confirmar contraseña</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full px-4 py-3 bg-white rounded-xl border-none focus:ring-2 focus:ring-blue-600 outline-none shadow-sm text-gray-900">
                    </div>
                </div>

                <!-- Terms -->
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="terms" name="terms" type="checkbox" required
                            class="focus:ring-blue-600 h-4 w-4 text-blue-600 border-gray-300 rounded">
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="terms" class="font-medium text-yellow-900">
                            Acepto los <a href="{{ route('legal.terminos-chambeador') }}" target="_blank"
                                class="text-blue-600 hover:text-blue-800 underline decoration-blue-600">Términos y
                                Condiciones</a> para chambeadores.
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-6">
                    <button type="submit"
                        class="w-full block bg-blue-600 hover:bg-blue-700 text-white font-black py-4 rounded-xl shadow-lg transform active:scale-95 transition-all text-lg text-center">
                        Crear Cuenta Chambeador
                    </button>

                    <div class="relative flex py-2 items-center">
                        <div class="flex-grow border-t border-yellow-700/30"></div>
                        <span class="flex-shrink-0 mx-4 text-yellow-900 text-sm font-medium">O continúa con</span>
                        <div class="flex-grow border-t border-yellow-700/30"></div>
                    </div>

                    <a href="{{ route('auth.google') }}"
                        class="w-full bg-white hover:bg-gray-50 text-gray-900 font-bold py-4 rounded-xl shadow-lg transform active:scale-95 transition-all flex items-center justify-center gap-3">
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
                </div>

                <!-- Links -->
                <div class="text-center mt-6 space-y-2">
                    <a href="{{ route('login') }}"
                        class="block text-sm font-bold text-yellow-900 hover:text-white transition">
                        ¿Ya tienes cuenta? Inicia sesión
                    </a>
                    <a href="{{ route('register.cliente') }}"
                        class="block text-xs text-yellow-800 hover:text-white transition">
                        ¿Buscas contratar? Regístrate como Cliente
                    </a>
                </div>

            </form>
        </div>
    </div>
@endsection