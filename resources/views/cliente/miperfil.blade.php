@extends('layouts.cliente')

@section('title', 'Mi Perfil')

@section('content')
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row gap-12 items-start pt-4 pb-28 md:pb-12">

        {{-- Tarjeta Izquierda --}}
        <div class="w-full md:w-80 flex flex-col items-center">
            <div class="relative z-10 -mb-24">
                <div
                    class="w-56 h-56 bg-gray-300 rounded-full border-4 border-gray-400 shadow-md flex items-center justify-center overflow-hidden dark:bg-slate-700 dark:border-slate-600">
                    @if($user->avatar)
                        <img src="{{ $user->avatar }}" alt="Avatar" class="w-full h-full object-cover">
                    @else
                        <i data-lucide="user" class="w-20 h-20 text-gray-500 dark:text-slate-400"></i>
                    @endif
                </div>
            </div>

            {{-- Bloque Naranja --}}
            <div class="bg-[#E69E2E] w-full pt-28 pb-8 px-8 rounded-2xl shadow-xl text-black dark:bg-slate-800 dark:text-white dark:border dark:border-orange-500/30">
                <div class="text-center mb-6">
                    @php
                        $rating = $user->promedio_estrellas ?? 0;
                    @endphp
                    <h3 class="text-4xl font-bold">{{ number_format($rating, 1, ',', '') }}</h3>
                    <div class="flex justify-center gap-1 mt-1">
                        @for($i = 1; $i <= 5; $i++)
                            <i data-lucide="star"
                                class="w-6 h-6 {{ $i <= round($rating) ? 'fill-current text-yellow-400' : 'text-gray-800 dark:text-slate-600' }}">
                            </i>
                        @endfor
                    </div>
                </div>

                {{-- Información de Contacto --}}
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <i data-lucide="map-pin" class="w-5 h-5 shrink-0 mt-0.5"></i>
                        <span class="text-xs font-bold">
                            {{ $user->ubicacion_nombre ?: '—' }}
                        </span>
                    </div>
                    <div class="flex items-start gap-3">
                        <i data-lucide="phone" class="w-5 h-5 shrink-0"></i>
                        <span class="text-xs font-bold">
                            {{ $user->telefono_movil ?: '—' }}
                        </span>
                    </div>
                    <div class="flex items-start gap-3">
                        <i data-lucide="mail" class="w-5 h-5 shrink-0"></i>
                        <span class="text-xs font-bold break-all">
                            {{ $user->email }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Botón Editar --}}
            <div class="mt-8 flex gap-4 flex-wrap justify-center">
                <a href="{{ route('cliente.editar-perfil') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition flex items-center gap-2 text-sm">
                    <i data-lucide="pencil" class="w-4 h-4"></i>
                    Editar perfil
                </a>
            </div>
        </div>

        {{-- Detalles Derecha --}}
        <div class="flex-1 pt-4 w-full">


            <div class="mb-4">
                <div class="flex items-center gap-6 mb-2 flex-wrap">
                    <h1 class="text-2xl font-bold text-black uppercase tracking-tight dark:text-white">
                        {{ $user->nombre_completo ?: 'Sin nombre' }}
                    </h1>
                </div>
                <p class="text-[10px] text-orange-500 font-bold mb-8 italic dark:text-orange-400">
                    Miembro desde
                    {{ $user->fecha_registro ? \Carbon\Carbon::parse($user->fecha_registro)->locale('es')->diffForHumans() : 'hace un momento' }}
                </p>

                <div class="space-y-6">
                    {{-- Descripción --}}
                    <section>
                        <h2 class="text-gray-600 font-bold text-sm mb-2 uppercase dark:text-slate-400">Descripción</h2>
                        @if($user->descripcion)
                            <p class="text-sm leading-relaxed text-gray-700 font-medium whitespace-pre-line dark:text-slate-300">
                                {{ $user->descripcion }}
                            </p>
                        @else
                            <p class="text-sm text-gray-400 italic dark:text-slate-500">
                                Aún no has escrito una descripción sobre ti.
                            </p>
                        @endif
                    </section>

                    {{-- Mapa de Ubicación --}}
                    <section class="mt-6">
                        <h2 class="text-gray-600 font-bold text-sm mb-4 uppercase dark:text-slate-400">Ubicación</h2>
                        @if($user->coordenada_latitud && $user->coordenada_longitud)
                            <div class="border-2 border-gray-300 rounded-2xl overflow-hidden w-full max-w-md h-64 shadow-lg dark:border-slate-700">
                                <iframe
                                    src="https://maps.google.com/maps?q={{ $user->coordenada_latitud }},{{ $user->coordenada_longitud }}&z=15&output=embed"
                                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade" class="dark:opacity-90">
                                </iframe>
                            </div>
                        @else
                            <p class="text-sm text-gray-400 italic dark:text-slate-500">
                                No has configurado tu ubicación todavía.
                            </p>
                        @endif
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection