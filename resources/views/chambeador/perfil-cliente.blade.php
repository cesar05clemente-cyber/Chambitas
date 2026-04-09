@extends('layouts.chambeador')

@section('title', 'Perfil del Cliente')

@section('header-title', 'Perfil del Cliente')

@section('content')
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row gap-12 pt-16 pb-8">

        <!-- Columna Izquierda: Tarjeta de Perfil -->
        <div class="w-full md:w-80 flex flex-col items-center">
            <div class="relative w-full mt-16">
                <!-- Foto de Perfil Circular -->
                <div class="absolute -top-20 left-1/2 -translate-x-1/2 w-44 h-44 bg-gray-200 border-4 border-gray-400 rounded-full flex items-center justify-center z-10 shadow-lg overflow-hidden dark:bg-slate-800 dark:border-slate-600">
                    @if($cliente->avatar)
                        <img src="{{ asset($cliente->avatar) }}" alt="{{ $cliente->nombre_completo }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-blue-100 flex items-center justify-center text-6xl font-black text-blue-500 dark:bg-blue-900/40 dark:text-blue-400">
                            {{ substr($cliente->nombre_completo ?? 'C', 0, 1) }}
                        </div>
                    @endif
                </div>

                <!-- Cuerpo de la Tarjeta Amarilla -->
                <div class="bg-yellow-500 rounded-3xl pt-28 pb-8 px-6 text-center shadow-xl dark:bg-slate-800 dark:border dark:border-slate-700">
                    <div class="mb-6">
                        @php $rating = $promedioCalificacion ?: 0; @endphp
                        <span class="text-4xl font-black text-white dark:text-white">{{ number_format($rating, 1, '.', '') }}</span>
                        <div class="flex justify-center mt-2 gap-1 text-[#e5e7eb]">
                            @for($i = 1; $i <= 5; $i++)
                                <i data-lucide="star" class="w-6 h-6 {{ $i <= round($rating) ? 'text-yellow-300 fill-current' : 'text-[#e5e7eb] dark:text-[#e5e7eb]' }}"></i>
                            @endfor
                        </div>
                    </div>

                    <!-- Datos de Contacto -->
                    <div class="space-y-4 text-left font-bold text-gray-900 text-sm dark:text-white">
                        <div class="flex items-center gap-3">
                            <i data-lucide="map-pin" class="w-5 h-5"></i>
                            <span>{{ $cliente->ubicacion_nombre ?: 'Ubicación no definida' }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i data-lucide="phone" class="w-5 h-5"></i>
                            <span>{{ $cliente->telefono_movil ?: 'Sin teléfono' }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i data-lucide="mail" class="w-5 h-5"></i>
                            <span class="truncate">{{ $cliente->email }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Botones Laterales -->
            @if(isset($id_solicitud) && $id_solicitud)
                @php
                    $from = request('from');
                    if ($from === 'buscar') {
                        // Si viene de la lista con el modal abierto, regresa a la lista
                        $backUrl = route('chambeador.servicios', ['cat' => request('cat')]) . '#job-' . $id_solicitud;
                    } else {
                        // Si viene de la pantalla de detalles (como en Mis Trabajos), regresa a los detalles
                        $backUrl = route('chambeador.servicio.detalle', ['id' => $id_solicitud, 'from' => $from]);
                    }
                @endphp
                <a href="{{ $backUrl }}"
                    class="mt-8 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-10 rounded-xl flex items-center justify-center gap-3 shadow-lg transition transform active:scale-95 w-full dark:bg-blue-500 dark:hover:bg-blue-600">
                    <i data-lucide="arrow-left" class="w-5 h-5"></i>
                    <span>Volver a solicitud</span>
                </a>
@else
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('chambeador.dashboard') }}"
                    class="mt-8 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-10 rounded-xl flex items-center justify-center gap-3 shadow-lg transition transform active:scale-95 w-full dark:bg-blue-500 dark:hover:bg-blue-600">
                    <i data-lucide="arrow-left" class="w-5 h-5"></i>
                    <span>Volver</span>
                </a>
            @endif

            @auth
            @if(auth()->id() !== $cliente->id_usuario)
            <button
                onclick="openReportModal({{ $cliente->id_usuario }}, '{{ addslashes($cliente->nombre_completo) }}')"
                class="mt-4 flex items-center gap-2 text-sm justify-center w-full text-gray-500 hover:text-red-500 border border-gray-200 hover:border-red-300 rounded-xl px-5 py-3 transition font-semibold bg-white shadow-sm dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700 dark:hover:text-red-400 dark:hover:border-red-500">
                <i data-lucide="flag" class="w-4 h-4"></i>
                Reportar cuenta
            </button>
            @endif
            @endauth
        </div>

        <!-- Columna Derecha: Información Detallada -->
        <div class="flex-1 w-full pt-16">
            <div class="flex flex-col md:flex-row md:items-center gap-4 mb-8">
                <div class="flex items-center gap-3">
                    <h1 class="text-3xl font-black text-black dark:text-white">{{ $cliente->nombre_completo ?: 'Cliente Anónimo' }}</h1>
                    @if($cliente->kycVerification?->id_estatus_validacion == 2)
                        <span class="bg-yellow-400 text-black text-xs font-black px-2 py-1 rounded-md flex items-center gap-1 shadow-sm transform hover:scale-105 transition cursor-help" title="Perfil Verificado">
                            <i data-lucide="shield-check" class="w-3 h-3 fill-black"></i>
                            Verificado
                        </span>
                    @endif
                </div>

                <div class="flex items-center gap-3 text-sm flex-wrap">
                    <span class="text-gray-500 font-medium whitespace-nowrap dark:text-slate-400">Miembro desde {{ $cliente->created_at ? \Carbon\Carbon::parse($cliente->created_at)->year : 'recién' }}</span>
                    <div class="hidden md:block h-4 w-px bg-gray-300 dark:bg-slate-600"></div>
                    <span class="text-blue-600 font-bold bg-blue-50 px-3 py-1 rounded-full whitespace-nowrap dark:bg-blue-900/30 dark:text-blue-400">Cliente</span>
                    <div class="hidden md:block h-4 w-px bg-gray-300 dark:bg-slate-600"></div>
                    <span class="text-gray-500 font-medium whitespace-nowrap dark:text-slate-400">{{ $totalTrabajos }} Trabajos Publicados</span>
                </div>
            </div>

            <!-- Descripción -->
            <div class="mb-10 w-full overflow-hidden">
                <h2 class="text-lg font-bold text-black mb-4 underline decoration-2 underline-offset-4 decoration-yellow-500 dark:text-white">Descripción</h2>
                <p class="text-gray-800 text-base font-medium leading-relaxed whitespace-pre-line break-words w-full dark:text-slate-300">
                    {{ $cliente->descripcion ?: 'Este cliente no ha agregado una descripción a su perfil.' }}
                </p>
            </div>

            <!-- Mapa de Ubicación -->
            <section class="mt-6 mb-10 w-full">
                <h2 class="text-lg font-bold text-black mb-4 underline decoration-2 underline-offset-4 decoration-yellow-500 dark:text-white">Ubicación</h2>
                @if($cliente->coordenada_latitud && $cliente->coordenada_longitud)
                    <div class="border-2 border-gray-400 rounded-2xl overflow-hidden w-full h-64 shadow-lg lg:max-w-2xl dark:border-slate-700">
                        <iframe
                            src="https://maps.google.com/maps?q={{ $cliente->coordenada_latitud }},{{ $cliente->coordenada_longitud }}&z=15&output=embed"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade" class="dark:opacity-90">
                        </iframe>
                    </div>
                @else
                    <p class="text-sm text-gray-400 italic dark:text-slate-500">
                        Ubicación exacta no proporcionada en el mapa.
                    </p>
                @endif
            </section>

            <!-- Reseñas -->
            <section class="mt-6 w-full max-w-2xl">
                <h2 class="text-lg font-bold text-black mb-4 underline decoration-2 underline-offset-4 decoration-yellow-500 dark:text-white">Reseñas de este cliente</h2>
                <div class="space-y-4 w-full">
                    @forelse($resenas as $resena)
                        <div class="bg-gray-50 p-5 rounded-2xl border border-gray-200 shadow-sm w-full dark:bg-slate-800 dark:border-slate-700">
                            <div class="flex items-center justify-between mb-3 w-full">
                                <div class="flex items-center gap-3 flex-1 min-w-0">
                                    <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center font-bold text-gray-500 flex-shrink-0 dark:bg-slate-700 dark:text-slate-400">
                                        {{ substr($resena->tecnico->nombre_completo ?? 'T', 0, 1) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-gray-900 text-sm truncate dark:text-gray-200">{{ $resena->tecnico->nombre_completo ?? 'Chambeador Anónimo' }}</p>
                                        <p class="text-xs text-gray-500 dark:text-slate-400">{{ \Carbon\Carbon::parse($resena->fecha_publicacion)->locale('es')->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <div class="flex text-yellow-500 flex-shrink-0 ml-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i data-lucide="star" class="w-4 h-4 {{ $i <= $resena->puntuacion_estrellas ? 'fill-current' : 'text-gray-300 dark:text-slate-600' }}"></i>
                                    @endfor
                                </div>
                            </div>
                            @if($resena->comentario_feedback)
                                <p class="text-gray-700 text-sm leading-relaxed whitespace-pre-line break-words dark:text-slate-300">{{ $resena->comentario_feedback }}</p>
                            @endif
                        </div>
                    @empty
                        <div class="bg-gray-50 p-8 rounded-2xl border border-gray-200 shadow-sm text-center w-full dark:bg-slate-800 dark:border-slate-700">
                            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-yellow-100 text-yellow-600 mb-3 dark:bg-yellow-900/20 dark:text-yellow-500">
                                <i data-lucide="message-square" class="w-6 h-6"></i>
                            </div>
                            <p class="text-gray-500 font-medium dark:text-slate-400">Aún no hay reseñas para este cliente.</p>
                        </div>
                    @endforelse
                </div>
            </section>

        </div>
    </div>

    {{-- ===== MODAL REPORTAR ===== --}}
    <div id="reportarModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4 backdrop-blur-sm dark:bg-gray-900/80">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border-t-4 border-red-500 overflow-hidden dark:bg-slate-900 dark:border-red-600">
            <div class="px-6 pt-5 pb-4">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2 dark:text-white">
                        <i data-lucide="flag" class="w-5 h-5 text-red-500"></i>
                        Reportar a <span id="reportarNombre" class="text-gray-500 ml-1 font-normal dark:text-slate-400"></span>
                    </h3>
                    <button onclick="closeReportModal()" class="text-gray-400 hover:text-gray-600 transition dark:hover:text-gray-200">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <p class="text-sm text-gray-500 mb-4 dark:text-slate-400">Tu reporte es confidencial. Nuestro equipo lo revisará en las próximas 48 horas.</p>

                <input type="hidden" id="reportarUserId">

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5 dark:text-slate-300">Motivo del reporte *</label>
                    <select id="reportarCategoria" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-400 focus:outline-none dark:bg-slate-800 dark:border-slate-700 dark:text-white">
                        <option value="">Selecciona un motivo...</option>
                        <option>Fraude</option>
                        <option>Identidad Falsa</option>
                        <option>Spam</option>
                        <option>Comportamiento Inapropiado</option>
                        <option>Acoso</option>
                        <option>Servicios de Mala Calidad</option>
                        <option>Otro</option>
                    </select>
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5 dark:text-slate-300">Descripción adicional <span class="text-gray-400 font-normal dark:text-slate-500">(opcional)</span></label>
                    <textarea id="reportarDescripcion" rows="3" maxlength="500"
                        placeholder="Cuéntanos qué pasó con más detalle..."
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-400 focus:outline-none resize-none dark:bg-slate-800 dark:border-slate-700 dark:text-white"></textarea>
                </div>

                <div id="reportarError" class="hidden bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-2.5 rounded-lg mb-4 dark:bg-red-900/20 dark:border-red-800 dark:text-red-400"></div>
                <div id="reportarSuccess" class="hidden bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-2.5 rounded-lg mb-4 dark:bg-green-900/20 dark:border-green-800 dark:text-green-400"></div>

                <div class="flex gap-3">
                    <button onclick="closeReportModal()"
                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 rounded-xl text-sm transition dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700">
                        Cancelar
                    </button>
                    <button id="reportarSubmitBtn" onclick="submitReporte()"
                        class="flex-1 bg-red-500 hover:bg-red-600 text-white font-semibold py-2.5 rounded-xl text-sm transition">
                        Enviar Reporte
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function openReportModal(userId, userName) {
    document.getElementById('reportarUserId').value = userId;
    document.getElementById('reportarNombre').textContent = userName;
    document.getElementById('reportarCategoria').value = '';
    document.getElementById('reportarDescripcion').value = '';
    document.getElementById('reportarError').classList.add('hidden');
    document.getElementById('reportarSuccess').classList.add('hidden');
    document.getElementById('reportarModal').classList.remove('hidden');
    lucide.createIcons();
}

function closeReportModal() {
    document.getElementById('reportarModal').classList.add('hidden');
}

function submitReporte() {
    const userId    = document.getElementById('reportarUserId').value;
    const categoria = document.getElementById('reportarCategoria').value;
    const desc      = document.getElementById('reportarDescripcion').value;
    const errBox    = document.getElementById('reportarError');
    const okBox     = document.getElementById('reportarSuccess');
    const btn       = document.getElementById('reportarSubmitBtn');

    errBox.classList.add('hidden');
    okBox.classList.add('hidden');

    if (!categoria) {
        errBox.textContent = 'Por favor selecciona el motivo del reporte.';
        errBox.classList.remove('hidden');
        return;
    }

    btn.disabled = true;
    btn.textContent = 'Enviando...';

    fetch('{{ route("usuario.reportar") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ id_reportado: userId, categoria, descripcion: desc })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            okBox.textContent = data.message;
            okBox.classList.remove('hidden');
            setTimeout(closeReportModal, 2500);
        } else {
            errBox.textContent = data.message || 'Ocurrió un error.';
            errBox.classList.remove('hidden');
        }
    })
    .finally(() => {
        btn.disabled = false;
        btn.textContent = 'Enviar Reporte';
    });
}
</script>
@endpush
