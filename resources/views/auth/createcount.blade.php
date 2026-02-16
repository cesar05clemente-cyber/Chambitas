@extends('layouts.guest')

@section('title', 'Crear Cuenta - Chambitas')

@push('styles')
    <style>
        .bg-chambitas-tan {
            background-color: #4E5EA599;
        }

        .bg-chambitas-yellow {
            background-color: #FBBF24;
        }

        .text-chambitas-yellow {
            color: #EAB308;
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
    <div class="flex-1 flex items-center justify-center p-4 md:p-8">
        <!-- Main Card Container -->
        <div class="bg-chambitas-yellow w-full max-w-2xl rounded-3xl shadow-2xl p-8 md:p-12">

            <!-- Title -->
            <h1 class="text-3xl md:text-5xl font-black text-white text-center mb-10 tracking-tight">
                Crear Cuenta
            </h1>

            <form class="space-y-6">

                <!-- Full Name -->
                <div class="space-y-1">
                    <label class="block text-gray-800 font-semibold ml-1">Nombre completo</label>
                    <input type="text"
                        class="w-full px-4 py-3 bg-white rounded-xl border-none focus:ring-2 focus:ring-yellow-500 outline-none shadow-inner"
                        placeholder="Tu nombre aquí">
                </div>

                <!-- Email -->
                <div class="space-y-1">
                    <label class="block text-gray-800 font-semibold ml-1">Correo electrónico</label>
                    <input type="email"
                        class="w-full px-4 py-3 bg-white rounded-xl border-none focus:ring-2 focus:ring-yellow-500 outline-none shadow-inner"
                        placeholder="ejemplo@correo.com">
                </div>

                <!-- Phone -->
                <div class="space-y-1">
                    <label class="block text-gray-800 font-semibold ml-1">Teléfono</label>
                    <input type="tel"
                        class="w-full px-4 py-3 bg-white rounded-xl border-none focus:ring-2 focus:ring-yellow-500 outline-none shadow-inner"
                        placeholder="+51 900 000 000">
                </div>

                <!-- Passwords Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="block text-gray-800 font-semibold ml-1">Contraseña</label>
                        <input type="password"
                            class="w-full px-4 py-3 bg-white rounded-xl border-none focus:ring-2 focus:ring-yellow-500 outline-none shadow-inner">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-gray-800 font-semibold ml-1">Confirmar contraseña</label>
                        <input type="password"
                            class="w-full px-4 py-3 bg-white rounded-xl border-none focus:ring-2 focus:ring-yellow-500 outline-none shadow-inner">
                    </div>
                </div>

                <!-- Role Selector -->
                <div class="mt-8">
                    <p class="text-gray-800 font-bold mb-1">Quiero empezar como:</p>
                    <p class="text-xs text-gray-700 mb-4">(Puedes modificar esta acción más adelante)</p>

                    <div class="grid grid-cols-2 gap-0 overflow-hidden rounded-2xl shadow-lg border-2 border-white/20">
                        <!-- Option: Cliente -->
                        <button type="button"
                            class="bg-white group p-6 flex flex-col items-center justify-center transition-all hover:bg-gray-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-black mb-2" viewBox="0 0 24 24"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span class="font-bold text-black text-lg">Cliente</span>
                        </button>

                        <!-- Option: Chambeador (Active State) -->
                        <button type="button"
                            class="bg-blue-600 hover:bg-blue-700 p-6 flex flex-col items-center justify-center transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white mb-2" viewBox="0 0 24 24"
                                fill="currentColor">
                                <!-- Casco/Helmet en la parte superior -->
                                <path
                                    d="M12 2C9.24 2 7 4.24 7 7v1H6c-1.1 0-2 .9-2 2v3c0 1.1.9 2 2 2h1v-3c0-2.76 2.24-5 5-5s5 2.24 5 5v3h1c1.1 0 2-.9 2-2v-3c0-1.1-.9-2-2-2h-1V7c0-2.76-2.24-5-5-5z" />
                                <!-- Persona debajo del casco -->
                                <circle cx="12" cy="10" r="3" />
                                <path d="M12 14c-3.31 0-6 2.69-6 6v2h12v-2c0-3.31-2.69-6-6-6z" />
                            </svg>
                            <span class="font-bold text-white text-lg">Chambeador</span>
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-center pt-6">
                    <a href="{{ route('verification') }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-black py-3 px-12 rounded-xl shadow-xl transform active:scale-95 transition-all text-xl inline-block text-center">
                        Crear cuenta
                    </a>
                </div>

                <!-- Login Link -->
                <div class="text-center mt-4">
                    <a href="{{ route('login') }}" class="text-sm font-bold text-gray-800 hover:text-white transition">
                        ¿Ya tienes cuenta? <span class="underline">Inicia sesión</span>
                    </a>
                </div>

            </form>
        </div>
    </div>
@endsection