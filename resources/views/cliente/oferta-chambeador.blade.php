@extends('layouts.cliente')

@section('title', 'Cotizaciones Recibidas')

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
                Cotizaciones recibidas
            </h1>
            <p class="text-gray-500 mt-2">Para: <span
                    class="font-bold text-gray-800">{{ $solicitud->titulo_problema }}</span></p>
        </div>

        @if($propuestas->isEmpty())
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-10 text-center w-full">
                <i data-lucide="inbox" class="w-12 h-12 mx-auto text-gray-300 mb-3"></i>
                <p class="text-gray-500 font-medium">Aún no has recibido cotizaciones.</p>
                <p class="text-gray-400 text-sm mt-1">Los chambeadores interesados aparecerán aquí.</p>
            </div>
        @else
            <div class="w-full space-y-6">
                @foreach($propuestas as $propuesta)
                    @php
                        $canal = \App\Models\CanalChat::where('id_solicitud', $solicitud->id_solicitud)
                            ->where('id_tecnico_usuario', $propuesta->id_tecnico_usuario)
                            ->first();
                    @endphp

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 space-y-6 w-full">

                        <!-- Chambeador Info + Estado + Botón Reportar -->
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-black text-lg shrink-0">
                                {{ strtoupper(substr($propuesta->tecnico->nombre_completo ?? 'C', 0, 1)) }}
                            </div>
                            <div class="flex-1">
                                {{-- ✅ Nombre + botón Ver perfil --}}
                                <div class="flex items-center gap-2 flex-wrap">
                                    <p class="font-bold text-gray-900">{{ $propuesta->tecnico->nombre_completo ?? 'Chambeador' }}</p>
                                    @if($propuesta->tecnico)
                                        <a href="{{ route('cliente.chambeador-perfil', $propuesta->tecnico->id_usuario) }}"
                                            class="text-[10px] font-bold text-blue-600 bg-blue-50 hover:bg-blue-100 border border-blue-200 px-2 py-0.5 rounded-full transition flex items-center gap-1"
                                            title="Ver perfil y reseñas">
                                            <i data-lucide="user" class="w-3 h-3"></i>
                                            Ver perfil
                                        </a>
                                    @endif
                                </div>
                                @if($propuesta->id_estatus_propuesta == 2)
                                    <span class="text-xs font-bold text-green-600 bg-green-100 px-2 py-0.5 rounded-full">✅ Aceptada</span>
                                @else
                                    <span class="text-xs font-bold text-yellow-600 bg-yellow-100 px-2 py-0.5 rounded-full">⏳ Pendiente</span>
                                @endif
                            </div>
                            {{-- Botón Reportar --}}
                            @if($propuesta->tecnico && $propuesta->tecnico->id_usuario !== auth()->id())
                            <button
                                onclick="openReportModal({{ $propuesta->tecnico->id_usuario }}, '{{ addslashes($propuesta->tecnico->nombre_completo ?? 'este usuario') }}')"
                                class="flex items-center gap-1 text-xs text-gray-400 hover:text-red-500 border border-gray-200 hover:border-red-300 rounded-full px-3 py-1.5 transition"
                                title="Reportar usuario">
                                <i data-lucide="flag" class="w-3.5 h-3.5"></i>
                                Reportar
                            </button>
                            @endif
                        </div>

                        <!-- Descripción de la Propuesta -->
                        <div>
                            <label class="block text-gray-800 font-bold mb-2 ml-1">Propuesta del Chambeador</label>
                            <div class="p-4 bg-gray-50 border border-gray-200 rounded-xl text-gray-700 leading-relaxed">
                                {!! nl2br(e($propuesta->comentario_propuesta)) !!}
                            </div>
                        </div>

                        <!-- Precio -->
                        <div>
                            <label class="block text-gray-800 font-bold mb-2 ml-1">Precio Cotizado</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span class="text-gray-500 font-bold">$</span>
                                </div>
                                <input type="text" value="{{ number_format($propuesta->monto_presupuestado, 2) }}"
                                    class="w-full pl-12 pr-4 py-4 bg-gray-50 border border-gray-200 rounded-xl text-green-600 font-black text-xl outline-none"
                                    readonly>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="flex flex-col sm:flex-row gap-4 pt-2">

                            @if($canal)
                                <a href="{{ route('cliente.chat.show', $canal->id_canal) }}"
                                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg transition duration-200 text-center">
                                    Ver Chat
                                </a>
                            @endif

                            @if($propuesta->id_estatus_propuesta == 1)
                                @if(!$propuesta->enviado_por_cliente)
                                    <form action="{{ route('cliente.propuesta.accept', $propuesta->id_propuesta) }}" method="POST" class="flex-1 form-aceptar" data-nombre="{{ $propuesta->tecnico->nombre_completo ?? 'este chambeador' }}">
                                        @csrf
                                        <button type="submit"
                                            class="w-full bg-[#FBBF24] hover:bg-[#eab308] text-white font-bold py-3 px-6 rounded-xl shadow-lg transition duration-200 text-center">
                                            Aceptar
                                        </button>
                                    </form>
                                @endif

                                {{-- Rechazar / Cancelar --}}
                                @if($propuesta->enviado_por_cliente)
                                    <form action="{{ route('cliente.propuesta.reject', $propuesta->id_propuesta) }}" method="POST" class="flex-1 form-cancelar">
                                        @csrf
                                        <button type="submit"
                                            class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 px-6 rounded-xl shadow-lg transition duration-200 text-center">
                                            Cancelar Oferta
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('cliente.propuesta.reject', $propuesta->id_propuesta) }}" method="POST" class="flex-1 form-rechazar">
                                        @csrf
                                        <button type="submit"
                                            class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 px-6 rounded-xl shadow-lg transition duration-200 text-center">
                                            Rechazar
                                        </button>
                                    </form>
                                @endif
                            @endif

                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>

    {{-- ===== MODAL REPORTAR ===== --}}
    <div id="reportarModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border-t-4 border-red-500 overflow-hidden">
            <div class="px-6 pt-5 pb-4">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <i data-lucide="flag" class="w-5 h-5 text-red-500"></i>
                        Reportar a <span id="reportarNombre" class="text-gray-500 ml-1 font-normal"></span>
                    </h3>
                    <button onclick="closeReportModal()" class="text-gray-400 hover:text-gray-600 transition">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <p class="text-sm text-gray-500 mb-4">Tu reporte es confidencial. Nuestro equipo lo revisará en las próximas 48 horas.</p>

                <input type="hidden" id="reportarUserId">

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Motivo del reporte *</label>
                    <select id="reportarCategoria" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-400 focus:outline-none">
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
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Descripción adicional <span class="text-gray-400 font-normal">(opcional)</span></label>
                    <textarea id="reportarDescripcion" rows="3" maxlength="500"
                        placeholder="Cuéntanos qué pasó con más detalle..."
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-400 focus:outline-none resize-none"></textarea>
                </div>

                <div id="reportarError" class="hidden bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-2.5 rounded-lg mb-4"></div>
                <div id="reportarSuccess" class="hidden bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-2.5 rounded-lg mb-4"></div>

                <div class="flex gap-3">
                    <button onclick="closeReportModal()"
                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 rounded-xl text-sm transition">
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