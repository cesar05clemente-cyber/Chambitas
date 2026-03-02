@extends('layouts.cliente')

@section('title', 'Mi Perfil (Edición)')

@section('content')
    <div class="max-w-6xl mx-auto flex flex-col md:flex-row gap-12 items-start pt-4">

        <!-- Tarjeta de Perfil Izquierda -->
        <div class="w-full md:w-80 flex flex-col items-center">
            <div class="relative z-10 -mb-24">
                <!-- Avatar con Icono de Cámara -->
                <div
                    class="w-56 h-56 bg-gray-300 rounded-full border-4 border-gray-400 shadow-md flex items-center justify-center overflow-hidden">
                    <i data-lucide="camera" class="w-16 h-16 text-black"></i>
                </div>
            </div>

            <!-- Bloque Naranja -->
            <div class="bg-[#E69E2E] w-full pt-28 pb-8 px-8 rounded-2xl shadow-xl text-black">
                <div class="text-center mb-6">
                    <h3 class="text-4xl font-bold">4,0</h3>
                    <div class="flex justify-center gap-1 mt-1">
                        <i data-lucide="star" class="fill-current w-6 h-6 text-yellow-400"></i>
                        <i data-lucide="star" class="fill-current w-6 h-6 text-yellow-400"></i>
                        <i data-lucide="star" class="fill-current w-6 h-6 text-yellow-400"></i>
                        <i data-lucide="star" class="fill-current w-6 h-6 text-yellow-400"></i>
                        <i data-lucide="star" class="w-6 h-6 text-gray-800"></i>
                    </div>
                </div>

                <!-- Información de Contacto -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <i data-lucide="map-pin" class="w-5 h-5"></i>
                        <span class="text-xs font-bold">San Pablo York</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="phone" class="w-5 h-5"></i>
                        <span class="text-xs font-bold">(22) 222-222-2222</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="mail" class="w-5 h-5"></i>
                        <span class="text-xs font-bold break-all">correo@ejemplo@gmail</span>
                    </div>
                </div>
            </div>

            <!-- Botones de Acción (Guardar / Cancelar) -->
            <div class="mt-12 flex flex-col gap-4 w-full items-center">
                <div class="flex gap-4">
                    <button
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-10 rounded-lg shadow-md transition text-sm">
                        Guardar
                    </button>
                    <a href="{{ route('cliente.miperfil') }}"
                        class="bg-[#E53E3E] hover:bg-red-700 text-white font-bold py-2.5 px-10 rounded-lg shadow-md transition text-sm inline-block text-center">
                        Cancelar
                    </a>
                </div>


            </div>
        </div>

        <!-- Detalles a la Derecha -->
        <div class="flex-1 pt-4 w-full">
            <div class="mb-4">
                <div class="flex items-center gap-8 mb-2 flex-wrap">
                    <h1 class="text-2xl font-bold text-black uppercase tracking-tight">Luis Donaldo Colosio</h1>
                    <div class="flex items-center">
                        <div class="h-6 w-1 bg-yellow-500 mr-2"></div>
                        <span class="text-lg font-bold text-black uppercase tracking-wide">Electricista</span>
                    </div>
                </div>
                <p class="text-[10px] text-orange-500 font-bold mb-8 italic">Miembro desde hace 2 semanas</p>

                <div class="space-y-6">
                    <section>
                        <h2 class="text-gray-600 font-bold text-sm mb-2 uppercase">Descripción</h2>
                        <p class="text-sm leading-relaxed text-gray-700 font-medium">
                            ¿Tienes un cortocircuito o necesitas renovar tu instalación eléctrica? Soy
                            especialista en diagnóstico y reparación de fallas eléctricas con más de 8 años de
                            experiencia. Me enfoco en ofrecer un servicio rápido, seguro y garantizado para que
                            no tengas que preocuparte por sobrecargas o accidentes.
                        </p>
                    </section>

                    <section>
                        <h2 class="text-gray-600 font-bold text-sm mb-2 uppercase">Mis servicios incluyen:</h2>
                        <ul class="list-disc list-inside text-sm space-y-1 text-gray-700 font-medium">
                            <li>Instalación de tableros y centros de carga.</li>
                            <li>Cableado y estructuración de redes eléctricas.</li>
                            <li>Instalación de luminarias, ventiladores y sistemas inteligentes (Smart Home).
                            </li>
                            <li>Mantenimiento preventivo para locales comerciales.</li>
                        </ul>
                    </section>

                    <!-- Mapa de Ubicación -->
                    <section class="mt-8">
                        <h2 class="text-gray-600 font-bold text-sm mb-4 uppercase">Ubicación</h2>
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
    </div>
@endsection