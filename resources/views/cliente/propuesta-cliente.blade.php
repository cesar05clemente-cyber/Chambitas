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
        <form action="{{ route('cliente.oferta.store') }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 space-y-6">
            @csrf
            <input type="hidden" name="chambeador_id" value="{{ $oferta['chambeador']['id'] }}">

            <div class="p-4 bg-blue-50 border border-blue-100 rounded-xl mb-6">
                <p class="text-sm text-blue-800 flex gap-2">
                    <i data-lucide="info" class="w-5 h-5 shrink-0"></i>
                    Envía una propuesta directa con el precio, tiempo y detalles del trabajo que necesitas.
                </p>
            </div>

            <!-- Título del Servicio -->
            <div>
                <label class="block text-gray-800 font-bold mb-2 ml-1">¿Qué necesitas que hagan? (Título)</label>
                <input type="text" name="titulo" placeholder="Ej: Reparación de tubería en cocina"
                    class="w-full bg-white border border-gray-200 rounded-xl p-4 text-gray-900 outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <!-- Precio Ofrecido -->
            <div>
                <label class="block text-gray-800 font-bold mb-2 ml-1">Tu Presupuesto (S/.)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="text-gray-500 font-bold">S/.</span>
                    </div>
                    <input type="number" name="precio" placeholder="0.00" step="0.50" min="1"
                        class="w-full pl-12 pr-4 py-4 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 text-lg font-bold outline-none text-gray-900" required>
                </div>
            </div>

            <!-- Tiempo Estimado -->
            <div>
                <label class="block text-gray-800 font-bold mb-2 ml-1">¿Para cuándo lo necesitas?</label>
                <div class="grid grid-cols-2 gap-4">
                    <input type="number" name="tiempo_cantidad" placeholder="Ej: 2" min="1"
                        class="w-full px-4 py-4 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all" required>
                    <select name="tiempo_unidad"
                        class="w-full px-4 py-4 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all appearance-none" required>
                        <option value="horas">Horas</option>
                        <option value="dias">Días</option>
                        <option value="semanas">Semanas</option>
                    </select>
                </div>
            </div>

            <!-- Mensaje -->
            <div>
                <label class="block text-gray-800 font-bold mb-2 ml-1">Detalles del trabajo</label>
                <textarea name="descripcion" rows="4" placeholder="Explica detalladamente qué necesitas..."
                    class="w-full bg-white border border-gray-200 rounded-xl p-4 shadow-sm focus:ring-2 focus:ring-blue-500 outline-none text-gray-700 resize-none" required></textarea>
            </div>

            <!-- Botones de Acción -->
            <div class="pt-4 space-y-4">
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-500/30 transition-all transform active:scale-95 text-lg flex justify-center items-center gap-2">
                    <span>Enviar Oferta Directa</span>
                    <i data-lucide="send" class="w-5 h-5"></i>
                </button>
                
                <a href="{{ route('cliente.contactar-directo', ['id' => $oferta['chambeador']['id']]) }}"
                    class="w-full bg-[#3D3D3D] hover:bg-black text-white font-bold py-4 rounded-xl shadow-lg transition-all text-center flex justify-center items-center gap-2">
                    <span>Solo Iniciar Chat</span>
                    <i data-lucide="message-circle" class="w-5 h-5"></i>
                </a>
            </div>
        </form>
    </div>
@endsection