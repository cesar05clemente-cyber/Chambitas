@extends('layouts.cliente')

@section('title', 'Perfil Detallado')

@section('content')
    <div class="max-w-5xl mx-auto flex flex-col md:flex-row gap-12 items-start justify-center pt-4">

        <!-- Tarjeta de Perfil (Izquierda) -->
        <div class="w-full md:w-80 flex flex-col items-center">
            <div class="relative z-10 -mb-24">
                <!-- Círculo de Foto -->
                <div
                    class="w-56 h-56 bg-white rounded-full border-4 border-[#E69E2E] shadow-xl flex items-center justify-center overflow-hidden">
                    @if($chambeador->avatar)
                        <img src="{{ $chambeador->avatar }}" alt="{{ $chambeador->nombre_completo }}"
                            class="w-full h-full object-cover">
                    @else
                        <div class="flex flex-col items-center justify-center">
                            <i data-lucide="user" class="w-20 h-20 text-gray-300"></i>
                            <span
                                class="text-gray-400 font-bold">{{ strtoupper(substr($chambeador->nombre_completo, 0, 1)) }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-[#E69E2E] w-full pt-28 pb-8 px-8 rounded-2xl shadow-xl text-black">
                <div class="text-center mb-6">
                    <h2 class="text-xl font-black mb-1 leading-tight">{{ $chambeador->nombre_completo }}</h2>
                    <h3 class="text-4xl font-bold">
                        {{ number_format($chambeador->expediente->promedio_estrellas ?? 5.0, 1) }}
                    </h3>
                    <div class="flex justify-center gap-1 mt-1">
                        @php $rating = round($chambeador->expediente->promedio_estrellas ?? 5.0); @endphp
                        @for($i = 1; $i <= 5; $i++)
                            <i data-lucide="star"
                                class="{{ $i <= $rating ? 'fill-current text-white' : 'text-gray-800' }} w-6 h-6"></i>
                        @endfor
                    </div>
                </div>

                <!-- Info de contacto -->
                <div class="space-y-4 mb-4">
                    <p class="text-sm font-bold text-center border-t border-black/10 pt-4">Información de Ubicación</p>
                    <div class="flex items-center gap-3">
                        <i data-lucide="map-pin" class="w-5 h-5 shrink-0"></i>
                        <span
                            class="text-xs font-bold">{{ $chambeador->ubicacion_nombre ?? 'Ubicación no especificada' }}</span>
                    </div>
                    @if($chambeador->telefono_movil)
                        <div class="flex items-center gap-3">
                            <i data-lucide="phone" class="w-5 h-5 shrink-0"></i>
                            <span class="text-xs font-bold">{{ $chambeador->telefono_movil }}</span>
                        </div>
                    @endif
                    <div class="flex items-center gap-3">
                        <i data-lucide="mail" class="w-5 h-5 shrink-0"></i>
                        <span class="text-xs font-bold break-all">{{ $chambeador->email }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información Detallada (Derecha) -->
        <div class="flex-1 pt-4 w-full">
            <div class="mb-4">
                <p class="text-xs text-orange-500 font-bold mb-6 italic">
                    Miembro desde {{ \Carbon\Carbon::parse($chambeador->fecha_registro)->diffForHumans() }}
                </p>

                <div class="space-y-8">
                    @php
                        $tradeColorMap = [
                            'Plomeria'     => ['text' => '#0369a1', 'bg' => '#f0f9ff', 'border' => '#bae6fd'],
                            'Electricidad' => ['text' => '#b45309', 'bg' => '#fffbeb', 'border' => '#fef3c7'],
                            'Carpinteria'  => ['text' => '#92400e', 'bg' => '#fffaf0', 'border' => '#ffedd5'],
                            'Albañileria'  => ['text' => '#374151', 'bg' => '#f9fafb', 'border' => '#f3f4f6'],
                            'Pintura'      => ['text' => '#6d28d9', 'bg' => '#f5f3ff', 'border' => '#ddd6fe'],
                            'Jardineria'   => ['text' => '#15803d', 'bg' => '#f0fdf4', 'border' => '#dcfce7'],
                            'Limpieza'     => ['text' => '#be185d', 'bg' => '#fdf2f8', 'border' => '#fce7f3'],
                            'Mecanica'     => ['text' => '#c2410c', 'bg' => '#fff7ed', 'border' => '#ffedd5'],
                            'Tecnologia'   => ['text' => '#0f766e', 'bg' => '#f0fdfa', 'border' => '#ccfbf1'],
                            'Herreria'     => ['text' => '#334155', 'bg' => '#f8fafc', 'border' => '#f1f5f9'],
                            'Cerrajeria'   => ['text' => '#a16207', 'bg' => '#fefce8', 'border' => '#fef9c3'],
                        ];
                    @endphp

                    <!-- Oficios -->
                    @if($chambeador->categorias->count() > 0)
                        <section>
                            <h2 class="text-gray-600 font-bold text-lg mb-1">Oficios Disponibles</h2>
                            <p class="text-[10px] text-orange-500 font-bold mb-4 italic uppercase tracking-wider">
                                Presiona el oficio para ver a detalle las calificaciones
                            </p>
                            <div class="flex flex-wrap gap-2 mb-6">
                                @foreach($chambeador->categorias->take(6) as $cat)
                                    @php 
                                        $colors = $tradeColorMap[$cat->nombre_servicio] ?? ['text' => '#4b5563', 'bg' => '#f3f4f6', 'border' => '#e5e7eb'];
                                    @endphp
                                    <button 
                                        onclick="Swal.fire({
                                            title: 'Reseñas',
                                            text: 'FUNCIONALIDAD DE RESEÑA EN DESARROLLO',
                                            icon: 'info',
                                            confirmButtonText: 'Entendido',
                                            confirmButtonColor: '#E69E2E',
                                            customClass: {
                                                popup: 'rounded-3xl shadow-xl border-t-4 border-[#E69E2E]'
                                            }
                                        })"
                                        class="px-5 py-2.5 rounded-2xl text-sm font-bold border transition-all hover:scale-105 active:scale-95 shadow-sm flex flex-col items-center gap-0.5"
                                        style="color: {{ $colors['text'] }}; background-color: {{ $colors['bg'] }}; border-color: {{ $colors['border'] }};"
                                    >
                                        <span>{{ $cat->nombre_servicio }}</span>
                                        
                                        {{-- ⭐️ SIMULACIÓN DE CALIFICACIÓN: Puedes reemplazar el '4.9' por una variable real como $cat->avg_rating --}}
                                        <div class="flex items-center gap-1 opacity-70">
                                            <i data-lucide="star" class="w-3 h-3 fill-current"></i>
                                            <span class="text-[10px] font-black">4.9</span>
                                        </div>
                                    </button>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    <!-- Descripción -->
                    <section>
                        <h2 class="text-gray-600 font-bold text-lg mb-2">Descripción Profesional</h2>
                        <div class="text-sm leading-relaxed text-gray-700 font-medium whitespace-pre-line">
                            {{ $chambeador->descripcion ?: 'Este chambeador aún no ha proporcionado una descripción detallada.' }}
                        </div>
                    </section>

                    <!-- Ubicación Ampliada -->
                    <section>
                        <h2 class="text-gray-600 font-bold text-lg mb-4">Ubicación</h2>
                        <div class="border-2 border-gray-300 rounded-lg overflow-hidden w-full h-80 shadow-md">
                            @if($chambeador->coordenada_latitud && $chambeador->coordenada_longitud)
                                <iframe
                                    src="https://www.google.com/maps?q={{ $chambeador->coordenada_latitud }},{{ $chambeador->coordenada_longitud }}&z=15&output=embed"
                                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            @else
                                <div
                                    class="w-full h-full bg-gray-100 flex flex-col items-center justify-center text-gray-400 p-8 text-center">
                                    <i data-lucide="map-slash" class="w-12 h-12 mb-2"></i>
                                    <p class="text-sm italic">Mapa no disponible para esta ubicación</p>
                                </div>
                            @endif
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>

    <!-- Botones de Acción Inferiores -->
    <div class="max-w-5xl mx-auto flex justify-center gap-4 mt-12 pb-12 flex-wrap items-center">
        <a href="{{ route('cliente.crear-propuesta', ['chambeadorId' => $chambeador->id_usuario]) }}"
            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-10 rounded-xl shadow-md transition min-w-[180px] inline-block text-center">
            Hacer una oferta
        </a>
        <a href="{{ route('cliente.contactar-directo', ['id' => $chambeador->id_usuario]) }}"
            class="bg-[#3D3D3D] hover:bg-black text-white font-bold py-3 px-10 rounded-xl shadow-md transition min-w-[180px] inline-block text-center">
            Iniciar chat
        </a>
        @auth
        @if(auth()->id() !== $chambeador->id_usuario)
        <button
            onclick="openReportModal({{ $chambeador->id_usuario }}, '{{ addslashes($chambeador->nombre_completo) }}')"
            class="flex items-center gap-2 text-sm text-gray-400 hover:text-red-500 border border-gray-200 hover:border-red-300 rounded-xl px-5 py-3 transition font-medium bg-white shadow-sm">
            <i data-lucide="flag" class="w-4 h-4"></i>
            Reportar cuenta
        </button>
        @endif
        @endauth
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