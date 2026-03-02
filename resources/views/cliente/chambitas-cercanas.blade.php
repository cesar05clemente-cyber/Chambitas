@extends('layouts.cliente')

@section('title', 'Chambeadores Cercanos')

@section('content')
    <!-- Cuadrícula de Tarjetas -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        <!-- Tarjeta Repetible -->
        <!-- He creado un bucle simulado para mostrar 4 tarjetas como en la imagen -->
        <template id="card-template">
            <div class="flex flex-col bg-white p-4 rounded-lg shadow-sm">
                <!-- Imagen de Cabecera (Rectángulo Azul) -->
                <div class="w-full h-32 bg-[#556096] rounded-sm mb-3 shadow-inner"></div>

                <!-- Info del Perfil -->
                <div class="flex items-start gap-3 mb-2">
                    <!-- Avatar Círculo -->
                    <div class="w-10 h-10 rounded-full border border-gray-400 bg-gray-100 flex-shrink-0"></div>
                    <div>
                        <h3 class="font-bold text-sm leading-none">Karen Días</h3>
                        <p class="text-[10px] text-yellow-500 font-bold mt-1 uppercase tracking-tighter">
                            Puntuación</p>
                    </div>
                </div>

                <!-- Descripción -->
                <p class="text-[11px] leading-tight text-gray-600 mb-4 line-clamp-6">
                    Hola, busco un electricista con experiencia para revisar el centro de carga de mi casa.
                    Desde ayer, una de las pastillas se bota constantemente al encender el aire acondicionado.
                    Necesito un diagnóstico para saber si es un corto o si requiere cambiar el interruptor por
                    uno de mayor capacidad.
                </p>

                <!-- Botón Contactar -->
                <div class="mt-auto">
                    <a href="{{ route('cliente.chambeador-perfil', ['id' => 1]) }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-1 px-4 rounded-md text-xs shadow-sm transition inline-block">
                        Contactar
                    </a>
                </div>
            </div>
        </template>

        <!-- Renderizado de las 4 tarjetas de la imagen -->
        <div class="contents" id="cards-container"></div>
    </div>

    @push('scripts')
        <script>
            // Renderizar las 4 tarjetas para coincidir con la captura
            const container = document.getElementById('cards-container');
            const template = document.getElementById('card-template');

            // Check if template content exists (it should)
            if (template && container) {
                for (let i = 0; i < 4; i++) {
                    const clone = template.content.cloneNode(true);
                    container.appendChild(clone);
                }
            }
        </script>
    @endpush
@endsection