@extends('layouts.chambeador')

@section('title', 'Mi Perfil')

@section('header-title', 'Mi Perfil')

@section('content')
    <div class="max-w-6xl mx-auto flex flex-col md:flex-row gap-12">

        <!-- Columna Izquierda: Tarjeta de Perfil -->
        <div class="w-full md:w-80 flex flex-col items-center">
            <div class="relative w-full mt-16">
                <!-- Foto de Perfil Circular -->
                <div
                    class="absolute -top-20 left-1/2 -translate-x-1/2 w-44 h-44 bg-gray-200 border-4 border-gray-400 rounded-full flex items-center justify-center z-10 shadow-lg">
                    <i data-lucide="user" class="w-20 h-20 text-gray-400"></i>
                </div>

                <!-- Cuerpo de la Tarjeta Amarilla -->
                <div class="bg-yellow-500 rounded-3xl pt-28 pb-8 px-6 text-center shadow-xl">
                    <div class="mb-6">
                        <span class="text-4xl font-black text-white">4,0</span>
                        <div class="flex justify-center mt-2 gap-1">
                            <i data-lucide="star" class="w-6 h-6 text-yellow-300 fill-current"></i>
                            <i data-lucide="star" class="w-6 h-6 text-yellow-300 fill-current"></i>
                            <i data-lucide="star" class="w-6 h-6 text-yellow-300 fill-current"></i>
                            <i data-lucide="star" class="w-6 h-6 text-yellow-300 fill-current"></i>
                            <i data-lucide="star" class="w-6 h-6 text-black"></i>
                        </div>
                    </div>

                    <!-- Datos de Contacto -->
                    <div class="space-y-4 text-left font-bold text-gray-900 text-sm">
                        <div class="flex items-center gap-3">
                            <i data-lucide="map-pin" class="w-5 h-5"></i>
                            <span>San Pablo York</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i data-lucide="phone" class="w-5 h-5"></i>
                            <span>(22) 222-222-2222</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i data-lucide="mail" class="w-5 h-5"></i>
                            <span class="truncate">correo@ejemplo@gmail</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Botón Editar Perfil -->
            <a href="{{ route('chambeador.miperfiledit') }}"
                class="mt-8 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-10 rounded-xl flex items-center gap-3 shadow-lg transition transform active:scale-95">
                <i data-lucide="edit-3" class="w-5 h-5"></i>
                <span>Editar perfil</span>
            </a>


        </div>

        <!-- Columna Derecha: Información Detallada -->
        <div class="flex-1">
            <div class="flex flex-col md:flex-row md:items-center gap-4 mb-8">
                <div class="flex items-center gap-3">
                    <h1 class="text-3xl font-black text-black">Luis Donaldo Colosio</h1>
                    <!-- Premium Badge -->
                    <span
                        class="bg-yellow-400 text-black text-xs font-black px-2 py-1 rounded-md flex items-center gap-1 shadow-sm transform hover:scale-105 transition cursor-help"
                        title="Chambeador Verificado">
                        <i data-lucide="crown" class="w-3 h-3 fill-black"></i>
                        PRO
                    </span>
                </div>

                <div class="flex items-center gap-3 text-sm">
                    <span class="text-gray-500 font-medium">Miembro desde 2023</span>
                    <div class="hidden md:block h-4 w-px bg-gray-300"></div>
                    <span class="text-blue-600 font-bold bg-blue-50 px-3 py-1 rounded-full">Electricista</span>
                </div>
            </div>

            <!-- Descripción -->
            <div class="mb-10">
                <h2
                    class="text-lg font-bold text-black mb-4 underline decoration-2 underline-offset-4 decoration-yellow-500">
                    Descripción</h2>
                <p class="text-gray-800 text-base font-medium leading-relaxed max-w-2xl">
                    ¿Tienes un cortocircuito o necesitas renovar tu instalación eléctrica? Soy especialista en
                    diagnóstico y reparación de fallas eléctricas con más de 8 años de experiencia. Me enfoco en
                    ofrecer un servicio rápido, seguro y garantizado para que no tengas que preocuparte por
                    sobrecargas o accidentes.
                </p>
            </div>

            <!-- Lista de Servicios -->
            <div class="mb-12">
                <h2 class="text-lg font-bold text-black mb-4">Mis servicios incluyen:</h2>
                <ul class="list-disc list-inside space-y-2 text-gray-800 font-medium">
                    <li>Instalación de tableros y centros de carga.</li>
                    <li>Cableado y estructuración de redes eléctricas.</li>
                    <li>Instalación de luminarias, ventiladores y sistemas inteligentes (Smart Home).</li>
                    <li>Mantenimiento preventivo para locales comerciales.</li>
                </ul>
            </div>

            <!-- Mapa de Ubicación -->
            <div class="border-2 border-gray-400 rounded-2xl overflow-hidden w-full max-w-md h-64 shadow-lg">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3771.8426573238594!2d-98.2436914!3d19.044436!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85cfc0c6c4e8e6a5%3A0x4c5e3b5e8e0e0e0e!2sPuebla%2C%20Pue.!5e0!3m2!1ses!2smx!4v1234567890123!5m2!1ses!2smx"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>

    </div>
@endsection