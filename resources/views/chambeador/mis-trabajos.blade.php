@extends('layouts.chambeador')

@section('title', 'Mis Trabajos')
@section('header-title', 'Mis Trabajos')

@push('styles')
<style>
    .status-badge-2 { background: #e0f2fe; color: #0369a1; } /* Activa */
    .status-badge-3 { background: #fef3c7; color: #92400e; } /* En Proceso */
    .status-badge-4 { background: #dcfce7; color: #15803d; } /* Completada */
    .status-badge-9 { background: #f3f4f6; color: #374151; } /* Finalizada */
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto space-y-10 pb-28 md:pb-12">

    {{-- Sección 1: Trabajos en Curso --}}
    <section class="space-y-4">
        <div class="flex items-center gap-2 pb-2 border-b border-gray-100 dark:border-slate-700">
            <i data-lucide="play-circle" class="w-5 h-5 text-blue-600 dark:text-blue-400"></i>
            <h2 class="text-xl font-bold text-gray-800 dark:text-white">Trabajos en Curso</h2>
        </div>

        @if($trabajosEnCurso->isEmpty())
            <div class="bg-gray-50 border-2 border-dashed border-gray-200 rounded-2xl p-10 text-center dark:bg-slate-800/50 dark:border-slate-700">
                <p class="text-gray-500 font-medium dark:text-slate-400">No tienes trabajos activos en este momento.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($trabajosEnCurso as $trabajo)
                    @php
                        $canal = $trabajo->canal;
                    @endphp
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition flex flex-col dark:bg-slate-800 dark:border-slate-700">
                        <div class="p-5 flex-1">
                            <div class="flex justify-between items-start mb-4">
                                <span class="status-badge-{{ $trabajo->id_estatus_solicitud }} px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider dark:bg-opacity-20">
                                    {{ $trabajo->id_estatus_solicitud == 2 ? 'Por Iniciar' : 'En Proceso' }}
                                </span>
                                <span class="text-gray-400 text-[10px] dark:text-slate-500">
                                    {{ $trabajo->fecha_creacion->diffForHumans() }}
                                </span>
                            </div>

                            <h3 class="font-bold text-gray-900 mb-1 dark:text-white">{{ $trabajo->titulo_problema }}</h3>
                            <p class="text-xs text-gray-500 mb-4 line-clamp-2 dark:text-slate-400">{{ $trabajo->descripcion_detallada }}</p>

                            <div class="space-y-2">
                                <div class="flex items-center gap-2 text-xs text-gray-600 dark:text-slate-400">
                                    <i data-lucide="user" class="w-3.5 h-3.5 text-blue-500 dark:text-blue-400"></i>
                                    <span>Cliente: <a href="{{ route('chambeador.cliente.perfil', $trabajo->cliente->id_usuario) }}" class="font-bold text-gray-900 hover:text-blue-600 transition-colors dark:text-white dark:hover:text-blue-400">{{ $trabajo->cliente->nombre_completo }}</a></span>
                                </div>
                                <div class="flex items-center gap-2 text-xs text-gray-600 dark:text-slate-400">
                                    <i data-lucide="tag" class="w-3.5 h-3.5"></i>
                                    <span>Categoría: {{ $trabajo->categoria->nombre_servicio ?? 'General' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="p-4 bg-gray-50 border-t border-gray-100 flex flex-col gap-2 dark:bg-slate-800/50 dark:border-slate-700">
                            @if(isset($trabajo->canal_unificado))
                                <a href="{{ route('chambeador.chat.show', ['idCanal' => $trabajo->canal_unificado->id_canal, 'from' => 'mis-trabajos', 'scroll_to_sid' => $trabajo->id_solicitud]) }}" 
                                   class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center py-2 rounded-xl text-xs font-bold transition">
                                    Ir al Chat / Gestionar
                                </a>
                            @elseif(isset($canal))
                                <a href="{{ route('chambeador.chat.show', $canal->id_canal) }}" 
                                   class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center py-2 rounded-xl text-xs font-bold transition">
                                    Ir al Chat / Gestionar
                                </a>
                            @else
                                <button class="w-full bg-gray-300 text-white py-2 rounded-xl text-xs font-bold cursor-not-allowed dark:bg-slate-600 dark:text-slate-400" disabled>
                                    Chat no disponible
                                </button>
                            @endif
                            @if($trabajo->cliente)
                            <button onclick="openReportClienteModal({{ $trabajo->cliente->id_usuario }}, '{{ addslashes($trabajo->cliente->nombre_completo) }}')"
                                class="w-full flex items-center justify-center gap-1.5 text-xs text-gray-400 hover:text-red-500 py-1 transition-colors dark:hover:text-red-400">
                                <i data-lucide="flag" class="w-3.5 h-3.5"></i>
                                Reportar cliente
                            </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Sección 1.5: Propuestas Enviadas --}}
    <section class="space-y-4">
        <div class="flex items-center gap-2 pb-2 border-b border-gray-100 dark:border-slate-700">
            <i data-lucide="send" class="w-5 h-5 text-green-600 dark:text-green-400"></i>
            <h2 class="text-xl font-bold text-gray-800 dark:text-white">Propuestas Enviadas</h2>
        </div>

        @if($propuestasEnviadas->isEmpty())
            <div class="bg-gray-50 border-2 border-dashed border-gray-200 rounded-2xl p-10 text-center dark:bg-slate-800/50 dark:border-slate-700">
                <p class="text-gray-500 font-medium dark:text-slate-400">Aún no has enviado ninguna propuesta.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($propuestasEnviadas as $propuesta)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition flex flex-col dark:bg-slate-800 dark:border-slate-700">
                        <div class="p-5 flex-1">
                            <div class="flex justify-between items-start mb-4">
                                @if($propuesta->id_estatus_propuesta == 1)
                                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider dark:bg-yellow-900/30 dark:text-yellow-400">Pendiente</span>
                                @elseif($propuesta->id_estatus_propuesta == 2)
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider dark:bg-green-900/30 dark:text-green-400">Aceptada</span>
                                @elseif($propuesta->id_estatus_propuesta == 3)
                                    <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider dark:bg-red-900/30 dark:text-red-400">Rechazada</span>
                                @else
                                    <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider dark:bg-slate-700 dark:text-slate-300">Desconocida</span>
                                @endif
                                <span class="text-gray-600 text-[12px] font-bold dark:text-gray-300">
                                    ${{ number_format($propuesta->monto_presupuestado, 2) }}
                                </span>
                            </div>

                            <h3 class="font-bold text-gray-900 mb-1 line-clamp-1 dark:text-white">{{ $propuesta->solicitud->titulo_problema ?? 'Solicitud Eliminada' }}</h3>
                            <p class="text-xs text-gray-500 mb-4 dark:text-slate-400">{!! nl2br(e($propuesta->comentario_propuesta)) !!}</p>

                            <div class="space-y-2">
                                <div class="flex items-center gap-2 text-xs text-gray-600 dark:text-slate-400">
                                    <i data-lucide="user" class="w-3.5 h-3.5 text-blue-500 dark:text-blue-400"></i>
                                    <span>Cliente: <a href="{{ isset($propuesta->solicitud->cliente) ? route('chambeador.cliente.perfil', $propuesta->solicitud->cliente->id_usuario) : '#' }}" class="font-bold text-gray-900 hover:text-blue-600 transition-colors dark:text-white dark:hover:text-blue-400">{{ $propuesta->solicitud->cliente->nombre_completo ?? 'Desconocido' }}</a></span>
                                </div>
                                <div class="flex items-center gap-2 text-xs text-gray-600 dark:text-slate-400">
                                    <i data-lucide="tag" class="w-3.5 h-3.5"></i>
                                    <span>Categoría: {{ $propuesta->solicitud->categoria->nombre_servicio ?? 'General' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="p-4 bg-gray-50 border-t border-gray-100 flex gap-2 dark:bg-slate-800/50 dark:border-slate-700">
                            @if(isset($propuesta->solicitud))
                                <a href="{{ route('chambeador.servicio.detalle', ['id' => $propuesta->solicitud->id_solicitud, 'from' => 'mis-trabajos']) }}" 
                                   class="flex-1 bg-blue-50 hover:bg-blue-100 text-blue-700 text-center py-2 rounded-xl text-xs font-bold transition dark:bg-blue-900/40 dark:text-blue-400 dark:hover:bg-blue-900/60">
                                    Detalles
                                </a>
                                @if(isset($propuesta->canal_unificado))
                                    <a href="{{ route('chambeador.chat.show', ['idCanal' => $propuesta->canal_unificado->id_canal, 'from' => 'mis-trabajos', 'scroll_to_sid' => $propuesta->id_solicitud]) }}" 
                                       class="flex-1 bg-green-600 hover:bg-green-700 text-white text-center py-2 rounded-xl text-xs font-bold transition">
                                        Chat
                                    </a>
                                @endif
                            @else
                                <button class="w-full bg-gray-200 text-gray-500 py-2 rounded-xl text-xs font-bold cursor-not-allowed dark:bg-slate-700 dark:text-slate-500" disabled>
                                    Solicitud no disponible
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Sección 2: Historial de Chambas --}}
    <section class="space-y-4">
        <div class="flex items-center gap-2 pb-2 border-b border-gray-100 dark:border-slate-700">
            <i data-lucide="history" class="w-5 h-5 text-purple-600 dark:text-purple-400"></i>
            <h2 class="text-xl font-bold text-gray-800 dark:text-white">Historial de Chambas</h2>
        </div>

        @if($historialUnificado->isEmpty())
            <div class="bg-gray-50 rounded-2xl p-8 text-center dark:bg-slate-800/50">
                <p class="text-gray-400 text-sm italic dark:text-slate-500">Aún no tienes historial para mostrar.</p>
            </div>
        @else
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden dark:bg-slate-800 dark:border-slate-700">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-500 font-bold text-[10px] uppercase tracking-wider dark:bg-slate-700/50 dark:text-slate-400">
                            <tr>
                                <th class="px-6 py-4">Descripción del Trabajo</th>
                                <th class="px-6 py-4">Cliente</th>
                                <th class="px-6 py-4 text-center">Estatus</th>
                                <th class="px-6 py-4 text-right">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-slate-700/60">
                            @foreach($historialUnificado as $item)
                                @if($item->tipo_historico === 'trabajo')
                                    {{-- Trabajos Completados/Finalizados --}}
                                    <tr class="hover:bg-gray-50/50 transition dark:hover:bg-slate-700/20">
                                        <td class="px-6 py-4">
                                            <p class="font-bold text-gray-900 leading-tight dark:text-white">{{ $item->titulo_problema }}</p>
                                            <p class="text-[10px] text-gray-500 dark:text-slate-400">{{ $item->categoria->nombre_servicio ?? 'General' }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('chambeador.cliente.perfil', $item->cliente->id_usuario) }}" class="text-gray-900 font-bold hover:text-blue-600 flex items-center gap-2 dark:text-gray-300 dark:hover:text-blue-400">
                                                <div class="w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center text-[10px] text-blue-600 font-black dark:bg-blue-900/30 dark:text-blue-400">
                                                    {{ strtoupper(substr($item->cliente->nombre_completo, 0, 1)) }}
                                                </div>
                                                {{ $item->cliente->nombre_completo }}
                                            </a>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="status-badge-{{ $item->id_estatus_solicitud }} px-2.5 py-1 rounded-full text-[9px] font-black uppercase dark:bg-opacity-20">
                                                {{ $item->id_estatus_solicitud == 4 ? 'Completado' : 'Finalizado' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex flex-col items-end gap-1.5">
                                            @if(isset($item->canal_unificado))
                                                <a href="{{ route('chambeador.chat.show', ['idCanal' => $item->canal_unificado->id_canal, 'from' => 'mis-trabajos', 'scroll_to_sid' => $item->id_solicitud]) }}" 
                                                   class="text-blue-600 hover:text-blue-800 font-bold text-xs inline-flex items-center gap-1 dark:text-blue-400 dark:hover:text-blue-300">
                                                    Ver Chat <i data-lucide="chevron-right" class="w-3 h-3"></i>
                                                </a>
                                            @elseif(isset($item->canal))
                                                <a href="{{ route('chambeador.chat.show', $item->canal->id_canal) }}" 
                                                   class="text-blue-600 hover:text-blue-800 font-bold text-xs inline-flex items-center gap-1 dark:text-blue-400 dark:hover:text-blue-300">
                                                    Ver Chat <i data-lucide="chevron-right" class="w-3 h-3"></i>
                                                </a>
                                            @else
                                                <span class="text-gray-300 text-xs dark:text-slate-600">Sin chat</span>
                                            @endif
                                            @if($item->cliente)
                                            <button onclick="openReportClienteModal({{ $item->cliente->id_usuario }}, '{{ addslashes($item->cliente->nombre_completo) }}')"
                                                class="text-[10px] text-gray-400 hover:text-red-500 font-bold inline-flex items-center gap-1 transition-colors dark:hover:text-red-400">
                                                <i data-lucide="flag" class="w-3 h-3"></i>
                                                Reportar mal comportamiento
                                            </button>
                                            @endif
                                            </div>
                                        </td>
                                    </tr>
                                @else
                                    {{-- Ofertas/Propuestas Rechazadas --}}
                                    @php
                                        // $item aquí es una PropuestaCotizacion
                                        $canalRechazada = \App\Models\CanalChat::encontrarOCrear($item->solicitud->id_cliente_usuario, $item->id_tecnico_usuario);
                                    @endphp
                                    <tr class="hover:bg-gray-50/50 transition bg-red-50/30 dark:bg-red-900/10 dark:hover:bg-red-900/20">
                                        <td class="px-6 py-4">
                                            <p class="font-bold text-gray-900 leading-tight opacity-75 dark:text-white">{{ $item->solicitud->titulo_problema ?? 'Solicitud Eliminada' }}</p>
                                            <p class="text-[10px] text-gray-500 dark:text-slate-400">{{ $item->solicitud->categoria->nombre_servicio ?? 'General' }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if(isset($item->solicitud->cliente))
                                                <a href="{{ route('chambeador.cliente.perfil', $item->solicitud->cliente->id_usuario) }}" class="text-gray-900 font-bold hover:text-blue-600 flex items-center gap-2 opacity-75 dark:text-gray-300 dark:hover:text-blue-400">
                                                    <div class="w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center text-[10px] text-blue-600 font-black dark:bg-blue-900/30 dark:text-blue-400">
                                                        {{ strtoupper(substr($item->solicitud->cliente->nombre_completo, 0, 1)) }}
                                                    </div>
                                                    {{ $item->solicitud->cliente->nombre_completo }}
                                                </a>
                                            @else
                                                <span class="text-gray-400 font-medium opacity-75 italic dark:text-slate-500">Desconocido</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="bg-red-100 text-red-700 px-2.5 py-1 rounded-full text-[9px] font-black uppercase dark:bg-red-900/30 dark:text-red-400">
                                                Rechazado
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex flex-col items-end gap-1.5">
                                            @if(isset($item->canal_unificado))
                                                <a href="{{ route('chambeador.chat.show', ['idCanal' => $item->canal_unificado->id_canal, 'from' => 'mis-trabajos', 'scroll_to_sid' => $item->id_solicitud]) }}" 
                                                   class="text-blue-600 hover:text-blue-800 font-bold text-xs inline-flex items-center gap-1 dark:text-blue-400 dark:hover:text-blue-300">
                                                    Ver Chat <i data-lucide="chevron-right" class="w-3 h-3"></i>
                                                </a>
                                            @elseif(isset($canalRechazada))
                                                <a href="{{ route('chambeador.chat.show', $canalRechazada->id_canal) }}" 
                                                   class="text-blue-600 hover:text-blue-800 font-bold text-xs inline-flex items-center gap-1 dark:text-blue-400 dark:hover:text-blue-300">
                                                    Ver Chat <i data-lucide="chevron-right" class="w-3 h-3"></i>
                                                </a>
                                            @else
                                                <span class="text-gray-300 text-xs dark:text-slate-600">Sin chat</span>
                                            @endif
                                            @if($item->solicitud && $item->solicitud->cliente)
                                            <button onclick="openReportClienteModal({{ $item->solicitud->cliente->id_usuario }}, '{{ addslashes($item->solicitud->cliente->nombre_completo) }}')"
                                                class="text-[10px] text-gray-400 hover:text-red-500 font-bold inline-flex items-center gap-1 transition-colors dark:hover:text-red-400">
                                                <i data-lucide="flag" class="w-3 h-3"></i>
                                                Reportar
                                            </button>
                                            @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </section>

</div>

{{-- ===== MODAL REPORTAR CLIENTE ===== --}}
<div id="reportClienteModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border-t-4 border-red-500 overflow-hidden dark:bg-slate-900 dark:border-red-600">
        <div class="px-6 pt-5 pb-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2 dark:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/></svg>
                    Reportar a <span id="rcNombre" class="text-gray-500 ml-1 font-normal dark:text-slate-400"></span>
                </h3>
                <button onclick="closeReportClienteModal()" class="text-gray-400 hover:text-gray-600 transition dark:hover:text-gray-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <p class="text-sm text-gray-500 mb-4 dark:text-slate-400">Tu reporte es confidencial. Nuestro equipo lo revisará en las próximas 48 horas.</p>
            <input type="hidden" id="rcUserId">
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5 dark:text-slate-300">Motivo del reporte *</label>
                <select id="rcCategoria" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-400 focus:outline-none dark:bg-slate-800 dark:border-slate-700 dark:text-white">
                    <option value="">Selecciona un motivo...</option>
                    <option>Cliente no pagó</option>
                    <option>Comportamiento grosero o abusivo</option>
                    <option>Cancelación injustificada</option>
                    <option>Solicitud fraudulenta</option>
                    <option>Acoso</option>
                    <option>Otro</option>
                </select>
            </div>
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5 dark:text-slate-300">Descripción adicional <span class="text-gray-400 font-normal dark:text-slate-500">(opcional)</span></label>
                <textarea id="rcDescripcion" rows="3" maxlength="500" placeholder="Cuéntanos qué pasó con más detalle..."
                    class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-400 focus:outline-none resize-none dark:bg-slate-800 dark:border-slate-700 dark:text-white"></textarea>
            </div>
            <div id="rcError" class="hidden bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-2.5 rounded-lg mb-4 dark:bg-red-900/30 dark:border-red-800 dark:text-red-400"></div>
            <div id="rcSuccess" class="hidden bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-2.5 rounded-lg mb-4 dark:bg-green-900/30 dark:border-green-800 dark:text-green-400"></div>
            <div class="flex gap-3">
                <button onclick="closeReportClienteModal()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 rounded-xl text-sm transition dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700">Cancelar</button>
                <button id="rcSubmitBtn" onclick="submitReporteCliente()" class="flex-1 bg-red-500 hover:bg-red-600 text-white font-semibold py-2.5 rounded-xl text-sm transition">Enviar Reporte</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openReportClienteModal(userId, userName) {
    document.getElementById('rcUserId').value = userId;
    document.getElementById('rcNombre').textContent = userName;
    document.getElementById('rcCategoria').value = '';
    document.getElementById('rcDescripcion').value = '';
    document.getElementById('rcError').classList.add('hidden');
    document.getElementById('rcSuccess').classList.add('hidden');
    document.getElementById('reportClienteModal').classList.remove('hidden');
}
function closeReportClienteModal() {
    document.getElementById('reportClienteModal').classList.add('hidden');
}
function submitReporteCliente() {
    const userId    = document.getElementById('rcUserId').value;
    const categoria = document.getElementById('rcCategoria').value;
    const desc      = document.getElementById('rcDescripcion').value;
    const errBox    = document.getElementById('rcError');
    const okBox     = document.getElementById('rcSuccess');
    const btn       = document.getElementById('rcSubmitBtn');
    errBox.classList.add('hidden');
    okBox.classList.add('hidden');
    if (!categoria) {
        errBox.textContent = 'Por favor selecciona el motivo del reporte.';
        errBox.classList.remove('hidden');
        return;
    }
    btn.disabled = true; btn.textContent = 'Enviando...';
    fetch('{{ route("usuario.reportar") }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json', 'Content-Type': 'application/json' },
        body: JSON.stringify({ id_reportado: userId, categoria, descripcion: desc })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            okBox.textContent = data.message;
            okBox.classList.remove('hidden');
            setTimeout(closeReportClienteModal, 2500);
        } else {
            errBox.textContent = data.message || 'Ocurrió un error.';
            errBox.classList.remove('hidden');
        }
    })
    .finally(() => { btn.disabled = false; btn.textContent = 'Enviar Reporte'; });
}
</script>
@endpush
