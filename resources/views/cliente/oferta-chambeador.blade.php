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
            <!-- Sin propuestas aún -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-10 text-center w-full">
                <i data-lucide="inbox" class="w-12 h-12 mx-auto text-gray-300 mb-3"></i>
                <p class="text-gray-500 font-medium">Aún no has recibido cotizaciones.</p>
                <p class="text-gray-400 text-sm mt-1">Los chambeadores interesados aparecerán aquí.</p>
            </div>
        @else
            <!-- Una tarjeta por cada propuesta recibida -->
            <div class="w-full space-y-6">
                @foreach($propuestas as $propuesta)
                    @php
                        $canal = \App\Models\CanalChat::where('id_solicitud', $solicitud->id_solicitud)
                            ->where('id_tecnico_usuario', $propuesta->id_tecnico_usuario)
                            ->first();
                    @endphp

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 space-y-6 w-full">

                        <!-- Chambeador Info + Estado -->
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-black text-lg shrink-0">
                                {{ strtoupper(substr($propuesta->tecnico->nombre_completo ?? 'C', 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-bold text-gray-900">{{ $propuesta->tecnico->nombre_completo ?? 'Chambeador' }}</p>
                                @if($propuesta->id_estatus_propuesta == 2)
                                    <span class="text-xs font-bold text-green-600 bg-green-100 px-2 py-0.5 rounded-full">✅ Aceptada</span>
                                @else
                                    <span class="text-xs font-bold text-yellow-600 bg-yellow-100 px-2 py-0.5 rounded-full">⏳ Pendiente</span>
                                @endif
                            </div>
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

                            {{-- Ver Chat --}}
                            @if($canal)
                                <a href="{{ route('cliente.chat.show', $canal->id_canal) }}"
                                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg transition duration-200 text-center">
                                    Ver Chat
                                </a>
                            @endif

                            @if($propuesta->id_estatus_propuesta == 1)
                                {{-- Aceptar (Solo si NO es una oferta directa del cliente) --}}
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
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Aceptar
            document.querySelectorAll('.form-aceptar').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const nombre = this.getAttribute('data-nombre');
                    Swal.fire({
                        title: '¿Aceptar cotización?',
                        text: `¿Deseas aceptar la propuesta de ${nombre}?`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#FBBF24',
                        cancelButtonColor: '#6B7280',
                        confirmButtonText: 'Sí, aceptar',
                        cancelButtonText: 'Volver',
                        reverseButtons: true,
                        customClass: {
                            popup: 'rounded-3xl shadow-2xl',
                            confirmButton: 'rounded-xl font-bold py-3 px-6',
                            cancelButton: 'rounded-xl font-bold py-3 px-6'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.submit();
                        }
                    });
                });
            });

            // Rechazar
            document.querySelectorAll('.form-rechazar').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: '¿Rechazar cotización?',
                        text: "¿Estás seguro de rechazar esta propuesta? Esta acción no se puede deshacer.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#EF4444',
                        cancelButtonColor: '#6B7280',
                        confirmButtonText: 'Sí, rechazar',
                        cancelButtonText: 'Volver',
                        reverseButtons: true,
                        customClass: {
                            popup: 'rounded-3xl shadow-2xl',
                            confirmButton: 'rounded-xl font-bold py-3 px-6',
                            cancelButton: 'rounded-xl font-bold py-3 px-6'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.submit();
                        }
                    });
                });
            });

            // Cancelar Oferta Directa
            document.querySelectorAll('.form-cancelar').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: '¿Cancelar oferta?',
                        text: "¿Seguro que deseas cancelar esta oferta directa que enviaste?",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#EF4444',
                        cancelButtonColor: '#6B7280',
                        confirmButtonText: 'Sí, cancelar',
                        cancelButtonText: 'Volver',
                        reverseButtons: true,
                        customClass: {
                            popup: 'rounded-3xl shadow-2xl',
                            confirmButton: 'rounded-xl font-bold py-3 px-6',
                            cancelButton: 'rounded-xl font-bold py-3 px-6'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.submit();
                        }
                    });
                });
            });
        });
    </script>
@endpush
@endsection

