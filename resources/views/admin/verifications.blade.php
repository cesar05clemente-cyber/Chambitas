@extends('layouts.admin')

@section('title', 'Verificaciones')
@section('header-title', 'Solicitudes de Verificación')

@section('header-actions')
    <div class="flex items-center gap-2 text-sm text-gray-500">
        <span class="w-2 h-2 rounded-full bg-red-500"></span>
        <span class="hidden md:inline">3 Pendientes</span>
    </div>
@endsection

@section('content')
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5 text-green-600 flex-shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

        @forelse($verificaciones as $v)
            <!-- Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        @if($v->avatar)
                            <img src="{{ $v->avatar }}" alt="Avatar" class="w-10 h-10 rounded-full object-cover">
                        @else
                            <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-700 font-bold">
                                {{ strtoupper(substr($v->nombre_completo, 0, 2)) }}
                            </div>
                        @endif
                        <div>
                            <div class="font-bold text-gray-900">{{ $v->nombre_completo }}</div>
                            <div class="text-xs text-gray-500">{{ $v->email }}</div>
                        </div>
                    </div>
                    <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded font-medium">Pendiente</span>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Documento:</span>
                        <span class="font-medium text-gray-900">{{ $v->documento_tipo }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Fecha envío:</span>
                        <span class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($v->fecha_subida)->format('d M, h:i:s A') }}</span>
                    </div>

                    <!-- Document Preview -->
                    <a href="{{ $v->archivo_url }}" target="_blank"
                        class="h-32 bg-gray-100 rounded-lg flex items-center justify-center border-2 border-dashed border-gray-200 cursor-pointer hover:bg-gray-50 transition relative group overflow-hidden">
                        
                        <!-- Try to show image preview if it's an image -->
                        @if(preg_match('/\.(jpg|jpeg|png)$/i', $v->archivo_url))
                            <img src="{{ $v->archivo_url }}" alt="Documento"
                            class="absolute inset-0 w-full h-full object-cover opacity-50 rounded-lg group-hover:opacity-75 transition">
                        @else
                            <div class="absolute inset-0 flex items-center justify-center opacity-20">
                                <i data-lucide="file-text" class="w-16 h-16 text-gray-400"></i>
                            </div>
                        @endif

                        <div class="relative z-10 flex flex-col items-center">
                            <i data-lucide="eye" class="w-6 h-6 text-gray-500 mb-1 group-hover:text-blue-600 transition"></i>
                            <span class="text-xs text-gray-600 group-hover:text-blue-600 transition font-bold">Ver Documento</span>
                        </div>
                    </a>

                    <div class="grid grid-cols-2 gap-3 pt-2">
                        {{-- Botón Rechazar: abre el modal --}}
                        <button type="button"
                            onclick="abrirModalRechazo('{{ $v->id_verificacion }}', '{{ addslashes($v->nombre_completo) }}')"
                            class="w-full flex items-center justify-center gap-2 py-2.5 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 font-medium text-sm transition transition-all active:scale-95">
                            <i data-lucide="x" class="w-4 h-4"></i> Rechazar
                        </button>
                        
                        <form action="{{ route('admin.verifications.approve', $v->id_verificacion) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center justify-center gap-2 py-2.5 rounded-lg bg-green-600 hover:bg-green-700 text-white font-medium text-sm shadow-md shadow-green-200 transition transition-all active:scale-95">
                                <i data-lucide="check" class="w-4 h-4"></i> Aprobar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="check-circle" class="w-8 h-8 text-gray-400"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900">¡Todo al día!</h3>
                <p class="text-gray-500">No hay solicitudes de verificación pendientes.</p>
            </div>
        @endforelse

    </div>

    {{-- ===== MODAL DE MOTIVO DE RECHAZO ===== --}}
    <div id="rejectModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center backdrop-blur-sm">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden transform transition-all p-6 border-t-4 border-red-500">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                    <i data-lucide="x-circle" class="w-6 h-6 text-red-500"></i>
                    Rechazar solicitud
                </h3>
                <button onclick="cerrarModalRechazo()" class="text-gray-400 hover:text-gray-600 focus:outline-none">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <p class="text-sm text-gray-600 mb-4">
                Estás por rechazar la solicitud de <strong id="rejectUserName"></strong>. Este motivo será enviado al usuario por correo electrónico.
            </p>

            <form id="rejectForm" method="POST" action="">
                @csrf
                <div class="mb-4">
                    <label for="motivoRechazo" class="block text-sm font-medium text-gray-700 mb-1">
                        Motivo de Rechazo de Registro <span class="text-red-500">*</span>
                    </label>
                    <textarea id="motivoRechazo" name="motivo" rows="4" required
                        placeholder="Describe el motivo por el que se rechaza esta solicitud de registro..."
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-red-500 focus:border-red-500 outline-none resize-none"></textarea>
                    <p class="text-xs text-gray-500 mt-1">Máximo 500 caracteres. El usuario recibirá este mensaje por correo.</p>
                </div>

                <div class="flex justify-end gap-3 mt-2">
                    <button type="button" onclick="cerrarModalRechazo()"
                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition">
                        Cancelar
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition flex items-center gap-2">
                        <i data-lucide="send" class="w-4 h-4"></i> Proceder
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function abrirModalRechazo(id, nombre) {
    document.getElementById('rejectUserName').textContent = nombre;
    document.getElementById('rejectForm').action = '/admin/verifications/' + id + '/reject';
    document.getElementById('motivoRechazo').value = '';
    document.getElementById('rejectModal').classList.remove('hidden');
    lucide.createIcons();
}

function cerrarModalRechazo() {
    document.getElementById('rejectModal').classList.add('hidden');
}

// Cerrar modal al hacer clic fuera
document.getElementById('rejectModal').addEventListener('click', function(e) {
    if (e.target === this) cerrarModalRechazo();
});
</script>
@endpush