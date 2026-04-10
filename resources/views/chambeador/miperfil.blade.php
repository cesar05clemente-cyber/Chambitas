@extends('layouts.chambeador')

@section('title', 'Mi Perfil')

@section('header-title', 'Mi Perfil')

@section('content')
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row gap-12 pb-24 md:pb-12">

        <!-- Columna Izquierda: Tarjeta de Perfil -->
        <div class="w-full md:w-80 flex flex-col items-center">
            <div class="relative w-full mt-16">
                <!-- Foto de Perfil Circular -->
                <div
                    class="absolute -top-20 left-1/2 -translate-x-1/2 w-44 h-44 bg-gray-200 border-4 border-gray-400 rounded-full flex items-center justify-center z-10 shadow-lg overflow-hidden dark:bg-slate-700 dark:border-slate-600">
                    @if($user->avatar)
                        <img src="{{ $user->avatar }}" alt="Avatar" class="w-full h-full object-cover">
                    @else
                        <i data-lucide="user" class="w-20 h-20 text-gray-400 dark:text-slate-500"></i>
                    @endif
                </div>

                <!-- Cuerpo de la Tarjeta Amarilla -->
                <div class="bg-yellow-500 rounded-3xl pt-28 pb-8 px-6 text-center shadow-xl dark:bg-slate-800 dark:border dark:border-slate-700">
                    <div class="mb-6 flex flex-col items-center">
                        @php 
                            $rating = $user->promedio_real ?? 0; 
                            $countResenas = $user->resenasRecibidas ? $user->resenasRecibidas->count() : 0;
                        @endphp
                        <span class="text-4xl font-black text-white">{{ number_format($rating, 1, '.', '') }}</span>
                        <div class="flex justify-center mt-2 gap-1 text-[#e5e7eb]">
                            @for($i = 1; $i <= 5; $i++)
                                <i data-lucide="star"
                                    class="w-6 h-6 {{ $i <= round($rating) ? 'text-yellow-300 fill-current' : 'text-[#e5e7eb] dark:text-[#e5e7eb]' }}"></i>
                            @endfor
                        </div>
                        <span class="text-sm font-bold text-[#e5e7eb] mt-2">{{ $countResenas }} {{ $countResenas == 1 ? 'Reseña' : 'Reseñas' }}</span>
                    </div>

                    <!-- Datos de Contacto -->
                    <div class="space-y-4 text-left font-bold text-gray-900 text-sm dark:text-slate-300">
                        <div class="flex items-center gap-3">
                            <i data-lucide="map-pin" class="w-5 h-5"></i>
                            <span>{{ $user->ubicacion_nombre ?: 'Ubicación no definida' }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i data-lucide="phone" class="w-5 h-5"></i>
                            <span>{{ $user->telefono_movil ?: 'Sin teléfono' }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i data-lucide="mail" class="w-5 h-5"></i>
                            <span class="truncate">{{ $user->email }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Botón Editar Perfil -->
            <a href="{{ route('chambeador.miperfiledit') }}"
                class="mt-8 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-10 rounded-xl flex items-center gap-3 shadow-lg transition transform active:scale-95 dark:bg-blue-500 dark:hover:bg-blue-600">
                <i data-lucide="edit-3" class="w-5 h-5"></i>
                <span>Editar perfil</span>
            </a>


        </div>

        <!-- Columna Derecha: Información Detallada -->
        <div class="flex-1">
            <div class="flex flex-col md:flex-row md:items-center gap-4 mb-8">
                <div class="flex items-center gap-3">
                    <h1 class="text-3xl font-black text-black dark:text-white">{{ $user->nombre_completo ?: 'Sin nombre' }}</h1>
                    <!-- Premium Badge -->
                    @if($user->kycVerification?->id_estatus_validacion == 2)
                        <span
                            class="bg-yellow-400 text-black text-xs font-black px-2 py-1 rounded-md flex items-center gap-1 shadow-sm transform hover:scale-105 transition cursor-help"
                            title="Chambeador Verificado">
                            <i data-lucide="crown" class="w-3 h-3 fill-black"></i>
                            PRO
                        </span>
                    @endif
                </div>

                <div class="flex items-center gap-3 text-sm">
                    <span class="text-gray-500 font-medium dark:text-slate-400">Miembro desde
                        {{ $user->fecha_registro ? \Carbon\Carbon::parse($user->fecha_registro)->year : 'recién' }}</span>
                    <div class="hidden md:block h-4 w-px bg-gray-300 dark:bg-slate-700"></div>
                    <span
                        class="text-blue-600 font-bold bg-blue-50 px-3 py-1 rounded-full dark:bg-blue-900/30 dark:text-blue-400">{{ ucfirst($user->oficio ?: 'Chambeador') }}</span>
                </div>
            </div>

            <!-- Descripción -->
            <div class="mb-10">
                <h2
                    class="text-lg font-bold text-black mb-4 underline decoration-2 underline-offset-4 decoration-yellow-500 dark:text-white">
                    Descripción</h2>
                <p class="text-gray-800 text-base font-medium leading-relaxed whitespace-pre-line dark:text-slate-300">
                    {{ $user->descripcion ?: 'Aún no has escrito una descripción sobre ti.' }}
                </p>
            </div>


            <!-- Mapa de Ubicación -->
            <section class="mt-6">
                <h2
                    class="text-lg font-bold text-black mb-4 underline decoration-2 underline-offset-4 decoration-yellow-500 dark:text-white">
                    Ubicación</h2>
                @if($user->coordenada_latitud && $user->coordenada_longitud)
                    <div class="border-2 border-gray-400 rounded-2xl overflow-hidden w-full max-w-md h-64 shadow-lg dark:border-slate-700">
                        <iframe
                            src="https://maps.google.com/maps?q={{ $user->coordenada_latitud }},{{ $user->coordenada_longitud }}&z=15&output=embed"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                @else
                    <p class="text-sm text-gray-400 italic">
                        No has configurated tu ubicación todavía.
                    </p>
                @endif
            </section>
        </div>

    </div>
@endsection