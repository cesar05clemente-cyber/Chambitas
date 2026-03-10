@extends('layouts.cliente')

@section('title', 'Contraoferta')

@section('header-title', 'Contraoferta')

@section('content')
    <div class="w-full max-w-2xl mx-auto py-6">

        <!-- Header -->
        <div class="mb-8">
            <a href="javascript:history.back()"
                class="inline-flex items-center text-gray-500 hover:text-gray-700 mb-4 transition-colors">
                <i data-lucide="arrow-left" class="w-5 h-5 mr-1"></i>
                Volver
            </a>
            <h1 class="text-gray-900 text-3xl font-black text-left leading-tight">
                Contraoferta para <br>
                <span class="text-blue-600">{{ $oferta['chambeador']['nombre'] }}</span>
            </h1>
            <p class="text-gray-500 mt-2">Oferta original: <span class="font-bold text-gray-800">S/.
                    {{ number_format($oferta['precio_original'], 2) }}</span> en {{ $oferta['tiempo_original'] }}</p>
        </div>

        <!-- Formulario -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 space-y-6">

            <div class="p-4 bg-blue-50 border border-blue-100 rounded-xl mb-6">
                <p class="text-sm text-blue-800 flex gap-2">
                    <i data-lucide="info" class="w-5 h-5 shrink-0"></i>
                    Envía una contrapropuesta con el precio o tiempo que te parezca justo.
                </p>
            </div>

            <!-- Servicios (Read Only) -->
            <div>
                <label class="block text-gray-800 font-bold mb-2 ml-1">Servicio</label>
                <input type="text" value="{{ $oferta['solicitud']['titulo'] }}"
                    class="w-full bg-gray-50 border border-gray-200 rounded-xl p-4 text-gray-500 outline-none" readonly>
            </div>

            <!-- Tu Precio -->
            <div>
                <label class="block text-gray-800 font-bold mb-2 ml-1">Tu Precio (S/.)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="text-gray-500 font-bold">S/.</span>
                    </div>
                    <input type="number" placeholder="0.00" step="0.50" value="{{ $oferta['precio_original'] }}"
                        class="w-full pl-12 pr-4 py-4 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 text-lg font-bold outline-none text-gray-900">
                </div>
            </div>

            <!-- Mensaje -->
            <div>
                <label class="block text-gray-800 font-bold mb-2 ml-1">Mensaje (Opcional)</label>
                <textarea rows="3" placeholder="Ej: Te puedo ofrecer 100 soles porque..."
                    class="w-full bg-white border border-gray-200 rounded-xl p-4 shadow-sm focus:ring-2 focus:ring-blue-500 outline-none text-gray-700 resize-none"></textarea>
            </div>

            <!-- Botón Contactar -->
            <div class="pt-4">
                <a href="{{ route('cliente.contactar-directo', ['id' => $oferta['chambeador']['id']]) }}"
                    class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-green-500/30 transition-all transform active:scale-95 text-lg flex justify-center items-center gap-2 mb-4">
                    <span>Contactar con Chambeador</span>
                    <i data-lucide="message-circle" class="w-5 h-5"></i>
                </a>
            </div>

            <!-- Botón Enviar -->
            <div>
                <a href="{{ route('cliente.mis-solicitudes') }}"
                    onclick="return confirm('¿Enviar contraoferta? (Simulación)')"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-500/30 transition-all transform active:scale-95 text-lg flex justify-center items-center gap-2">
                    <span>Enviar Contraoferta</span>
                    <i data-lucide="send" class="w-5 h-5"></i>
                </a>
            </div>
        </div>
    </div>
@endsection