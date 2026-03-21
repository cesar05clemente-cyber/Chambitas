@extends('layouts.admin')

@section('title', 'Gestión de Reportes')

@section('header-title', 'Centro de Seguridad: Reportes')

@section('header-actions')
    <div class="flex gap-2">
        <a href="{{ route('admin.reportes', ['estado' => 'pendiente']) }}" 
            class="px-4 py-2 rounded-xl text-sm font-bold {{ $estado == 'pendiente' ? 'bg-orange-100 text-orange-700 border-2 border-orange-200' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
            Pendientes
        </a>
        <a href="{{ route('admin.reportes', ['estado' => 'todos']) }}" 
            class="px-4 py-2 rounded-xl text-sm font-bold {{ $estado == 'todos' ? 'bg-blue-100 text-blue-700 border-2 border-blue-200' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
            Todos
        </a>
    </div>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Tabla de Reportes -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4">Reportado / Riesgo</th>
                        <th class="px-6 py-4">Categoría y Motivo</th>
                        <th class="px-6 py-4">Reportado por</th>
                        <th class="px-6 py-4 text-center">Estado</th>
                        <th class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($reportes as $reporte)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="relative">
                                    <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center border-2 border-white shadow-sm overflow-hidden">
                                        @if($reporte->reportado && $reporte->reportado->avatar)
                                            <img src="{{ $reporte->reportado->avatar }}" class="w-full h-full object-cover">
                                        @else
                                            <i data-lucide="user" class="w-5 h-5 text-gray-400"></i>
                                        @endif
                                    </div>
                                    @php
                                        $strikes = $reporte->reportado->total_strikes ?? 0;
                                        $riskColor = $strikes >= 2 ? 'bg-red-500 shadow-red-200' : ($strikes == 1 ? 'bg-yellow-500 shadow-yellow-200' : 'bg-green-500 shadow-green-200');
                                    @endphp
                                    <div class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full border-2 border-white shadow-sm {{ $riskColor }}"></div>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900">{{ $reporte->reportado->nombre_completo ?? 'N/A' }}</p>
                                    <p class="text-[10px] text-gray-500 flex items-center gap-1 uppercase tracking-wider font-semibold">
                                        <i data-lucide="alert-triangle" class="w-2.5 h-2.5"></i>
                                        {{ $strikes }} Strikes / {{ $reporte->reportado->total_reportes ?? 0 }} Reportes
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-100 uppercase mb-1">
                                {{ $reporte->categoria }}
                            </span>
                            <p class="text-gray-600 line-clamp-1 max-w-xs text-xs italic">"{{ $reporte->descripcion ?? 'Sin descripción' }}"</p>
                            <p class="text-[10px] text-gray-400 mt-1">{{ $reporte->created_at->diffForHumans() }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-gray-700">{{ $reporte->reportador->nombre_completo ?? 'Sistema' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @php
                                $statusClasses = [
                                    'pendiente' => 'bg-orange-100 text-orange-700',
                                    'en_revision' => 'bg-blue-100 text-blue-700',
                                    'resuelto' => 'bg-green-100 text-green-700',
                                    'desestimado' => 'bg-gray-100 text-gray-600'
                                ];
                            @endphp
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $statusClasses[$reporte->estado] ?? 'bg-gray-100' }}">
                                {{ str_replace('_', ' ', $reporte->estado) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                @if($reporte->id_solicitud)
                                <a href="{{ route('admin.jobs.show', $reporte->id_solicitud) }}" title="Consultar Detalles de Chambita"
                                    class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition">
                                    <i data-lucide="briefcase" class="w-4 h-4"></i>
                                </a>
                                @endif
                                <button onclick="openResolveModal({{ json_encode($reporte) }})"
                                    class="px-3 py-1.5 bg-gray-900 text-white text-[11px] font-bold rounded-lg hover:bg-black transition shadow-sm">
                                    Gestionar
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                    <i data-lucide="shield-check" class="w-8 h-8 text-gray-300"></i>
                                </div>
                                <p class="text-gray-400 font-medium">Todo bajo control. No hay reportes pendientes.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($reportes->hasPages())
        <div class="p-4 border-t border-gray-100 bg-gray-50">
            {{ $reportes->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Modal de Resolución -->
<div id="resolveModal" class="hidden fixed inset-0 bg-gray-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                <i data-lucide="shield-alert" class="w-5 h-5 text-red-500"></i>
                Gestionar Reporte #<span id="modalReportId"></span>
            </h3>
            <button onclick="closeResolveModal()" class="text-gray-400 hover:text-gray-600 transition">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
        
        <form id="resolveForm" class="p-6 space-y-5">
            @csrf
            <input type="hidden" id="reportIdInput">
            
            <div class="grid grid-cols-2 gap-4 bg-gray-50 p-4 rounded-2xl border border-gray-100">
                <div>
                    <p class="text-[10px] text-gray-400 uppercase font-black mb-1">Reportado</p>
                    <p class="text-xs font-bold text-gray-900" id="modalUserReportado"></p>
                </div>
                <div>
                    <p class="text-[10px] text-gray-400 uppercase font-black mb-1">Categoría</p>
                    <p class="text-xs font-bold text-blue-600" id="modalCategoria"></p>
                </div>
                <div class="col-span-2 pt-2 border-t border-gray-200">
                    <p class="text-[10px] text-gray-400 uppercase font-black mb-1">Descripción del Incidente</p>
                    <p class="text-xs text-gray-600 italic" id="modalDescripcion"></p>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Acción de Resolución *</label>
                <select name="estado" required class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white">
                    <option value="en_revision">Dejar en Revisión</option>
                    <option value="accion_tomada">Marcar como Acción Tomada (Strike/Bloqueo)</option>
                    <option value="desestimado">Desestimar Reporte (Falsa Alarma)</option>
                </select>
                <p class="mt-1.5 text-[10px] text-gray-400">Si eliges "Acción Tomada", se recomienda suspender al usuario manualmente desde Usuarios si acumula varios reportes.</p>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nota Interna (Solo Admin)</label>
                <textarea name="nota_admin" rows="3" class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none resize-none bg-white" placeholder="Escribe la resolución de este reporte..."></textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="button" onclick="closeResolveModal()" class="flex-1 px-6 py-3 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition">Cancelar</button>
                <button type="submit" class="flex-1 px-6 py-3 bg-gray-900 text-white font-bold rounded-xl hover:bg-black transition shadow-lg">Guardar Resolución</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openResolveModal(reporte) {
        document.getElementById('modalReportId').textContent = reporte.id_reporte;
        document.getElementById('reportIdInput').value = reporte.id_reporte;
        document.getElementById('modalUserReportado').textContent = reporte.reportado ? reporte.reportado.nombre_completo : 'N/A';
        document.getElementById('modalCategoria').textContent = reporte.categoria;
        document.getElementById('modalDescripcion').textContent = reporte.descripcion || 'Sin descripción detallada.';
        document.getElementById('resolveModal').classList.remove('hidden');
        lucide.createIcons();
    }

    function closeResolveModal() {
        document.getElementById('resolveModal').classList.add('hidden');
    }

    document.getElementById('resolveForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const id = document.getElementById('reportIdInput').value;
        const formData = new FormData(this);
        
        fetch(`/admin/reportes/${id}/resolve`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(async r => {
            const data = await r.json();
            if(!r.ok) {
                throw new Error(data.message || 'Error desconocido del servidor');
            }
            return data;
        })
        .then(data => {
            if(data.success) {
                Swal.fire({
                    icon: 'success',
                    title: '¡Actualizado!',
                    text: data.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => location.reload());
            }
        })
        .catch(err => {
            console.error(err);
            Swal.fire({
                icon: 'error',
                title: 'Error al guardar',
                text: err.message,
            });
        });
    });
</script>
@endpush
@endsection
