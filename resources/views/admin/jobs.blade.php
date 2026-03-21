@extends('layouts.admin')

@section('title', 'Gestión de Chambitas')
@section('header-title', 'Gestión de Chambitas')

@section('content')
    <!-- Filters -->
    <form action="{{ route('admin.jobs') }}" method="GET" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 flex flex-col md:flex-row gap-4 items-center justify-between">
        <div class="relative w-full md:w-96">
            <i data-lucide="search" class="absolute left-3 top-2.5 w-5 h-5 text-gray-400"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por título..."
                class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm">
        </div>

        <div class="flex gap-3 w-full md:w-auto">
            <select name="category" onchange="this.form.submit()"
                class="px-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-600 outline-none focus:border-blue-500">
                <option value="">Todas las categorías</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->id_categoria }}" {{ request('category') == $cat->id_categoria ? 'selected' : '' }}>
                        {{ $cat->nombre_servicio }}
                    </option>
                @endforeach
            </select>
            <select name="status" onchange="this.form.submit()"
                class="px-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-600 outline-none focus:border-blue-500">
                <option value="">Todos los estados</option>
                @foreach($estatus as $est)
                    <option value="{{ $est->id_estatus }}" {{ request('status') == $est->id_estatus ? 'selected' : '' }}>
                        {{ $est->nombre_estatus }}
                    </option>
                @endforeach
            </select>
            @if(request()->anyFilled(['search', 'category', 'status']))
                <a href="{{ route('admin.jobs') }}" class="p-2 text-gray-400 hover:text-gray-600" title="Limpiar filtros">
                    <i data-lucide="x-circle" class="w-5 h-5"></i>
                </a>
            @endif
        </div>
    </form>

    <!-- Jobs Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-semibold">Título</th>
                        <th scope="col" class="px-6 py-4 font-semibold">Cliente</th>
                        <th scope="col" class="px-6 py-4 font-semibold">Categoría</th>
                        <th scope="col" class="px-6 py-4 font-semibold">Estado</th>
                        <th scope="col" class="px-6 py-4 font-semibold">Fecha Pub.</th>
                        <th scope="col" class="px-6 py-4 text-center font-semibold">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($jobs as $job)
                        <tr class="hover:bg-gray-50 transition group">
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-900 line-clamp-1">{{ $job->titulo_problema }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-[10px] overflow-hidden">
                                        @if($job->cliente?->avatar)
                                            <img src="{{ $job->cliente->avatar }}" class="w-full h-full object-cover">
                                        @else
                                            {{ strtoupper(substr($job->cliente?->nombre_completo ?? '?', 0, 1)) }}
                                        @endif
                                    </div>
                                    <span class="truncate max-w-[120px]">{{ $job->cliente?->nombre_completo ?? 'Desconocido' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                {{ $job->categoria?->nombre_servicio ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $statusName = $job->estatus?->nombre_estatus ?? 'N/A';
                                    $badgeClass = match($job->id_estatus_solicitud) {
                                        1 => 'bg-yellow-100 text-yellow-800', // Pendiente
                                        2 => 'bg-green-100 text-green-800',   // Activa
                                        3, 7, 8 => 'bg-blue-100 text-blue-800', // En Proceso / Aceptada / En Progreso
                                        4, 9 => 'bg-gray-100 text-gray-600',   // Completada / Finalizada
                                        5 => 'bg-red-100 text-red-800',      // Cancelada
                                        6 => 'bg-purple-100 text-purple-800', // Cotizada
                                        default => 'bg-gray-100 text-gray-400'
                                    };
                                @endphp
                                <span class="{{ $badgeClass }} text-[10px] uppercase tracking-wider px-2 py-0.5 rounded-full font-black">
                                    {{ $statusName }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-xs">
                                {{ $job->fecha_creacion ? $job->fecha_creacion->diffForHumans() : 'N/A' }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('admin.jobs.show', $job->id_solicitud) }}" 
                                        class="p-1.5 hover:bg-gray-100 rounded text-gray-500 hover:text-blue-600 transition"
                                        title="Ver detalle">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>
                                    <button onclick="quickDeactivate({{ $job->id_solicitud }})" 
                                        class="p-1.5 hover:bg-gray-100 rounded text-gray-500 hover:text-red-600 transition"
                                        title="Dar de baja">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400 italic">
                                No se encontraron chambitas con los criterios de búsqueda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($jobs->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                {{ $jobs->links() }}
            </div>
        @else
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 text-xs text-gray-500 text-center">
                Mostrando {{ $jobs->count() }} resultados.
            </div>
        @endif
    </div>

    <form id="quickDeactivateForm" action="" method="POST" class="hidden">
        @csrf
    </form>

    <script>
        function quickDeactivate(id) {
            if(confirm('¿Seguro que deseas dar de baja este trabajo #' + id + '?')) {
                const form = document.getElementById('quickDeactivateForm');
                form.action = "{{ url('/admin/jobs') }}/" + id + "/deactivate";
                form.submit();
            }
        }
    </script>
@endsection