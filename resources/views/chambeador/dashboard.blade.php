@extends('layouts.chambeador')

@section('title', 'Dashboard')

@section('header-title', '¡Hola, ' . Auth::user()->nombre_completo . '! 👋')

@section('content')
    <div class="max-w-7xl mx-auto space-y-6">

        {{-- ✅ AGREGADO: Alerta de propuestas aceptadas pendientes de iniciar --}}
        @if($propuestasAceptadas->count() > 0)
            <div class="bg-green-50 border border-green-200 rounded-xl p-4 space-y-2">
                <p class="text-green-800 font-black text-sm flex items-center gap-2">
                    <i data-lucide="bell-ring" class="w-4 h-4"></i>
                    ¡{{ $propuestasAceptadas->count() == 1 ? 'Tienes una propuesta aceptada' : 'Tienes ' . $propuestasAceptadas->count() . ' propuestas aceptadas' }}! Ya puedes iniciar el trabajo.
                </p>
                @foreach($propuestasAceptadas as $pa)
                    <div class="flex items-center justify-between bg-white border border-green-100 rounded-lg px-4 py-2">
                        <div>
                            <p class="text-sm font-bold text-gray-800">{{ $pa->solicitud->titulo_problema }}</p>
                            <p class="text-xs text-gray-500">Cliente: {{ $pa->solicitud->cliente->nombre_completo }}</p>
                        </div>
                        @php
                            $canal = \App\Models\CanalChat::where('id_solicitud', $pa->solicitud->id_solicitud)
                                ->where('id_tecnico_usuario', Auth::id())
                                ->first();
                        @endphp
                        @if($canal)
                            <a href="{{ route('chambeador.chat.show', $canal->id_canal) }}"
                                class="bg-green-600 hover:bg-green-700 text-white text-xs font-bold px-3 py-1.5 rounded-lg transition">
                                Ir al Chat →
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Metrics Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Ganancias -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center gap-4">
                <div class="p-3 bg-green-50 text-green-600 rounded-lg">
                    <i data-lucide="dollar-sign" class="w-8 h-8"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-medium">Ganancias este Mes</p>
                    <h3 class="text-2xl font-bold text-gray-900">$4,500 MXN</h3>
                    <p class="text-xs text-green-600 font-medium flex items-center mt-1">
                        <i data-lucide="trending-up" class="w-3 h-3 mr-1"></i> +15% vs mes ant.
                    </p>
                </div>
            </div>

            <!-- Trabajos Completados -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center gap-4">
                <div class="p-3 bg-blue-50 text-blue-600 rounded-lg">
                    <i data-lucide="check-circle-2" class="w-8 h-8"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-medium">Chambitas Completadas</p>
                    <h3 class="text-2xl font-bold text-gray-900">12</h3>
                    <p class="text-xs text-blue-600 font-medium mt-1">Nivel Experto</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6">

            <!-- Recent Activity Column (Larger) -->
            <div class="space-y-6">
                <!-- Section Title -->
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-gray-800 text-lg">Actividad Reciente</h3>
                    <a href="#" class="text-sm text-blue-600 font-medium hover:underline">Ver todo</a>
                </div>

                <!-- Activity Table -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <table class="w-full text-sm text-left text-gray-600">
                        <tbody class="divide-y divide-gray-50">
                            <!-- Item de Mensaje (Real o Vacío) -->
                            <tr class="hover:bg-gray-50 transition cursor-pointer"
                                onclick="window.location='{{ route('chambeador.chat.index') }}'">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-green-50 text-green-600 rounded-lg">
                                            <i data-lucide="message-circle" class="w-4 h-4"></i>
                                        </div>
                                        <div>
                                            <p class="text-gray-900 font-medium">Nuevo Mensaje</p>
                                            @if($ultimoMensaje)
                                                <p class="text-xs text-gray-500">
                                                    {{ $ultimoMensaje->remitente->nombre_completo }}:
                                                    "{{ Str::limit($ultimoMensaje->cuerpo_mensaje, 40, '...') }}"
                                                    @if(strlen($ultimoMensaje->cuerpo_mensaje) > 40)
                                                        <span class="text-blue-500 font-semibold italic ml-1">ver mensajes...</span>
                                                    @endif
                                                </p>
                                            @else
                                                <p class="text-xs text-gray-500 italic">Sin mensajes nuevos</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="text-xs text-gray-400">
                                        {{ $ultimoMensaje ? $ultimoMensaje->timestamp_envio->diffForHumans() : '—' }}
                                    </span>
                                </td>
                            </tr>

                            <!-- Item de Propuesta (Real o Vacía) -->
                            <tr class="hover:bg-gray-50 transition cursor-pointer"
                                onclick="window.location='{{ route('chambeador.propuestas') }}'">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                                            <i data-lucide="send" class="w-4 h-4"></i>
                                        </div>
                                        <div>
                                            <p class="text-gray-900 font-medium">Propuesta Enviada</p>
                                            @if($ultimaPropuesta)
                                                <p class="text-xs text-gray-500">
                                                    {{ $ultimaPropuesta->solicitud->titulo_problema }} -
                                                    {{ $ultimaPropuesta->solicitud->cliente->nombre_completo ?: 'Cliente' }}
                                                </p>
                                            @else
                                                <p class="text-xs text-gray-500 italic">Sin propuestas enviadas</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="text-xs text-gray-400">—</span>
                                </td>
                            </tr>

                            <!-- Item 3 (Trabajo Completado) - Se mantiene estático por ahora -->
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-purple-50 text-purple-600 rounded-lg">
                                            <i data-lucide="briefcase" class="w-4 h-4"></i>
                                        </div>
                                        <div>
                                            <p class="text-gray-900 font-medium">Trabajo Completado</p>
                                            <p class="text-xs text-gray-500">Instalación eléctrica - Ana M.</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="text-xs text-gray-400">Ayer</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>
@endsection