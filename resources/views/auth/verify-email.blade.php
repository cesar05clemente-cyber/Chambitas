@extends('layouts.guest')

@section('title', 'Verifica tu correo - Chambitas')

@section('content')
<div class="flex-1 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white p-10 rounded-2xl shadow-lg border border-gray-100 text-center">

        <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-yellow-100 mb-6">
            <svg class="h-10 w-10 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
        </div>

        <h2 class="text-2xl font-black text-gray-900 mb-2">¡Verifica tu correo!</h2>
        <p class="text-gray-500 mb-2">
            Te enviamos un enlace de verificación a:
        </p>
        <p class="font-bold text-blue-600 mb-6">{{ auth()->user()->email }}</p>

        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 rounded-lg text-left mb-6">
            <p class="text-sm text-blue-700">
                Abre tu correo y haz clic en el enlace para activar tu cuenta. Si no lo ves, revisa tu carpeta de <strong>spam</strong>.
            </p>
        </div>

        @if(session('status') == 'verification-link-sent')
            <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg">
                <p class="text-sm text-green-600 font-medium">✅ Se reenvió el correo de verificación.</p>
            </div>
        @endif

        {{-- Botón para reenviar el correo --}}
        <form method="POST" action="{{ route('verification.send') }}" class="mb-4">
            @csrf
            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition-all">
                Reenviar correo de verificación
            </button>
        </form>

        {{-- Cerrar sesión --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full py-3 text-gray-500 font-medium hover:bg-gray-50 rounded-xl transition-colors border border-gray-200">
                Cerrar sesión
            </button>
        </form>

    </div>
</div>
@endsection