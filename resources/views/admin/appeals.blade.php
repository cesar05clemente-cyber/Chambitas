@extends('layouts.admin')

@section('title', 'Apelaciones de Usuarios')
@section('header-title', 'Apelaciones Pendientes')

@section('content')
<!-- Muestra mensajes de exito si existen -->
@if (session('success'))
    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
        <strong class="font-bold">¡Éxito!</strong>
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
@endif

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[800px]">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100 text-gray-500 text-sm">
                    <th class="p-4 font-semibold uppercase tracking-wider">Usuario</th>
                    <th class="p-4 font-semibold uppercase tracking-wider">Motivo de Bloqueo</th>
                    <th class="p-4 font-semibold uppercase tracking-wider">Fecha</th>
                    <th class="p-4 font-semibold uppercase tracking-wider text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($appeals as $appeal)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center overflow-hidden shrink-0">
                                @if($appeal->usuario && $appeal->usuario->avatar)
                                    <img src="{{ asset('storage/' . $appeal->usuario->avatar) }}" alt="Avatar" class="w-full h-full object-cover">
                                @else
                                    <i data-lucide="user" class="text-slate-400 w-5 h-5"></i>
                                @endif
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">{{ $appeal->usuario->nombre_completo ?? 'Desconocido' }}</p>
                                <p class="text-xs text-gray-500">{{ $appeal->usuario->email ?? '' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="p-4">
                        <p class="text-sm font-semibold text-red-600">{{ $appeal->categoria_bloqueo }}</p>
                        <p class="text-xs text-gray-600 mt-1 line-clamp-2" title="{{ $appeal->motivo_detallado }}">{{ $appeal->motivo_detallado }}</p>
                    </td>
                    <td class="p-4 text-sm text-gray-600">
                        {{ $appeal->created_at ? $appeal->created_at->format('d/m/Y H:i') : 'N/A' }}
                    </td>
                    <td class="p-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <form action="{{ route('admin.appeals.approve', $appeal->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-green-100 text-green-700 hover:bg-green-200 p-2 rounded-lg transition-colors flex items-center justify-center" title="Aprobar Apelación y Desbloquear">
                                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.appeals.reject', $appeal->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Estás seguro de rechazar la apelación? El bloqueo del usuario será permanente.');">
                                @csrf
                                <button type="submit" class="bg-red-100 text-red-700 hover:bg-red-200 p-2 rounded-lg transition-colors flex items-center justify-center" title="Rechazar Apelación">
                                    <i data-lucide="x-circle" class="w-5 h-5"></i>
                                </button>
                            </form>
                            <!-- Abrir chat de la apelación -->
                            <button onclick="alert('Esta es una vista previa simulada. El chat de apelación puede ser integrado aquí en el futuro usando un modal para el ID de bloqueo: {{ $appeal->id }}.')" class="bg-blue-100 text-blue-700 hover:bg-blue-200 p-2 rounded-lg transition-colors flex items-center justify-center" title="Ver conversacion de apelación">
                                <i data-lucide="message-square" class="w-5 h-5"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-12 text-center text-gray-500">
                        <i data-lucide="inbox" class="w-16 h-16 mx-auto mb-4 text-gray-300"></i>
                        <p class="text-lg font-medium text-gray-600">Sin apelaciones pendientes</p>
                        <p class="text-sm text-gray-400 mt-1">Todas las cuentas bloqueadas han sido atendidas.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <!-- Pagination -->
    @if(method_exists($appeals, 'hasPages') && $appeals->hasPages())
    <div class="p-4 border-t border-gray-100">
        {{ $appeals->links() }}
    </div>
    @endif
</div>
@endsection
