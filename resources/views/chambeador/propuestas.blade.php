@extends('layouts.chambeador')

@section('title', 'Mis Propuestas')

@section('header-title', 'Mis Propuestas')

@section('content')
    <!-- Grid de Propuestas -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 pb-32 md:pb-12">

        <!-- Propuesta 1 -->
        <div class="flex flex-col">
            <img src="https://images.unsplash.com/photo-1621905251189-08b45d6a269e?w=500&auto=format&fit=crop" alt="Trabajo" class="w-full h-44 object-cover rounded-2xl shadow-lg mb-4">
            <div class="flex gap-3 mb-2">
                <div class="w-12 h-12 bg-gray-300 rounded-full border-2 border-white shrink-0"></div>
                <div class="flex flex-col">
                    <h3 class="font-bold text-lg leading-tight">Karen Días</h3>
                    <span class="text-yellow-500 font-bold text-[10px]">Puntuación</span>
                </div>
            </div>
            <p class="text-[9px] text-gray-700 leading-tight mb-4 min-h-[60px]">
                Hola, busco un electricista con experiencia para revisar el centro de carga de mi casa. Desde
                ayer, una de las pastillas se bota constantemente al encender el aire acondicionado. Necesito un
                diagnóstico para saber si es un corto o si requiero cambiar el interruptor por uno de mayor
                capacidad.
            </p>

            <!-- Stats Section -->
            <div class="flex justify-between items-start mb-4 text-[9px] font-bold text-gray-900 leading-tight">
                <div class="w-1/2">
                    Cotización: 100 Tiempo
                </div>
                <div class="w-1/2 text-right">
                    Tiempo estimado de llegada:<br>30 minutos
                </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-4">
                <button
                    class="bg-red-600 text-white text-[10px] font-bold py-1 px-4 rounded-md flex-1 hover:bg-red-700 transition">
                    Cancelar
                </button>
                <a href="{{ route('chambeador.modificarpropuesta', ['id' => 1]) }}"
                    class="bg-blue-600 text-white text-[10px] font-bold py-1 px-4 rounded-md flex-1 hover:bg-blue-700 transition inline-block text-center">
                    Modificar
                </a>
            </div>
            <div class="mt-2">
                 <a href="{{ route('chambeador.chat.iniciar', 1) }}"
                    class="block w-full bg-green-600 text-white text-[10px] font-bold py-1 px-4 rounded-md hover:bg-green-700 transition text-center">
                    Contactar Cliente
                </a>
            </div>
        </div>

        <!-- Propuesta 2 -->
        <div class="flex flex-col">
            <img src="https://images.unsplash.com/photo-1581092921461-eab62e97a780?w=500&auto=format&fit=crop" alt="Trabajo" class="w-full h-44 object-cover rounded-2xl shadow-lg mb-4 opacity-90">
            <div class="flex gap-3 mb-2">
                <div class="w-12 h-12 bg-gray-300 rounded-full border-2 border-white shrink-0"></div>
                <div class="flex flex-col">
                    <h3 class="font-bold text-lg leading-tight">Karen Días</h3>
                    <span class="text-yellow-500 font-bold text-[10px]">Puntuación</span>
                </div>
            </div>
            <p class="text-[9px] text-gray-700 leading-tight mb-4 min-h-[60px]">
                Hola, busco un electricista con experiencia para revisar el centro de carga de mi casa. Desde
                ayer, una de las pastillas se bota constantemente al encender el aire acondicionado.
            </p>
            <div class="flex justify-between items-start mb-4 text-[9px] font-bold text-gray-900 leading-tight">
                <div class="w-1/2">Cotización: 100 Tiempo</div>
                <div class="w-1/2 text-right">Tiempo estimado de llegada:<br>30 minutos</div>
            </div>
            <div class="flex gap-4">
                <button
                    class="bg-red-600 text-white text-[10px] font-bold py-1 px-4 rounded-md flex-1 hover:bg-red-700 transition">Cancelar</button>
                <a href="{{ route('chambeador.modificarpropuesta', ['id' => 2]) }}"
                    class="bg-blue-600 text-white text-[10px] font-bold py-1 px-4 rounded-md flex-1 hover:bg-blue-700 transition inline-block text-center">Modificar</a>
            </div>
        </div>

        <!-- Propuesta 3 -->
        <div class="flex flex-col">
            <img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=500&auto=format&fit=crop" alt="Trabajo" class="w-full h-44 object-cover rounded-2xl shadow-lg mb-4 opacity-90">
            <div class="flex gap-3 mb-2">
                <div class="w-12 h-12 bg-gray-300 rounded-full border-2 border-white shrink-0"></div>
                <div class="flex flex-col">
                    <h3 class="font-bold text-lg leading-tight">Karen Días</h3>
                    <span class="text-yellow-500 font-bold text-[10px]">Puntuación</span>
                </div>
            </div>
            <p class="text-[9px] text-gray-700 leading-tight mb-4 min-h-[60px]">
                Hola, busco un electricista con experiencia para revisar el centro de carga de mi casa.
            </p>
            <div class="flex justify-between items-start mb-4 text-[9px] font-bold text-gray-900 leading-tight">
                <div class="w-1/2">Cotización: 100 Tiempo</div>
                <div class="w-1/2 text-right">Tiempo estimado de llegada:<br>30 minutos</div>
            </div>
            <div class="flex gap-4">
                <button
                    class="bg-red-600 text-white text-[10px] font-bold py-1 px-4 rounded-md flex-1 hover:bg-red-700 transition">Cancelar</button>
                <a href="{{ route('chambeador.modificarpropuesta', ['id' => 3]) }}"
                    class="bg-blue-600 text-white text-[10px] font-bold py-1 px-4 rounded-md flex-1 hover:bg-blue-700 transition inline-block text-center">Modificar</a>
            </div>
        </div>

        <!-- Propuesta 4 -->
        <div class="flex flex-col">
            <img src="https://images.unsplash.com/photo-1542038784456-1ea8e935640e?w=500&auto=format&fit=crop" alt="Trabajo" class="w-full h-44 object-cover rounded-2xl shadow-lg mb-4 opacity-90">
            <div class="flex gap-3 mb-2">
                <div class="w-12 h-12 bg-gray-300 rounded-full border-2 border-white shrink-0"></div>
                <div class="flex flex-col">
                    <h3 class="font-bold text-lg leading-tight">Karen Días</h3>
                    <span class="text-yellow-500 font-bold text-[10px]">Puntuación</span>
                </div>
            </div>
            <p class="text-[9px] text-gray-700 leading-tight mb-4 min-h-[60px]">
                Hola, busco un electricista con experiencia para revisar el centro de carga de mi casa.
            </p>
            <div class="flex justify-between items-start mb-4 text-[9px] font-bold text-gray-900 leading-tight">
                <div class="w-1/2">Cotización: 100 Tiempo</div>
                <div class="w-1/2 text-right">Tiempo estimado de llegada:<br>30 minutos</div>
            </div>
            <div class="flex gap-4">
                <button
                    class="bg-red-600 text-white text-[10px] font-bold py-1 px-4 rounded-md flex-1 hover:bg-red-700 transition">Cancelar</button>
                <a href="{{ route('chambeador.modificarpropuesta', ['id' => 4]) }}"
                    class="bg-blue-600 text-white text-[10px] font-bold py-1 px-4 rounded-md flex-1 hover:bg-blue-700 transition inline-block text-center">Modificar</a>
            </div>
        </div>

    </div>
@endsection