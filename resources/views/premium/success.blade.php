@extends('layouts.chambeador')

@section('title', '¡Bienvenido PRO! - Chambitas')

@section('header-title', '¡Felicidades!')

@section('content')
    <div class="flex-1 flex flex-col items-center justify-center p-8 text-center min-h-[60vh]">

        <!-- Animation Container -->
        <div class="relative mb-8">
            <div class="absolute inset-0 bg-yellow-400 blur-3xl opacity-20 rounded-full animate-pulse"></div>
            <div
                class="relative bg-white w-32 h-32 rounded-full flex items-center justify-center shadow-xl transform hover:scale-110 transition duration-500">
                <i data-lucide="crown" class="w-16 h-16 text-yellow-500 animate-bounce"></i>
            </div>
            <!-- Confetti Decorations -->
            <div class="absolute -top-4 -right-4 w-4 h-4 bg-blue-500 rounded-full animate-ping"></div>
            <div class="absolute -bottom-4 -left-4 w-4 h-4 bg-red-500 rounded-full animate-ping"></div>
        </div>

        <h1 class="text-4xl md:text-6xl font-black text-gray-900 mb-4 tracking-tight">
            ¡Ya eres Chambeador <span class="text-yellow-500">PRO</span>!
        </h1>

        <p class="text-xl text-gray-500 max-w-lg mx-auto mb-12 leading-relaxed">
            Tu perfil ahora tiene superpoderes. Prepárate para recibir más ofertas y destacar entre la multitud.
        </p>

        <div class="flex flex-col sm:flex-row gap-4 w-full max-w-md">
            <a href="{{ route('chambeador.dashboard') }}"
                class="flex-1 py-4 bg-gray-900 hover:bg-black text-white font-bold rounded-xl shadow-lg transition transform hover:-translate-y-1 flex items-center justify-center gap-2">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                Ir al Dashboard
            </a>
            <a href="{{ route('chambeador.miperfil') }}"
                class="flex-1 py-4 bg-white border-2 border-gray-100 hover:border-yellow-400 text-gray-700 hover:text-yellow-600 font-bold rounded-xl transition flex items-center justify-center gap-2">
                <i data-lucide="user" class="w-5 h-5"></i>
                Ver mi Insignia
            </a>
        </div>

    </div>
@endsection