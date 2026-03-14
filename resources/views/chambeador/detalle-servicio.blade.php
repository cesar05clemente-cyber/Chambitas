@extends('layouts.chambeador')

@section('title', 'Detalle del Servicio')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header Navigation -->
        <div class="mb-6">
            <a href="{{ route('chambeador.servicios') }}"
                class="inline-flex items-center text-gray-500 hover:text-gray-700 transition-colors">
                <i data-lucide="arrow-left" class="w-5 h-5 mr-1"></i>
                Volver a servicios
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            <!-- Job Header / Map Placeholder -->
            <div class="h-48 bg-yellow-500 relative">
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent flex items-end p-6">
                    <div>
                        <span
                            class="inline-block px-3 py-1 bg-white/20 backdrop-blur-md text-white text-xs font-bold rounded-full mb-2 border border-white/30">
                            {{ $solicitud->categoria->nombre_servicio ?? 'General' }}
                        </span>
                        <h1 class="text-2xl md:text-3xl font-black text-white leading-tight">
                            {{ $solicitud->titulo_problema }}
                        </h1>
                    </div>
                </div>
            </div>

            <div class="p-6 md:p-8">

                <!-- Client Info -->
                <div class="flex items-center gap-4 mb-8 pb-8 border-b border-gray-100">
                    <div
                        class="w-14 h-14 bg-gray-200 rounded-full flex items-center justify-center text-xl font-bold text-gray-500">
                        {{ substr($solicitud->cliente->nombre_completo ?? 'C', 0, 1) }}
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-gray-900">{{ $solicitud->cliente->nombre_completo }}</h3>
                        <div class="flex items-center text-sm text-gray-500">
                            <i data-lucide="map-pin" class="w-4 h-4 mr-1"></i>
                            <span>{{ $solicitud->ubicacion_servicio ?? 'Ubicación no especificada' }}</span>
                            <span class="mx-2">•</span>
                            <span class="text-yellow-500 font-bold">★ {{ number_format($solicitud->cliente->calificacion_promedio ?? 5.0, 1) }}</span>
                        </div>
                    </div>
                    @if(!$tienePropuesta)
                    <div class="ml-auto text-right">
                        <p class="text-sm text-gray-500">Presupuesto</p>
                        <p class="text-2xl font-black text-green-600">${{ number_format($solicitud->presupuesto_estimado, 2) }}</p>
                    </div>
                    @endif
                </div>

                <!-- Job Description -->
                <div class="mb-8">
                    <h3 class="font-bold text-lg text-gray-900 mb-3">Detalles del trabajo</h3>
                    <p class="text-gray-600 leading-relaxed whitespace-pre-line">
                        {{ $solicitud->descripcion_detallada }}
                    </p>
                </div>

                <!-- Job Stats -->
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
                    @if($tienePropuesta)
                        <div class="bg-gray-50 p-4 rounded-xl">
                            <p class="text-xs text-blue-500 font-bold uppercase mb-1">Tu cotización</p>
                            <p class="font-medium text-gray-900">${{ number_format($tienePropuesta->monto_presupuestado, 2) }}</p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-xl">
                            <p class="text-xs text-blue-500 font-bold uppercase mb-1">Tu tiempo de llegada</p>
                            <p class="font-medium text-gray-900 text-sm">{{ Str::after($tienePropuesta->comentario_propuesta, 'Tiempo estimado: ') }}</p>
                        </div>
                    @else
                        <div class="bg-gray-50 p-4 rounded-xl">
                            <p class="text-xs text-gray-500 font-bold uppercase mb-1">Fecha</p>
                            <p class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($solicitud->fecha_requerida)->format('d M, Y') }}</p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-xl">
                            <p class="text-xs text-gray-500 font-bold uppercase mb-1">Horario</p>
                            <p class="font-medium text-gray-900">{{ $solicitud->hora_requerida ?? 'Lo antes posible' }}</p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-xl hidden md:block">
                            <p class="text-xs text-gray-500 font-bold uppercase mb-1">Método de pago</p>
                            <p class="font-medium text-gray-900">Efectivo / Transferencia</p>
                        </div>
                    @endif
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col gap-3">
                    @if($tienePropuesta)
                        <form action="{{ route('chambeador.propuesta.cancelar', $tienePropuesta->id_propuesta) }}" method="POST" class="w-full">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('¿Estás seguro de cancelar y eliminar esta propuesta?')"
                                class="w-full py-4 bg-red-500 hover:bg-red-400 text-white font-black rounded-xl shadow-lg shadow-red-500/30 text-center transition-all transform active:scale-95 text-lg">
                                Cancelar Propuesta
                            </button>
                        </form>
                    @else
                        @php
                            $categoriaAOficio = [
                                'Plomería' => 'Plomero',
                                'Electricidad' => 'Electricista',
                                'Carpintería' => 'Carpintero',
                                'Albañilería' => 'Albañil',
                                'Pintura' => 'Pintor',
                                'Jardinería' => 'Jardinero',
                                'Limpieza' => 'Limpieza',
                                'Mecánica' => 'Mecánico',
                                'Tecnología' => 'Tecnología',
                                'Herrería' => 'Herrero',
                                'Cerrajería' => 'Cerrajero',
                            ];
                            $oficioRequerido = $categoriaAOficio[$solicitud->categoria->nombre_servicio ?? ''] ?? null;
                            $userOficio = auth()->user()->oficio;
                        @endphp
                        
                        @if(empty($userOficio) || strtolower($userOficio) === 'otro')
                            <div class="p-4 bg-orange-50 border border-orange-200 rounded-xl mb-2">
                                <p class="text-sm text-orange-800 font-medium mb-3">
                                    <i data-lucide="alert-triangle" class="w-4 h-4 inline mr-1"></i>
                                    Para postularte, primero debes configurar tu perfil con un oficio válido.
                                </p>
                                <a href="{{ route('chambeador.miperfil.editar') }}"
                                    class="block w-full py-3 bg-orange-500 hover:bg-orange-600 text-white font-bold rounded-xl text-center transition-colors shadow-sm">
                                    Configurar Oficio Ahora
                                </a>
                            </div>
                        @elseif($oficioRequerido && $userOficio !== $oficioRequerido)
                            <div class="p-4 bg-red-50 border border-red-200 rounded-xl mb-2">
                                <p class="text-sm text-red-800 font-medium mb-3">
                                    <i data-lucide="alert-triangle" class="w-4 h-4 inline mr-1"></i>
                                    Este trabajo requiere un especialista en <strong>{{ $oficioRequerido }}</strong>. Tu oficio actual es <strong>{{ $userOficio }}</strong>. No puedes postularte a menos que cambies tu oficio en tu perfil.
                                </p>
                                <a href="{{ route('chambeador.miperfil.editar') }}"
                                    class="block w-full py-3 bg-red-500 hover:bg-red-600 text-white font-bold rounded-xl text-center transition-colors shadow-sm">
                                    Cambiar mi Oficio
                                </a>
                            </div>
                        @else
                            <a href="{{ route('chambeador.generarpropuesta', ['id' => $solicitud->id_solicitud]) }}"
                                class="w-full py-4 bg-yellow-400 hover:bg-yellow-300 text-black font-black rounded-xl shadow-lg shadow-yellow-400/30 text-center transition-all transform active:scale-95 text-lg">
                                Postular a este trabajo
                            </a>
                        @endif
                        <button type="button" onclick="window.history.back()"
                            class="w-full py-3 text-gray-500 font-medium hover:bg-gray-50 rounded-xl transition-colors">
                            Ignorar por ahora
                        </button>
                    @endif
                </div>

            </div>
        </div>
    </div>
@endsection