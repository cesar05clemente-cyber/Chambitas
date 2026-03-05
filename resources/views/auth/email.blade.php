@extends('layouts.guest')

@section('title', 'Recuperar Contraseña - Chambitas')

@section('content')
<div class="flex-1 flex items-center justify-center p-4">

    @if(session('status'))
        {{-- ✅ PANTALLA DE CONFIRMACIÓN: Se muestra después de enviar el correo --}}
        <div class="w-full max-w-md bg-white p-10 rounded-2xl shadow-lg border border-gray-100 text-center">

            <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-green-100 mb-6">
                <svg class="h-10 w-10 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>

            <h2 class="text-2xl font-black text-gray-900 mb-2">¡Correo enviado!</h2>
            <p class="text-gray-500 mb-6">
                Revisá tu bandeja de entrada. Te enviamos un enlace para restablecer tu contraseña.
            </p>

            <div class="bg-blue-50 border-l-4 border-blue-400 p-4 rounded-lg text-left mb-6">
                <p class="text-sm text-blue-700">
                    Si no lo ves en unos minutos, revisa tu carpeta de <strong>spam</strong> o correo no deseado.
                </p>
            </div>

            {{-- ✅ MODIFICADO: Regresa al login correcto según el rol --}}
            @php $role = session('role', 'chambeador'); @endphp
            <a href="{{ $role == 'cliente' ? route('login.cliente') : route('login.chambeador') }}"
                class="w-full block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition-all text-center">
                Volver al inicio de sesión
            </a>
        </div>

    @else
        {{-- 📧 FORMULARIO: Se muestra antes de enviar --}}
        <div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-lg border border-gray-100">

            <div class="text-center mb-6">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-blue-100 mb-4">
                    <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                    </svg>
                </div>
                <h2 class="text-2xl font-black text-gray-900">Recuperar Contraseña</h2>
                <p class="text-gray-500 text-sm mt-1">Te enviaremos un enlace a tu correo</p>
            </div>

            @error('email')
                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                    <p class="text-sm text-red-600">{{ $message }}</p>
                </div>
            @enderror

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf
                {{-- ✅ AGREGADO: Pasa el rol para mantenerlo después de enviar --}}
                <input type="hidden" name="role" value="{{ $role ?? 'chambeador' }}">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Correo Electrónico</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        placeholder="ejemplo@correo.com"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all @error('email') border-red-400 @enderror">
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition-all flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    Enviar enlace de recuperación
                </button>
            </form>

            <div class="text-center mt-6">
                {{-- ✅ MODIFICADO: Regresa al login correcto según el rol --}}
                <a href="{{ isset($role) && $role == 'cliente' ? route('login.cliente') : route('login.chambeador') }}"
                    class="text-sm text-gray-500 hover:text-blue-600 transition-colors">
                    ← Volver al inicio de sesión
                </a>
            </div>
        </div>
    @endif

</div>
@endsection