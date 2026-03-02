@extends('layouts.chambeador')

@section('title', 'Mi Perfil')

@section('header-title', 'Mi Perfil')

@section('content')
    <div class="max-w-5xl mx-auto flex flex-col md:flex-row gap-12 items-start">

        <!-- Profile Card (Left) -->
        <div class="w-full md:w-80 flex flex-col items-center">
            <div class="relative z-10 -mb-20">
                <!-- Avatar Circle -->
                <div
                    class="w-48 h-48 bg-gray-300 rounded-full border-4 border-white shadow-lg flex items-center justify-center overflow-hidden">
                    <i data-lucide="camera" class="w-16 h-16 text-black"></i>
                </div>
            </div>

            <div class="bg-yellow-500 w-full pt-24 pb-10 px-6 rounded-2xl shadow-xl text-black">
                <div class="text-center mb-6">
                    <h3 class="text-3xl font-bold">4,0</h3>
                    <div class="flex justify-center gap-1 mt-1 text-yellow-300">
                        <i data-lucide="star" class="fill-current w-6 h-6"></i>
                        <i data-lucide="star" class="fill-current w-6 h-6"></i>
                        <i data-lucide="star" class="fill-current w-6 h-6"></i>
                        <i data-lucide="star" class="fill-current w-6 h-6"></i>
                        <i data-lucide="star" class="w-6 h-6 text-gray-800"></i>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <i data-lucide="map-pin" class="w-6 h-6"></i>
                        <span class="text-sm font-medium">San Pablo York</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="phone" class="w-6 h-6"></i>
                        <span class="text-sm font-medium">(22) 222-222-2222</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="mail" class="w-6 h-6"></i>
                        <span class="text-sm font-medium">correo@ejemplo@gmail</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col gap-4 mt-8 w-full items-center">
                <div class="flex gap-4">
                    <button
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-8 rounded-lg shadow-md transition w-32 text-center">
                        Guardar
                    </button>
                    <a href="{{ route('chambeador.miperfil') }}"
                        class="bg-red-500 hover:bg-red-600 text-white font-bold py-2.5 px-8 rounded-lg shadow-md transition w-32 text-center flex items-center justify-center">
                        Cancelar
                    </a>
                </div>


            </div>
        </div>

        <!-- Info Details (Right) -->
        <div class="flex-1 py-4">
            <div class="flex items-center gap-6 mb-2">
                <h1 class="text-2xl font-bold text-black uppercase tracking-tight">Luis Donaldo Colosio</h1>
                <div class="flex items-center">
                    <div class="h-8 w-1.5 bg-yellow-500 mr-2"></div>
                    <span class="text-xl font-bold text-black uppercase tracking-wider">Electricista</span>
                </div>
            </div>
            <p class="text-xs text-orange-600 font-bold mb-8 italic">Miembro desde hace 2 semanas</p>

            <div class="space-y-6">
                <section>
                    <h2 class="text-gray-600 font-semibold mb-2">Descripción</h2>
                    <p class="text-sm leading-relaxed text-gray-700">
                        ¿Tienes un cortocircuito o necesitas renovar tu instalación eléctrica? Soy especialista
                        en diagnóstico y reparación de fallas eléctricas con más de 8 años de experiencia. Me
                        enfoco en ofrecer un servicio rápido, seguro y garantizado para que no tengas que
                        preocuparte por sobrecargas o accidentes.
                    </p>
                </section>

                <section>
                    <h2 class="text-gray-600 font-semibold mb-2">Mis servicios incluyen:</h2>
                    <ul class="list-disc list-inside text-sm space-y-1 text-gray-700">
                        <li>Instalación de tableros y centros de carga.</li>
                        <li>Cableado y estructuración de redes eléctricas.</li>
                        <li>Instalación de luminarias, ventiladores y sistemas inteligentes (Smart Home).</li>
                        <li>Mantenimiento preventivo para locales comerciales.</li>
                    </ul>
                </section>

                <!-- Mapa de Ubicación -->
                <section class="mt-8">
                    <h2 class="text-gray-600 font-semibold mb-4">Ubicación</h2>
                    <div class="border-2 border-gray-400 rounded-2xl overflow-hidden w-full max-w-md h-64 shadow-lg">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3771.8426573238594!2d-98.2436914!3d19.044436!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85cfc0c6c4e8e6a5%3A0x4c5e3b5e8e0e0e0e!2sPuebla%2C%20Pue.!5e0!3m2!1ses!2smx!4v1234567890123!5m2!1ses!2smx"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </section>
            </div>
        </div>

    </div>
@endsection