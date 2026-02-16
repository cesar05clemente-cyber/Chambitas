@extends('layouts.chambeador')

@section('title', 'Detalle de Servicio')

@section('header-title', 'Detalle de Servicio')

@section('content')
    <div class="max-w-6xl mx-auto flex flex-col md:flex-row gap-12 items-start">

        <!-- Tarjeta de Perfil (Izquierda) -->
        <div class="w-full md:w-80 flex flex-col items-center">
            <div class="relative z-10 -mb-24">
                <!-- Círculo de Foto/Cámara -->
                <div
                    class="w-56 h-56 bg-gray-300 rounded-full border-4 border-gray-400 shadow-md flex items-center justify-center overflow-hidden">
                    <i data-lucide="camera" class="w-16 h-16 text-black"></i>
                </div>
            </div>

            <div class="bg-yellow-600 w-full pt-28 pb-8 px-6 rounded-2xl shadow-xl text-black">
                <div class="text-center mb-6">
                    <h3 class="text-4xl font-bold">4,0</h3>
                    <div class="flex justify-center gap-1 mt-1 text-yellow-400">
                        <i data-lucide="star" class="fill-current w-6 h-6 text-yellow-500"></i>
                        <i data-lucide="star" class="fill-current w-6 h-6 text-yellow-500"></i>
                        <i data-lucide="star" class="fill-current w-6 h-6 text-yellow-500"></i>
                        <i data-lucide="star" class="fill-current w-6 h-6 text-yellow-500"></i>
                        <i data-lucide="star" class="w-6 h-6 text-gray-800"></i>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <i data-lucide="map-pin" class="w-6 h-6"></i>
                        <span class="text-sm font-bold">San Pablo York</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="phone" class="w-6 h-6"></i>
                        <span class="text-sm font-bold">(22) 222-222-2222</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="mail" class="w-6 h-6"></i>
                        <span class="text-sm font-bold break-all">correo@ejemplo@gmail</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información Detallada (Derecha) -->
        <div class="flex-1 pt-6">
            <div class="mb-4">
                <p class="text-xs text-orange-500 font-bold mb-4 uppercase tracking-wider">Miembro desde hace 2
                    semanas</p>

                <div class="space-y-8">
                    <section>
                        <h2 class="text-gray-600 font-bold text-lg mb-2">Descripción</h2>
                        <p class="text-sm leading-relaxed text-gray-700 font-medium">
                            ¿Tienes un cortocircuito o necesitas renovar tu instalación eléctrica? Soy
                            especialista en diagnóstico y reparación de fallas eléctricas con más de 8 años de
                            experiencia. Me enfoco en ofrecer un servicio rápido, seguro y garantizado para que
                            no tengas que preocuparte por sobrecargas o accidentes.
                        </p>
                    </section>

                    <section>
                        <h2 class="text-gray-600 font-bold text-lg mb-2">Mis servicios incluyen:</h2>
                        <ul class="list-disc list-inside text-sm space-y-2 text-gray-700 font-medium">
                            <li>Instalación de tableros y centros de carga.</li>
                            <li>Cableado y estructuración de redes eléctricas.</li>
                            <li>Instalación de luminarias, ventiladores y sistemas inteligentes (Smart Home).
                            </li>
                            <li>Mantenimiento preventivo para locales comerciales.</li>
                        </ul>
                    </section>

                    <!-- Mapa de Ubicación -->
                    <section>
                        <div class="border-2 border-gray-300 rounded-lg overflow-hidden w-full h-64 shadow-md">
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

    <!-- Botones de Acción Inferiores -->
    <div class="max-w-5xl mx-auto flex flex-wrap justify-center gap-6 mt-12 pb-12">
        <a href="{{ route('chambeador.generarpropuesta') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-12 rounded-lg shadow-md transition w-full sm:w-auto inline-block text-center">
            Aceptar
        </a>
        <a href="{{ route('chambeador.modificarpropuesta') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-12 rounded-lg shadow-md transition w-full sm:w-auto inline-block text-center">
            Hacer una oferta
        </a>
        <a href="{{ route('chambeador.mensajes') }}"
            class="bg-[#333333] hover:bg-black text-white font-bold py-3 px-12 rounded-lg shadow-md transition w-full sm:w-auto inline-block text-center">
            Iniciar chat
        </a>
    </div>
@endsection