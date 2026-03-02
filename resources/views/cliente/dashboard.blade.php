@extends('layouts.cliente')

@section('title', 'Dashboard - Chambitas')

@section('header-title', 'Dashboard')

@section('content')
    <div class="space-y-6">

        <!-- Welcome Banner -->
        <div
            class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-3xl p-8 md:p-12 text-white shadow-xl relative overflow-hidden">
            <!-- Decorative Circles -->
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-40 h-40 rounded-full bg-black/10 blur-2xl"></div>

            <div class="relative z-10 max-w-2xl">
                <span
                    class="inline-block py-1 px-3 rounded-full bg-blue-500/50 text-xs font-bold tracking-wider mb-4 border border-blue-400/30">
                    PANEL DE CLIENTE
                </span>
                <h1 class="text-3xl md:text-5xl font-black mb-4 tracking-tight">
                    ¡Bienvenido a Chambitas!
                </h1>
                <p class="text-blue-100 text-lg md:text-xl font-medium leading-relaxed mb-8">
                    Aquí podrás gestionar todas tus solicitudes, encontrar a los mejores profesionales y solucionar tus
                    problemas del hogar rápidamente.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('cliente.solicitud.create') }}"
                        class="px-6 py-3 bg-yellow-400 hover:bg-yellow-300 text-blue-900 font-bold rounded-xl shadow-lg transition transform hover:-translate-y-1 flex items-center gap-2">
                        <i data-lucide="plus-circle" class="w-5 h-5"></i>
                        Publicar Solicitud
                    </a>
                    <a href="{{ route('cliente.chambitas-cercanas') }}"
                        class="px-6 py-3 bg-white/10 hover:bg-white/20 text-white font-bold rounded-xl backdrop-blur-sm transition flex items-center gap-2">
                        <i data-lucide="search" class="w-5 h-5"></i>
                        Buscar Profesionales
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Stats / Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Card 1 -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                        <i data-lucide="briefcase" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Solicitudes Activas</p>
                        <h3 class="text-2xl font-black text-gray-900">0</h3>
                    </div>
                </div>
                <a href="{{ route('cliente.mis-solicitudes') }}"
                    class="text-sm font-bold text-blue-600 hover:underline flex items-center gap-1">
                    Ver mis solicitudes <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>

            <!-- Card 2 -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center text-green-600">
                        <i data-lucide="message-square" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Mensajes Nuevos</p>
                        <h3 class="text-2xl font-black text-gray-900">0</h3>
                    </div>
                </div>
                <a href="{{ route('cliente.chat.index') }}"
                    class="text-sm font-bold text-green-600 hover:underline flex items-center gap-1">
                    Ir a mensajes <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>


        </div>

        <!-- Recent Activity Section (Placeholder) -->
        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-4">Actividad Reciente</h3>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center">
            <div class="inline-flex w-16 h-16 bg-gray-50 rounded-full items-center justify-center mb-4">
                <i data-lucide="clock" class="w-8 h-8 text-gray-300"></i>
            </div>
            <p class="text-gray-500 font-medium">No hay actividad reciente para mostrar.</p>
            <p class="text-sm text-gray-400 mt-1">Cuando publiques una solicitud, aparecerá aquí.</p>
        </div>

    </div>
@endsection