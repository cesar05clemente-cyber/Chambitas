@extends('layouts.chambeador')

@section('title', 'Detalle del Servicio')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header Navigation -->
        <div class="mb-6">
            <a href="{{ route('chambeador.servicios') }}"
                class="inline-flex items-center text-gray-500 hover:text-gray-700 transition-colors">
                <i data-lucide="arrow-left" class="w-5 h-5 mr-1"></i>
                Volver a servicios
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            <!-- Job Header / Map Placeholder -->
            <div class="h-48 bg-yellow-500 relative">
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent flex items-end p-6">
                    <div>
                        <span
                            class="inline-block px-3 py-1 bg-white/20 backdrop-blur-md text-white text-xs font-bold rounded-full mb-2 border border-white/30">
                            Reparaciones del Hogar
                        </span>
                        <h1 class="text-2xl md:text-3xl font-black text-white leading-tight">
                            Necesito un plomero urgente para fuga de agua
                        </h1>
                    </div>
                </div>
            </div>

            <div class="p-6 md:p-8">

                <!-- Client Info -->
                <div class="flex items-center gap-4 mb-8 pb-8 border-b border-gray-100">
                    <div
                        class="w-14 h-14 bg-gray-200 rounded-full flex items-center justify-center text-xl font-bold text-gray-500">
                        JD
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-gray-900">Juan Cliente</h3>
                        <div class="flex items-center text-sm text-gray-500">
                            <i data-lucide="map-pin" class="w-4 h-4 mr-1"></i>
                            <span>A 2.5 km de ti</span>
                            <span class="mx-2">•</span>
                            <span class="text-yellow-500 font-bold">★ 4.8</span>
                        </div>
                    </div>
                    <div class="ml-auto text-right">
                        <p class="text-sm text-gray-500">Presupuesto</p>
                        <p class="text-2xl font-black text-green-600">S/. 120.00</p>
                    </div>
                </div>

                <!-- Job Description -->
                <div class="mb-8">
                    <h3 class="font-bold text-lg text-gray-900 mb-3">Detalles del trabajo</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Hola, tengo una fuga de agua en la tubería principal del baño del segundo piso.
                        El agua está filtrando hacia la pared de la sala. Necesito alguien que pueda venir hoy mismo
                        a revisarlo y repararlo. Tengo herramientas básicas si son necesarias, pero prefiero alguien
                        que traiga su propio equipo.
                    </p>
                </div>

                <!-- Job Stats -->
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
                    <div class="bg-gray-50 p-4 rounded-xl">
                        <p class="text-xs text-gray-500 font-bold uppercase mb-1">Fecha</p>
                        <p class="font-medium text-gray-900">Para hoy</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-xl">
                        <p class="text-xs text-gray-500 font-bold uppercase mb-1">Horario</p>
                        <p class="font-medium text-gray-900">Lo antes posible</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-xl hidden md:block">
                        <p class="text-xs text-gray-500 font-bold uppercase mb-1">Método de pago</p>
                        <p class="font-medium text-gray-900">Efectivo / Yape</p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col gap-3">
                    <a href="{{ route('chambeador.generarpropuesta', ['id' => 1]) }}"
                        class="w-full py-4 bg-yellow-400 hover:bg-yellow-300 text-black font-black rounded-xl shadow-lg shadow-yellow-400/30 text-center transition-all transform active:scale-95 text-lg">
                        Postular a este trabajo
                    </a>
                    <button type="button" onclick="window.history.back()"
                        class="w-full py-3 text-gray-500 font-medium hover:bg-gray-50 rounded-xl transition-colors">
                        Ignorar por ahora
                    </button>
                </div>

            </div>
        </div>
    </div>
@endsection