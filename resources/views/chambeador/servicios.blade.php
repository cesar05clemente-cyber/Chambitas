@extends('layouts.chambeador')

@section('title', 'Servicios Disponibles')

@section('header-title', 'Servicios Disponibles')

@section('content')
    <!-- Filtros -->
    <div class="mb-10">
        <p class="text-xl font-bold text-gray-800">
            Filtrar por: <span class="text-gray-900 ml-2">Cercanía / Tiempo de espera / Oferta</span>
        </p>
    </div>

    <!-- Grid de Servicios -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

        @for ($i = 0; $i < 4; $i++)
            <!-- Card -->
            <div class="flex flex-col">
                <img src="https://images.unsplash.com/photo-1581092921461-eab62e97a780?w=500&auto=format&fit=crop" alt="Servicio" class="w-full h-48 object-cover rounded-2xl shadow-lg mb-4">
                <div class="flex gap-3 mb-2">
                    <div class="w-12 h-12 bg-gray-300 rounded-full border-2 border-white shrink-0"></div>
                    <div class="flex flex-col">
                        <h3 class="font-bold text-lg leading-tight">Karen Días</h3>
                        <span class="text-yellow-500 font-bold text-xs">Puntuación</span>
                    </div>
                </div>
                <p class="text-[10px] text-gray-700 leading-tight mb-4">
                    Hola, busco un electricista con experiencia para revisar el centro de carga de mi casa. Desde
                    ayer, una de las pastillas se bota constantemente al encender el aire acondicionado. Necesito un
                    diagnóstico para saber si es un corto o si requiero cambiar el interruptor por uno de mayor
                    capacidad.
                </p>
                <a href="{{ route('chambeador.servicio.detalle', ['id' => 1]) }}"
                    class="bg-blue-600 text-white text-xs font-bold py-1.5 px-6 rounded-md self-start hover:bg-blue-700 transition inline-block text-center">
                    Ver Detalles
                </a>
            </div>
        @endfor

    </div>
@endsection