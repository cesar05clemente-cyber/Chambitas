@extends('layouts.cliente')

@section('title', 'Oferta del Chambeador')

@section('content')
    <div class="w-full max-w-2xl mx-auto flex flex-col items-center py-6">

        <!-- Header -->
        <div class="w-full mb-8">
            <a href="{{ route('cliente.mis-solicitudes') }}"
                class="inline-flex items-center text-gray-500 hover:text-gray-700 mb-4 transition-colors">
                <i data-lucide="arrow-left" class="w-5 h-5 mr-1"></i>
                Volver a solicitudes
            </a>
            <h1 class="text-[#FBBF24] text-4xl font-extrabold text-left leading-tight">
                Oferta de {{ $oferta['chambeador']['nombre'] }}
            </h1>
            <p class="text-gray-500 mt-2">Para: <span
                    class="font-bold text-gray-800">{{ $oferta['solicitud']['titulo'] }}</span></p>
        </div>

        <!-- Formulario (Read Only / Actions) -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 space-y-6 w-full">

            <!-- Descripción de la Propuesta -->
            <div>
                <label class="block text-gray-800 font-bold mb-2 ml-1">Propuesta del Chambeador</label>
                <div class="p-4 bg-gray-50 border border-gray-200 rounded-xl text-gray-700 leading-relaxed">
                    {{ $oferta['descripcion_propuesta'] }}
                </div>
            </div>

            <!-- Tiempo de espera -->
            <div>
                <label class="block text-gray-800 font-bold mb-2 ml-1">Tiempo estimado de llegada</label>
                <input type="text" value="{{ $oferta['tiempo_espera'] }}"
                    class="w-full bg-gray-50 border border-gray-200 rounded-xl p-4 font-bold text-gray-900 outline-none"
                    readonly>
            </div>

            <!-- Precio -->
            <div>
                <label class="block text-gray-800 font-bold mb-2 ml-1">Precio Cotizado</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="text-gray-500 font-bold">S/.</span>
                    </div>
                    <input type="text" value="{{ number_format($oferta['precio'], 2) }}"
                        class="w-full pl-12 pr-4 py-4 bg-gray-50 border border-gray-200 rounded-xl text-green-600 font-black text-xl outline-none"
                        readonly>
                </div>
            </div>

            <!-- Botones de Acción -->
            <div class="flex flex-col sm:flex-row gap-4 pt-4">
                {{-- Contraoferta / Chat --}}
                <a href="{{ route('cliente.crear-propuesta', ['chambeadorId' => $oferta['id']]) }}"
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg transition duration-200 text-center">
                    Negociar / Chat
                </a>

                {{-- Aceptar --}}
                <a href="{{ route('cliente.mis-solicitudes') }}"
                    onclick="return confirm('¿Aceptar esta oferta y contratar? (Simulación)')"
                    class="flex-1 bg-[#FBBF24] hover:bg-[#eab308] text-white font-bold py-3 px-6 rounded-xl shadow-lg transition duration-200 text-center">
                    Aceptar Oferta
                </a>

                {{-- Rechazar --}}
                <a href="{{ route('cliente.mis-solicitudes') }}" onclick="return confirm('¿Rechazar esta oferta?')"
                    class="flex-1 bg-red-500 hover:bg-red-600 text-white font-bold py-3 px-6 rounded-xl shadow-lg transition duration-200 text-center">
                    Rechazar
                </a>
            </div>
        </div>
    </div>
@endsection