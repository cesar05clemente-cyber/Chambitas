@extends('layouts.chambeador')

@section('title', 'Enviar Propuesta')

@section('header-title', 'Enviar Propuesta')

@section('content')
    <div class="w-full max-w-2xl mx-auto py-6">

        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('chambeador.servicio.detalle', ['id' => $solicitud['id']]) }}"
                class="inline-flex items-center text-gray-500 hover:text-gray-700 mb-4 transition-colors">
                <i data-lucide="arrow-left" class="w-5 h-5 mr-1"></i>
                Volver al detalle
            </a>
            <h1 class="text-gray-900 text-3xl font-black text-left leading-tight">
                Tu propuesta para: <br>
                <span class="text-blue-600">{{ $solicitud['titulo'] }}</span>
            </h1>
        </div>

        @php
            // Verificar cuántas propuestas ha enviado este chambeador a esta solicitud
            $propuestasEnviadas = \App\Modules\ServicesAndProposals\Models\PropuestaCotizacion::where('id_solicitud', $solicitud['id'])
                ->where('id_tecnico_usuario', Auth::id())
                ->get();

            $totalEnviadas  = $propuestasEnviadas->count();
            $tieneActiva    = $propuestasEnviadas->whereIn('id_estatus_propuesta', [1, 2, 4, 5])->count() > 0;
            $bloqueado      = $totalEnviadas >= 2 || $tieneActiva;
            $esSegundoIntento = $totalEnviadas === 1 && !$tieneActiva;
        @endphp

        {{-- Mensaje de error de sesión --}}
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-300 text-red-700 rounded-xl">
                {{ session('error') }}
            </div>
        @endif

        {{-- ✅ Aviso de segundo intento --}}
        @if($esSegundoIntento)
            <div class="mb-6 p-4 bg-yellow-50 border border-yellow-300 text-yellow-800 rounded-xl flex items-start gap-3">
                <i data-lucide="alert-triangle" class="w-5 h-5 shrink-0 mt-0.5 text-yellow-600"></i>
                <div>
                    <p class="font-bold text-sm">Esta es tu última oportunidad</p>
                    <p class="text-xs mt-0.5">Tu primera cotización fue rechazada. Solo puedes enviar <strong>una cotización más</strong> para esta solicitud.</p>
                </div>
            </div>
        @endif

        {{-- ✅ Bloqueado — ya usó los 2 intentos --}}
        @if($bloqueado && $totalEnviadas >= 2)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-10 text-center">
                <i data-lucide="ban" class="w-12 h-12 mx-auto text-red-300 mb-3"></i>
                <h2 class="text-lg font-black text-gray-800 mb-2">Límite alcanzado</h2>
                <p class="text-gray-500 text-sm">Ya enviaste 2 cotizaciones para esta solicitud. No puedes enviar más.</p>
                <a href="{{ route('chambeador.buscar') }}"
                    class="inline-block mt-6 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-6 rounded-xl transition">
                    Buscar otras chambitas
                </a>
            </div>

        {{-- ✅ Bloqueado — tiene una propuesta activa --}}
        @elseif($bloqueado && $tieneActiva)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-10 text-center">
                <i data-lucide="clock" class="w-12 h-12 mx-auto text-yellow-300 mb-3"></i>
                <h2 class="text-lg font-black text-gray-800 mb-2">Ya tienes una propuesta activa</h2>
                <p class="text-gray-500 text-sm">El cliente aún no ha respondido tu cotización. Espera su respuesta en el chat.</p>
                <a href="{{ route('chambeador.propuestas') }}"
                    class="inline-block mt-6 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-6 rounded-xl transition">
                    Ver mis propuestas
                </a>
            </div>

        @else
        {{-- Formulario normal --}}
        <form action="{{ route('chambeador.propuesta.store') }}" method="POST"
            class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 space-y-6">

            @csrf
            <input type="hidden" name="solicitud_id" value="{{ $solicitud['id'] }}">

            <!-- Costo del Servicio -->
            <div>
                <label class="block text-gray-800 font-bold mb-2 ml-1">Tu oferta (Precio)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="text-gray-500 font-bold">$</span>
                    </div>
                    <input type="number" name="precio" placeholder="0.00" step="0.50" min="1"
                        class="w-full pl-12 pr-4 py-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all font-bold text-lg text-gray-900"
                        required>
                </div>
            </div>

            <!-- Tiempo Estimado -->
            <div>
                <label class="block text-gray-800 font-bold mb-2 ml-1">¿Cuánto tiempo tardarás?</label>
                <div class="grid grid-cols-2 gap-4">
                    <input type="number" name="tiempo_cantidad" placeholder="Ej: 2" min="1"
                        class="w-full px-4 py-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                        required>
                    <select name="tiempo_unidad"
                        class="w-full px-4 py-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all appearance-none"
                        required>
                        <option value="minutos">Minutos</option>
                        <option value="horas">Horas</option>
                        <option value="dias">Días</option>
                        <option value="semanas">Semanas</option>
                        <option value="meses">Meses</option>
                    </select>
                </div>
            </div>

            <!-- Descripción / Mensaje -->
            <div>
                <label class="block text-gray-800 font-bold mb-2 ml-1">Detalles de tu propuesta</label>
                <textarea name="descripcion" rows="4"
                    placeholder="Explícale al cliente por qué eres el indicado, qué incluye tu servicio, etc."
                    class="w-full px-4 py-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none resize-none transition-all"
                    required></textarea>
            </div>

            <!-- Ubicación del Servicio -->
            <div>
                <label class="block text-gray-800 font-bold mb-2 ml-1">Ubicación del Servicio</label>
                <div class="w-full h-48 bg-gray-200 rounded-xl overflow-hidden relative shadow-inner">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15050.198357494488!2d-99.1676647!3d19.4270245!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d1ff35f5bd1563%3A0x6c366f0e2de02ff7!2sEl%20%C3%81ngel%20de%20la%20Independencia!5e0!3m2!1ses-419!2smx!4v1646698188151!5m2!1ses-419!2smx"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>
                <p class="text-sm text-gray-500 mt-2 ml-1 flex items-center">
                    <i data-lucide="map-pin" class="w-4 h-4 mr-1 text-blue-600"></i>
                    Ubicación aproximada del cliente
                </p>
            </div>

            <!-- Botón Enviar -->
            <div class="pt-4">
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-500/30 transition-all transform active:scale-95 text-lg flex justify-center items-center gap-2">
                    <span>Enviar Propuesta</span>
                    <i data-lucide="send" class="w-5 h-5"></i>
                </button>
            </div>
        </form>
        @endif

    </div>

    @push('scripts')
    <script>
        // Restricción para el campo de precio (evitar e, +, -, .)
        const precioInput = document.querySelector('input[name="precio"]');
        if (precioInput) {
            precioInput.addEventListener('keydown', (e) => {
                // Bloquear 'e', 'E', '+', '-'
                if (['e', 'E', '+', '-'].includes(e.key)) {
                    e.preventDefault();
                }
            });

            // Limpieza extra en el evento input por si acaso pegan texto
            precioInput.addEventListener('input', () => {
                precioInput.value = precioInput.value.replace(/[eE\+\-]/g, '');
            });
        }
    </script>
    @endpush
@endsection