@extends(request()->is('chambeador*') ? 'layouts.chambeador' : 'layouts.cliente')

@section('title', 'Calificar Chambita')

@section('content')
    <div class="w-full max-w-lg mx-auto py-8">

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 space-y-6 dark:bg-slate-800 dark:border-slate-700">

            <!-- Header -->
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-yellow-100 mb-4 dark:bg-yellow-900/30">
                    <i data-lucide="star" class="w-8 h-8 text-yellow-500"></i>
                </div>
                <h2 class="text-2xl font-black text-gray-900 dark:text-white">¿Cómo estuvo el trabajo?</h2>
                <p class="text-gray-500 text-sm mt-1 dark:text-slate-400">
                    Califica a <span class="font-bold text-gray-800 dark:text-white">{{ $evaluado->nombre_completo }}</span>
                </p>
                <p class="text-xs text-gray-400 mt-1 dark:text-slate-500">{{ $solicitud->titulo_problema }}</p>

                {{-- Badge que indica quién está evaluando a quién --}}
                @if($esCliente)
                    <span class="inline-block mt-2 text-xs font-bold bg-blue-100 text-blue-700 px-3 py-1 rounded-full dark:bg-blue-900/40 dark:text-blue-300">
                        🧑 Tú (cliente) evalúas al chambeador
                    </span>
                @else
                    <span class="inline-block mt-2 text-xs font-bold bg-purple-100 text-purple-700 px-3 py-1 rounded-full dark:bg-purple-900/40 dark:text-purple-300">
                        🔧 Tú (chambeador) evalúas al cliente
                    </span>
                @endif
            </div>

            @if(session('error'))
                <div class="p-3 bg-red-50 border border-red-200 rounded-lg text-center dark:bg-red-900/20 dark:border-red-800">
                    <p class="text-sm text-red-700 font-medium dark:text-red-400">{{ session('error') }}</p>
                </div>
            @endif

            <form action="{{ route('calificacion.store') }}" method="POST" class="space-y-5">
                @csrf

                {{-- Campos ocultos necesarios para el controlador --}}
                <input type="hidden" name="id_solicitud"         value="{{ $solicitud->id_solicitud }}">
                <input type="hidden" name="id_tecnico_usuario"   value="{{ $solicitud->id_tecnico_usuario }}">
                <input type="hidden" name="id_cliente_evaluador" value="{{ $solicitud->id_cliente_usuario }}">
                <input type="hidden" name="tipo_evaluador"       value="{{ $tipoEvaluador }}">

                <!-- Estrellas interactivas -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-3 text-center dark:text-slate-300">Puntuación</label>
                    <div class="flex justify-center gap-2" id="stars-container">
                        @for($i = 1; $i <= 5; $i++)
                            <button type="button" data-value="{{ $i }}"
                                class="star-btn text-4xl text-gray-300 hover:text-yellow-400 transition-colors focus:outline-none dark:text-slate-600"
                                onclick="seleccionarEstrella({{ $i }})">
                                ★
                            </button>
                        @endfor
                    </div>
                    <input type="hidden" name="puntuacion_estrellas" id="puntuacion_input" value="0">
                    @error('puntuacion_estrellas')
                        <p class="text-xs text-red-500 text-center mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Comentario -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2 dark:text-slate-300">Comentario (opcional)</label>
                    <textarea name="comentario_feedback" rows="4" maxlength="500"
                        placeholder="Cuéntanos cómo fue tu experiencia..."
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all text-sm resize-none dark:bg-slate-900 dark:border-slate-700 dark:text-white">{{ old('comentario_feedback') }}</textarea>
                </div>

                <button type="submit"
                    class="w-full bg-yellow-400 hover:bg-yellow-500 text-white font-black py-3 rounded-xl transition-all text-center">
                    ⭐ Enviar Calificación
                </button>
            </form>

            <!-- Calificar más tarde -->
            <div class="text-center">
                <a href="{{ $esCliente ? route('cliente.mis-solicitudes') : route('chambeador.dashboard') }}"
                    class="text-sm text-gray-400 hover:text-gray-600 transition-colors dark:text-slate-500 dark:hover:text-slate-300">
                    Calificar más tarde
                </a>
            </div>

        </div>
    </div>

    <script>
        function seleccionarEstrella(valor) {
            document.getElementById('puntuacion_input').value = valor;
            const btns = document.querySelectorAll('.star-btn');
            btns.forEach((btn, idx) => {
                if (idx < valor) {
                    btn.classList.add('text-yellow-400');
                    btn.classList.remove('text-gray-300', 'dark:text-slate-600');
                } else {
                    btn.classList.remove('text-yellow-400');
                    btn.classList.add('text-gray-300', 'dark:text-slate-600');
                }
            });
        }
    </script>
@endsection