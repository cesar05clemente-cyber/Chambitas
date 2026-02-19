@extends('layouts.cliente')

@section('title', 'Publicar Chambita')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('cliente.mis-solicitudes') }}"
                class="inline-flex items-center text-gray-500 hover:text-gray-700 mb-4 transition-colors">
                <i data-lucide="arrow-left" class="w-5 h-5 mr-1"></i>
                Volver a mis solicitudes
            </a>
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">Publicar Nueva Chambita</h1>
            <p class="text-gray-600 mt-2">Describe lo que necesitas y recibe ofertas de chambeadores cercanos.</p>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <form action="{{ route('cliente.solicitud.store') }}" method="POST" enctype="multipart/form-data"
                class="p-6 md:p-8 space-y-6">
                @csrf

                <!-- Título -->
                <div class="space-y-1">
                    <label for="titulo" class="block text-sm font-bold text-gray-800">¿Qué necesitas?</label>
                    <input type="text" name="titulo" id="titulo"
                        placeholder="Ej: Necesito un plomero urgente para fuga de agua"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all placeholder-gray-400"
                        required>
                </div>

                <!-- Categoría -->
                <div class="space-y-1">
                    <label for="categoria" class="block text-sm font-bold text-gray-800">Categoría</label>
                    <div class="relative">
                        <select name="categoria" id="categoria"
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all appearance-none text-gray-700"
                            required>
                            <option value="" disabled selected>Selecciona una categoría</option>
                            @foreach ($categorias as $cat)
                                <option value="{{ $cat->id_categoria }}">{{ $cat->nombre_servicio }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500">
                            <i data-lucide="chevron-down" class="w-5 h-5"></i>
                        </div>
                    </div>
                </div>

                <!-- Descripción -->
                <div class="space-y-1">
                    <label for="descripcion" class="block text-sm font-bold text-gray-800">Detalles del trabajo</label>
                    <textarea name="descripcion" id="descripcion" rows="4"
                        placeholder="Describe los detalles: qué falló, horario preferido, herramientas necesarias, etc."
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all placeholder-gray-400 resize-none"
                        required></textarea>
                </div>

                <!-- Ubicación (Oculta) -->
                <input type="hidden" name="latitud" id="latitud">
                <input type="hidden" name="longitud" id="longitud">
                
                <div class="bg-blue-50 text-blue-800 p-3 rounded-lg text-sm flex items-start gap-2" id="geo-status">
                    <i data-lucide="map-pin" class="w-5 h-5 shrink-0"></i>
                    <span>Obteniendo tu ubicación para mostrarte chambeadores cercanos...</span>
                </div>

                <!-- Submit Buttons -->
                <div class="pt-6 flex flex-col sm:flex-row gap-4">
                    <button type="button" onclick="window.history.back()"
                        class="w-full sm:w-auto px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl transition-all text-center">
                        Cancelar
                    </button>
                    <button type="submit" id="submit-btn" disabled
                        class="w-full sm:flex-1 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-500/30 transform active:scale-95 transition-all flex justify-center items-center gap-2 opacity-50 cursor-not-allowed">
                        <span>Publicar Solicitud</span>
                        <i data-lucide="send" class="w-5 h-5"></i>
                    </button>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        const latInput = document.getElementById('latitud');
                        const lonInput = document.getElementById('longitud');
                        const statusDiv = document.getElementById('geo-status');
                        const submitBtn = document.getElementById('submit-btn');

                        // Función para habilitar submit con coordenadas
                        const enableSubmit = (lat, lon, message, isError = false) => {
                            latInput.value = lat;
                            lonInput.value = lon;
                            
                            statusDiv.classList.remove('bg-blue-50', 'text-blue-800', 'bg-red-50', 'text-red-800', 'bg-green-50', 'text-green-800');
                            
                            if (isError) {
                                statusDiv.classList.add('bg-yellow-50', 'text-yellow-800');
                                statusDiv.innerHTML = `<i data-lucide="map-pin" class="w-5 h-5 shrink-0"></i> <span>${message}</span>`;
                            } else {
                                statusDiv.classList.add('bg-green-50', 'text-green-800');
                                statusDiv.innerHTML = `<i data-lucide="check-circle" class="w-5 h-5 shrink-0"></i> <span>${message}</span>`;
                            }
                            lucide.createIcons();
                            
                            submitBtn.disabled = false;
                            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                        };

                        if (navigator.geolocation) {
                            navigator.geolocation.getCurrentPosition(
                                (position) => {
                                    enableSubmit(position.coords.latitude, position.coords.longitude, 'Ubicación agregada correctamente.');
                                },
                                (error) => {
                                    console.warn('Geolocation failed, using default CDMX coords:', error);
                                    // Coordenadas por defecto (CDMX Zócalo)
                                    enableSubmit(19.432608, -99.133209, 'Ubicación no disponible. Se usará una ubicación aproximada por defecto.', true);
                                }
                            );
                        } else {
                            // Fallback inmediato
                             enableSubmit(19.432608, -99.133209, 'Tu navegador no soporta geolocalización. Usando ubicación por defecto.', true);
                        }
                    });
                </script>

            </form>
        </div>
    </div>
@endsection