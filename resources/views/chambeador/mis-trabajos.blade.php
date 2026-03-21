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
<div class="max-w-7xl mx-auto space-y-10">

    {{-- Sección 1: Trabajos en Curso --}}
    <section class="space-y-4">
        <div class="flex items-center gap-2 pb-2 border-b border-gray-100">
            <i data-lucide="play-circle" class="w-5 h-5 text-blue-600"></i>
            <h2 class="text-xl font-bold text-gray-800">Trabajos en Curso</h2>
        </div>

        @if($trabajosEnCurso->isEmpty())
            <div class="bg-gray-50 border-2 border-dashed border-gray-200 rounded-2xl p-10 text-center">
                <p class="text-gray-500 font-medium">No tienes trabajos activos en este momento.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($trabajosEnCurso as $trabajo)
                    @php
                        $canal = $trabajo->canal;
                    @endphp
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition flex flex-col">
                        <div class="p-5 flex-1">
                            <div class="flex justify-between items-start mb-4">
                                <span class="status-badge-{{ $trabajo->id_estatus_solicitud }} px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider">
                                    {{ $trabajo->id_estatus_solicitud == 2 ? 'Por Iniciar' : 'En Proceso' }}
                                </span>
                                <span class="text-gray-400 text-[10px]">
                                    {{ $trabajo->fecha_creacion->diffForHumans() }}
                                </span>
                            </div>

                            <h3 class="font-bold text-gray-900 mb-1">{{ $trabajo->titulo_problema }}</h3>
                            <p class="text-xs text-gray-500 mb-4 line-clamp-2">{{ $trabajo->descripcion_detallada }}</p>

                            <div class="space-y-2">
                                <div class="flex items-center gap-2 text-xs text-gray-600">
                                    <i data-lucide="user" class="w-3.5 h-3.5"></i>
                                    <span>Cliente: <strong>{{ $trabajo->cliente->nombre_completo }}</strong></span>
                                </div>
                                <div class="flex items-center gap-2 text-xs text-gray-600">
                                    <i data-lucide="tag" class="w-3.5 h-3.5"></i>
                                    <span>Categoría: {{ $trabajo->categoria->nombre_servicio ?? 'General' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="p-4 bg-gray-50 border-t border-gray-100">
                            @if(isset($trabajo->canal_unificado))
                                <a href="{{ route('chambeador.chat.show', ['idCanal' => $trabajo->canal_unificado->id_canal, 'from' => 'mis-trabajos', 'scroll_to_sid' => $trabajo->id_solicitud]) }}" 
                                   class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center py-2 rounded-xl text-xs font-bold transition">
                                    Ir al Chat / Gestionar
                                </a>
                            @else
                                <button class="w-full bg-gray-300 text-white py-2 rounded-xl text-xs font-bold cursor-not-allowed" disabled>
                                    Chat no disponible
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
        <div class="flex items-center gap-2 pb-2 border-b border-gray-100">
            <i data-lucide="send" class="w-5 h-5 text-green-600"></i>
            <h2 class="text-xl font-bold text-gray-800">Propuestas Enviadas</h2>
        </div>

        @if($propuestasEnviadas->isEmpty())
            <div class="bg-gray-50 border-2 border-dashed border-gray-200 rounded-2xl p-10 text-center">
                <p class="text-gray-500 font-medium">Aún no has enviado ninguna propuesta.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($propuestasEnviadas as $propuesta)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition flex flex-col">
                        <div class="p-5 flex-1">
                            <div class="flex justify-between items-start mb-4">
                                @if($propuesta->id_estatus_propuesta == 1)
                                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider">Pendiente</span>
                                @elseif($propuesta->id_estatus_propuesta == 2)
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider">Aceptada</span>
                                @elseif($propuesta->id_estatus_propuesta == 3)
                                    <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider">Rechazada</span>
                                @else
                                    <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider">Desconocida</span>
                                @endif
                                <span class="text-gray-600 text-[12px] font-bold">
                                    ${{ number_format($propuesta->monto_presupuestado, 2) }}
                                </span>
                            </div>

                            <h3 class="font-bold text-gray-900 mb-1 line-clamp-1">{{ $propuesta->solicitud->titulo_problema ?? 'Solicitud Eliminada' }}</h3>
                            <p class="text-xs text-gray-500 mb-4">{!! nl2br(e($propuesta->comentario_propuesta)) !!}</p>

                            <div class="space-y-2">
                                <div class="flex items-center gap-2 text-xs text-gray-600">
                                    <i data-lucide="user" class="w-3.5 h-3.5"></i>
                                    <span>Cliente: <strong>{{ $propuesta->solicitud->cliente->nombre_completo ?? 'Desconocido' }}</strong></span>
                                </div>
                                <div class="flex items-center gap-2 text-xs text-gray-600">
                                    <i data-lucide="tag" class="w-3.5 h-3.5"></i>
                                    <span>Categoría: {{ $propuesta->solicitud->categoria->nombre_servicio ?? 'General' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="p-4 bg-gray-50 border-t border-gray-100 flex gap-2">
                            @if(isset($propuesta->solicitud))
                                <a href="{{ route('chambeador.servicio.detalle', $propuesta->solicitud->id_solicitud) }}" 
                                   class="flex-1 bg-blue-50 hover:bg-blue-100 text-blue-700 text-center py-2 rounded-xl text-xs font-bold transition">
                                    Detalles
                                </a>
                                @if(isset($propuesta->canal_unificado))
                                    <a href="{{ route('chambeador.chat.show', ['idCanal' => $propuesta->canal_unificado->id_canal, 'from' => 'mis-trabajos', 'scroll_to_sid' => $propuesta->id_solicitud]) }}" 
                                       class="flex-1 bg-green-600 hover:bg-green-700 text-white text-center py-2 rounded-xl text-xs font-bold transition">
                                        Chat
                                    </a>
                                @endif
                            @else
                                <button class="w-full bg-gray-200 text-gray-500 py-2 rounded-xl text-xs font-bold cursor-not-allowed" disabled>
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
        <div class="flex items-center gap-2 pb-2 border-b border-gray-100">
            <i data-lucide="history" class="w-5 h-5 text-purple-600"></i>
            <h2 class="text-xl font-bold text-gray-800">Historial de Chambas</h2>
        </div>

        @if($historialUnificado->isEmpty())
            <div class="bg-gray-50 rounded-2xl p-8 text-center">
                <p class="text-gray-400 text-sm italic">Aún no tienes historial para mostrar.</p>
            </div>
        @else
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-500 font-bold text-[10px] uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-4">Descripción del Trabajo</th>
                                <th class="px-6 py-4">Cliente</th>
                                <th class="px-6 py-4 text-center">Estatus</th>
                                <th class="px-6 py-4 text-right">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($historialUnificado as $item)
                                @if($item->tipo_historico === 'trabajo')
                                    {{-- Trabajos Completados/Finalizados --}}
                                    <tr class="hover:bg-gray-50/50 transition">
                                        <td class="px-6 py-4">
                                            <p class="font-bold text-gray-900 leading-tight">{{ $item->titulo_problema }}</p>
                                            <p class="text-[10px] text-gray-500">{{ $item->categoria->nombre_servicio ?? 'General' }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-gray-700 font-medium">{{ $item->cliente->nombre_completo }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="status-badge-{{ $item->id_estatus_solicitud }} px-2.5 py-1 rounded-full text-[9px] font-black uppercase">
                                                {{ $item->id_estatus_solicitud == 4 ? 'Completado' : 'Finalizado' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            @if(isset($item->canal_unificado))
                                                <a href="{{ route('chambeador.chat.show', ['idCanal' => $item->canal_unificado->id_canal, 'from' => 'mis-trabajos', 'scroll_to_sid' => $item->id_solicitud]) }}" 
                                                   class="text-blue-600 hover:text-blue-800 font-bold text-xs inline-flex items-center gap-1">
                                                    Ver Chat <i data-lucide="chevron-right" class="w-3 h-3"></i>
                                                </a>
                                            @else
                                                <span class="text-gray-300 text-xs">Sin chat</span>
                                            @endif
                                        </td>
                                    </tr>
                                @else
                                    {{-- Ofertas/Propuestas Rechazadas --}}
                                    @php
                                        // $item aquí es una PropuestaCotizacion
                                        $canalRechazada = \App\Models\CanalChat::encontrarOCrear($item->solicitud->id_cliente_usuario, $item->id_tecnico_usuario);
                                    @endphp
                                    <tr class="hover:bg-gray-50/50 transition bg-red-50/30">
                                        <td class="px-6 py-4">
                                            <p class="font-bold text-gray-900 leading-tight opacity-75">{{ $item->solicitud->titulo_problema ?? 'Solicitud Eliminada' }}</p>
                                            <p class="text-[10px] text-gray-500">{{ $item->solicitud->categoria->nombre_servicio ?? 'General' }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-gray-700 font-medium opacity-75">{{ $item->solicitud->cliente->nombre_completo ?? 'Desconocido' }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="bg-red-100 text-red-700 px-2.5 py-1 rounded-full text-[9px] font-black uppercase">
                                                Rechazado
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            @if(isset($item->canal_unificado))
                                                <a href="{{ route('chambeador.chat.show', ['idCanal' => $item->canal_unificado->id_canal, 'from' => 'mis-trabajos', 'scroll_to_sid' => $item->id_solicitud]) }}" 
                                                   class="text-blue-600 hover:text-blue-800 font-bold text-xs inline-flex items-center gap-1">
                                                    Ver Chat <i data-lucide="chevron-right" class="w-3 h-3"></i>
                                                </a>
                                            @else
                                                <span class="text-gray-300 text-xs">Sin chat</span>
                                            @endif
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
@endsection


