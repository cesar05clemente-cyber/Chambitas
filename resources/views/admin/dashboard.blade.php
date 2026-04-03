@extends('layouts.admin')

@section('header-title', 'Dashboard')

@section('header-actions')
    <div class="flex items-center gap-4">
        <button class="p-2 text-gray-500 hover:bg-gray-100 rounded-full">
            <i data-lucide="bell" class="w-6 h-6"></i>
        </button>
        <div class="h-8 w-px bg-gray-200 hidden md:block"></div>
        <div class="flex items-center gap-2 hidden md:flex">
            <span class="text-sm font-medium text-gray-600">Admin</span>
            <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center">
                <i data-lucide="user" class="w-4 h-4 text-gray-500"></i>
            </div>
        </div>
    </div>
@endsection

@section('content')

    {{-- Alertas rápidas --}}
    @if($verificacionesPendientes > 0 || $reportesPendientes > 0)
        <div class="flex flex-wrap gap-3 mb-6">
            @if($verificacionesPendientes > 0)
                <a href="{{ route('admin.verifications') }}"
                    class="flex items-center gap-2 bg-yellow-50 border border-yellow-200 text-yellow-800 text-sm font-bold px-4 py-2 rounded-xl hover:bg-yellow-100 transition">
                    <i data-lucide="shield-alert" class="w-4 h-4"></i>
                    {{ $verificacionesPendientes }} verificación(es) pendiente(s)
                </a>
            @endif
            @if($reportesPendientes > 0)
                <a href="{{ route('admin.reportes') }}"
                    class="flex items-center gap-2 bg-red-50 border border-red-200 text-red-800 text-sm font-bold px-4 py-2 rounded-xl hover:bg-red-100 transition">
                    <i data-lucide="flag" class="w-4 h-4"></i>
                    {{ $reportesPendientes }} reporte(s) sin resolver
                </a>
            @endif
        </div>
    @endif

    {{-- Métricas principales --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center gap-4">
            <div class="p-3 rounded-full bg-blue-100">
                <i data-lucide="users" class="w-6 h-6 text-blue-600"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Usuarios Totales</p>
                <p class="text-2xl font-bold text-gray-900">{{ number_format($totalUsuarios) }}</p>
                <p class="text-xs text-gray-400 mt-0.5">
                    {{ $totalClientes }} clientes · {{ $totalChambeadores }} chambeadores
                </p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center gap-4">
            <div class="p-3 rounded-full bg-green-100">
                <i data-lucide="briefcase" class="w-6 h-6 text-green-600"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Trabajos Completados</p>
                <p class="text-2xl font-bold text-gray-900">{{ number_format($trabajosCompletados) }}</p>
                <p class="text-xs text-gray-400 mt-0.5">{{ $trabajosActivos }} activos · {{ $trabajosPendientes }} pendientes</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center gap-4">
            <div class="p-3 rounded-full bg-yellow-100">
                <i data-lucide="shield-check" class="w-6 h-6 text-yellow-600"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Verificaciones Pendientes</p>
                <p class="text-2xl font-bold text-gray-900">{{ $verificacionesPendientes }}</p>
                <a href="{{ route('admin.verifications') }}" class="text-xs text-yellow-600 font-bold hover:underline mt-0.5 block">
                    Revisar →
                </a>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center gap-4">
            <div class="p-3 rounded-full bg-red-100">
                <i data-lucide="flag" class="w-6 h-6 text-red-600"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Reportes Pendientes</p>
                <p class="text-2xl font-bold text-gray-900">{{ $reportesPendientes }}</p>
                <a href="{{ route('admin.reportes') }}" class="text-xs text-red-600 font-bold hover:underline mt-0.5 block">
                    Ver reportes →
                </a>
            </div>
        </div>

    </div>

    {{-- Segunda fila de métricas --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center gap-4">
            <div class="p-3 rounded-full bg-purple-100">
                <i data-lucide="star" class="w-6 h-6 text-purple-600"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Reseñas Totales</p>
                <p class="text-2xl font-bold text-gray-900">{{ number_format($totalResenas) }}</p>
                <p class="text-xs text-gray-400 mt-0.5">Calificaciones en la plataforma</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center gap-4">
            <div class="p-3 rounded-full bg-orange-100">
                <i data-lucide="user-x" class="w-6 h-6 text-orange-600"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Usuarios Bloqueados</p>
                <p class="text-2xl font-bold text-gray-900">{{ $usuariosBloqueados }}</p>
                <a href="{{ route('admin.users', ['status' => 'bloqueado']) }}" class="text-xs text-orange-600 font-bold hover:underline mt-0.5 block">
                    Ver usuarios →
                </a>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center gap-4">
            <div class="p-3 rounded-full bg-teal-100">
                <i data-lucide="hammer" class="w-6 h-6 text-teal-600"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Chambeadores Activos</p>
                <p class="text-2xl font-bold text-gray-900">{{ $totalChambeadores }}</p>
                <a href="{{ route('admin.users', ['role' => 'chambeador']) }}" class="text-xs text-teal-600 font-bold hover:underline mt-0.5 block">
                    Ver chambeadores →
                </a>
            </div>
        </div>

    </div>

    {{-- Actividad Reciente --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-lg font-bold text-gray-800">Actividad Reciente</h3>
            <a href="{{ route('admin.jobs') }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm">Ver trabajos →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-3">Actividad</th>
                        <th class="px-6 py-3">Detalle</th>
                        <th class="px-6 py-3">Tiempo</th>
                        <th class="px-6 py-3 text-center">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($actividadReciente as $actividad)
                        @php
                            $iconColors = [
                                'blue'   => 'bg-blue-100 text-blue-600',
                                'yellow' => 'bg-yellow-100 text-yellow-600',
                                'purple' => 'bg-purple-100 text-purple-600',
                                'green'  => 'bg-green-100 text-green-600',
                                'red'    => 'bg-red-100 text-red-600',
                            ];
                            $badgeColors = [
                                'green'  => 'bg-green-100 text-green-800',
                                'yellow' => 'bg-yellow-100 text-yellow-800',
                                'red'    => 'bg-red-100 text-red-800',
                                'blue'   => 'bg-blue-100 text-blue-800',
                            ];
                            $iconClass  = $iconColors[$actividad['color']] ?? 'bg-gray-100 text-gray-600';
                            $badgeClass = $badgeColors[$actividad['badge']] ?? 'bg-gray-100 text-gray-800';
                        @endphp
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 rounded-full {{ $iconClass }}">
                                        <i data-lucide="{{ $actividad['icono'] }}" class="w-4 h-4"></i>
                                    </div>
                                    <p class="font-medium text-gray-900">{{ $actividad['titulo'] }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-xs max-w-xs truncate">
                                {{ $actividad['detalle'] }}
                            </td>
                            <td class="px-6 py-4 text-gray-400 text-xs">
                                {{ \Carbon\Carbon::parse($actividad['tiempo'])->diffForHumans() }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-xs px-2 py-1 rounded-full font-bold {{ $badgeClass }}">
                                    {{ $actividad['estado'] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-gray-400 italic text-sm">
                                No hay actividad reciente registrada.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection