@extends('layouts.admin')

@section('title', 'Detalle de Chambita')

@section('header-title', 'Detalle de la Solicitud')

@section('header-actions')
    <a href="{{ route('admin.jobs') }}" class="flex items-center text-sm text-gray-500 hover:text-gray-700 font-medium">
        <i data-lucide="chevron-left" class="w-4 h-4 mr-1"></i>
        Volver a la lista
    </a>
@endsection

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
    <!-- Columna Izquierda: Información Principal -->
    <div class="xl:col-span-2 space-y-8">
        
        <!-- Card: Detalles del Trabajo -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-8">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-100 uppercase tracking-wider mb-2">
                            {{ $job->categoria->nombre_categoria ?? 'Sin Categoría' }}
                        </span>
                        <h2 class="text-2xl font-black text-gray-900 leading-tight">{{ $job->titulo_problema }}</h2>
                        <p class="text-sm text-gray-500 mt-1">ID: #{{ $job->id_solicitud }} • Publicado {{ $job->fecha_creacion->diffForHumans() }}</p>
                    </div>
                    <div class="text-right">
                        @php
                            $statusColors = [
                                1 => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                2 => 'bg-blue-100 text-blue-700 border-blue-200',
                                3 => 'bg-purple-100 text-purple-700 border-purple-200',
                                4 => 'bg-green-100 text-green-700 border-green-200',
                                5 => 'bg-red-100 text-red-700 border-red-200',
                            ];
                        @endphp
                        <span class="px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest border-2 {{ $statusColors[$job->id_estatus_solicitud] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ $job->estatus->descripcion_estatus ?? 'Desconocido' }}
                        </span>
                    </div>
                </div>

                <div class="prose prose-sm max-w-none text-gray-600 mb-8 bg-gray-50 p-6 rounded-2xl border border-gray-100 italic">
                    {!! nl2br(e($job->descripcion_problema)) !!}
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
                        <p class="text-[10px] text-gray-400 uppercase font-black mb-1 italic">Presupuesto Máx.</p>
                        <p class="text-lg font-black text-gray-900">${{ number_format($job->presupuesto_estimado, 2) }}</p>
                    </div>
                    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
                        <p class="text-[10px] text-gray-400 uppercase font-black mb-1 italic">CP de Operación</p>
                        <p class="text-lg font-black text-gray-900">{{ $job->codigo_postal_servicio }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card: Reportes Asociados -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-red-50/30 flex items-center justify-between">
                <h3 class="text-lg font-black text-gray-900 flex items-center gap-2">
                    <i data-lucide="flag" class="w-5 h-5 text-red-500"></i>
                    Reportes en este Trabajo
                </h3>
                <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">
                    {{ $reportes->count() }}
                </span>
            </div>
            <div class="p-6">
                @forelse($reportes as $reporte)
                <div class="flex gap-4 p-4 rounded-2xl border border-gray-100 hover:bg-gray-50 transition mb-4 last:mb-0">
                    <div class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center shrink-0">
                        <i data-lucide="alert-circle" class="w-6 h-6 text-red-600"></i>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-start mb-1">
                            <p class="text-sm font-bold text-gray-900">
                                <span class="text-blue-600">{{ $reporte->reportador->nombre_completo }}</span> reportó a 
                                <span class="text-red-600">{{ $reporte->reportado->nombre_completo }}</span>
                            </p>
                            <span class="text-[10px] text-gray-400 font-bold uppercase">{{ $reporte->estado }}</span>
                        </div>
                        <p class="text-xs text-blue-600 font-bold mb-1 italic">Motivo: {{ $reporte->categoria }}</p>
                        <p class="text-xs text-gray-600 leading-relaxed italic">"{{ $reporte->descripcion }}"</p>
                        <p class="text-[10px] text-gray-400 mt-2 font-medium">{{ $reporte->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <div class="w-12 h-12 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="check-circle-2" class="w-6 h-6 text-green-500"></i>
                    </div>
                    <p class="text-sm text-gray-400 font-medium italic">Sin incidentes reportados en esta chambita.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Columna Derecha: Participantes y Acciones -->
    <div class="space-y-8">
        <!-- Card: Participantes -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50">
                <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest italic">Participantes</h3>
            </div>
            <div class="p-6 space-y-6">
                <!-- Cliente -->
                <div class="flex items-center gap-4 group">
                    <div class="w-12 h-12 rounded-2xl bg-blue-100 flex items-center justify-center shrink-0 border-2 border-white shadow-sm overflow-hidden">
                        @if($job->cliente->avatar)
                            <img src="{{ $job->cliente->avatar }}" class="w-full h-full object-cover">
                        @else
                            <i data-lucide="user" class="w-6 h-6 text-blue-600"></i>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[10px] text-blue-600 font-black uppercase tracking-tighter">Dueño de la Obra (Cliente)</p>
                        <p class="text-sm font-bold text-gray-900 truncate">{{ $job->cliente->nombre_completo }}</p>
                        <p class="text-[10px] text-gray-400 truncate">{{ $job->cliente->email }}</p>
                    </div>
                </div>

                <!-- Técnico (Asignado o Candidato) -->
                @if($job->tecnico)
                <div class="flex items-center gap-4 group">
                    <div class="w-12 h-12 rounded-2xl bg-yellow-100 flex items-center justify-center shrink-0 border-2 border-white shadow-sm overflow-hidden">
                        @if($job->tecnico->avatar)
                            <img src="{{ $job->tecnico->avatar }}" class="w-full h-full object-cover">
                        @else
                            <i data-lucide="wrench" class="w-6 h-6 text-yellow-600"></i>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[10px] text-yellow-600 font-black uppercase tracking-tighter italic">Chambeador Asignado</p>
                        <p class="text-sm font-bold text-gray-900 truncate">{{ $job->tecnico->nombre_completo }}</p>
                        <p class="text-[10px] text-gray-400 truncate">{{ $job->tecnico->email }}</p>
                    </div>
                </div>
                @else
                <div class="bg-gray-50 p-4 rounded-2xl border border-dashed border-gray-200">
                    <p class="text-[10px] text-gray-400 font-bold uppercase text-center italic">Sin chambeador asignado aún</p>
                    <p class="text-xs text-gray-500 font-medium text-center mt-1">{{ $job->propuestas->count() }} propuestas recibidas</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Card: Acciones de Moderación -->
        @if($job->id_estatus_solicitud != 5)
        <div class="bg-red-50 rounded-3xl border border-red-100 shadow-sm p-6 overflow-hidden relative">
            <div class="absolute top-0 right-0 p-2 opacity-10">
                <i data-lucide="shield-off" class="w-20 h-20 text-red-900"></i>
            </div>
            <h3 class="text-sm font-black text-red-900 uppercase tracking-widest italic mb-2">Zona de Control</h3>
            <p class="text-xs text-red-700/70 mb-6 font-medium leading-relaxed italic">Como administrador, puedes dar de baja este trabajo si detectas actividades fraudulentas o contenido inapropiado.</p>
            
            <button onclick="openTakedownModal()" class="w-full bg-red-600 text-white font-black py-4 rounded-2xl shadow-lg shadow-red-200 hover:bg-red-700 transition flex items-center justify-center gap-2 group tracking-widest text-sm uppercase">
                <span class="group-hover:scale-110 transition-transform">Dar de baja Trabajo</span>
            </button>
        </div>
        @else
        <div class="bg-gray-100 rounded-3xl p-6 border border-gray-200 text-center">
            <i data-lucide="lock" class="w-8 h-8 text-gray-400 mx-auto mb-2"></i>
            <p class="text-xs font-bold text-gray-500 uppercase">Trabajo Inactivo / Cancelado</p>
        </div>
        @endif
    </div>
</div>

<!-- Modal de Baja de Chambita -->
<div id="takedownModal" class="fixed inset-0 z-50 hidden bg-gray-900/50 backdrop-blur-sm overflow-y-auto h-full w-full flex items-center justify-center p-4">
    <div class="relative w-full max-w-md bg-white rounded-3xl shadow-xl overflow-hidden transform transition-all scale-95 opacity-0 duration-300" id="takedownModalContent">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between bg-red-50/50">
            <h3 class="text-xl font-black text-gray-900 flex items-center gap-2">
                <i data-lucide="shield-alert" class="w-6 h-6 text-red-500"></i>
                Justificación de Baja
            </h3>
            <button id="closeTakedownModal" type="button" class="text-gray-400 hover:text-gray-600 hover:bg-red-100 p-2 rounded-xl transition">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        
        <form action="{{ route('admin.jobs.deactivate', $job->id_solicitud) }}" method="POST" id="jobTakedownForm">
            @csrf
            <div class="p-6 space-y-5">
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 flex gap-3">
                    <i data-lucide="alert-triangle" class="w-5 h-5 text-yellow-600 shrink-0 mt-0.5"></i>
                    <p class="text-sm text-yellow-800">
                        Al confirmar, se cancelará la publicación y se enviará un correo explicativo al cliente detallando la infracción.
                    </p>
                </div>

                <div>
                    <label for="takedownCategory" class="block text-sm font-bold text-gray-700 mb-1">Motivo de la infracción legal</label>
                    <select id="takedownCategory" name="categoria" required class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition bg-gray-50 hover:bg-white text-gray-800">
                        <option value="">Selecciona el motivo legal...</option>
                        <optgroup label="Términos y Condiciones (Cliente)">
                            <option value="Cláusula 6.1: Fraude, extorsión o suplantación">Cláusula 6.1: Fraude, extorsión o suplantación</option>
                            <option value="Cláusula 6.2: Acoso o violencia de género (hacia chambeador)">Cláusula 6.2: Acoso o violencia de género (hacia chambeador)</option>
                            <option value="Cláusula 6.3: Uso de la cuenta para actividades ilícitas">Cláusula 6.3: Uso de la cuenta para actividades ilícitas</option>
                            <option value="Cláusula 6.4: Evasión del sistema o acuerdos externos">Cláusula 6.4: Evasión del sistema o acuerdos externos</option>
                        </optgroup>
                        <optgroup label="Otros Motivos">
                            <option value="Servicios Inapropiados / Spam">Servicios Inapropiados / Spam</option>
                            <option value="Incumplimiento de las Políticas de Privacidad">Incumplimiento de las Políticas de Privacidad</option>
                            <option value="Otro">Otro Motivo</option>
                        </optgroup>
                    </select>
                </div>

                <div>
                    <label for="takedownReason" class="block text-sm font-bold text-gray-700 mb-1">Nota Administrativa (Añadida en el correo)</label>
                    <textarea id="takedownReason" name="motivo" rows="3" required placeholder="Escribe detalles sobre la razón por la que eliminaste esta publicación..." class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition bg-gray-50 hover:bg-white resize-none text-gray-800"></textarea>
                </div>
            </div>

            <div class="p-6 border-t border-gray-100 bg-gray-50 flex gap-3 justify-end">
                <button type="button" id="cancelTakedownModal" class="px-5 py-2.5 rounded-xl font-bold text-gray-600 hover:text-gray-900 border border-transparent hover:bg-gray-200 transition">
                    Cancelar
                </button>
                <button type="submit" id="confirmTakedownBtn" class="px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl font-black flex items-center gap-2 transition shadow-lg shadow-red-200">
                    Eliminar Publicación
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('takedownModal');
        const content = document.getElementById('takedownModalContent');
        const closeBtn = document.getElementById('closeTakedownModal');
        const cancelBtn = document.getElementById('cancelTakedownModal');

        window.openTakedownModal = function() {
            modal.classList.remove('hidden');
            // Trigger reflow
            void modal.offsetWidth;
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        };

        function hideTakedownModal() {
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        if(closeBtn) closeBtn.addEventListener('click', hideTakedownModal);
        if(cancelBtn) cancelBtn.addEventListener('click', hideTakedownModal);

        const form = document.getElementById('jobTakedownForm');
        if(form) {
            form.addEventListener('submit', function() {
                const btn = document.getElementById('confirmTakedownBtn');
                btn.innerHTML = '<i data-lucide="loader-2" class="w-5 h-5 animate-spin"></i> Eliminando...';
                btn.disabled = true;
                lucide.createIcons();
            });
        }
    });
</script>
@endsection
