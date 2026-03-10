@extends('layouts.admin')

@section('title', 'Gestión de Usuarios')
@section('header-title', 'Gestión de Usuarios')

@section('header-actions')
@endsection
@section('content')
    <!-- Filters -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 flex flex-col md:flex-row gap-4 items-center justify-between">
        <div class="relative w-full md:w-96">
            <i data-lucide="search" class="absolute left-3 top-2.5 w-5 h-5 text-gray-400"></i>
            <input type="text" id="searchInput" placeholder="Buscar por nombre o correo..."
                class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm transition">
        </div>

        <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
            <select id="roleFilter"
                class="px-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-600 outline-none focus:border-blue-500 transition">
                <option value="">Todos los roles</option>
                <option value="cliente">Cliente</option>
                <option value="chambeador">Chambeador</option>
            </select>
            <select id="statusFilter"
                class="px-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-600 outline-none focus:border-blue-500 transition">
                <option value="">Todos los estados</option>
                <option value="activo">Activo</option>
                <option value="bloqueado">Bloqueado</option>
            </select>
        </div>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-semibold">Usuario</th>
                        <th scope="col" class="px-6 py-4 font-semibold">Rol</th>
                        <th scope="col" class="px-6 py-4 font-semibold">Estado</th>
                        <th scope="col" class="px-6 py-4 font-semibold">Ubicación</th>
                        <th scope="col" class="px-6 py-4 text-center font-semibold">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50 transition group">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($user->avatar)
                                        <img src="{{ $user->avatar }}" alt="{{ $user->nombre_completo }}"
                                            class="w-10 h-10 rounded-full object-cover">
                                    @else
                                        <div
                                            class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold">
                                            {{ strtoupper(substr($user->nombre_completo, 0, 2)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-bold text-gray-900">{{ $user->nombre_completo }}</div>
                                        <div class="text-xs text-gray-500">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $roleClass = match ($user->id_rol) {
                                        1 => 'bg-purple-100 text-purple-800 border-purple-200',
                                        2 => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                        default => 'bg-blue-100 text-blue-800 border-blue-200',
                                    };
                                    $roleLabel = match ($user->id_rol) {
                                        1 => 'Admin',
                                        2 => 'Chambeador',
                                        default => 'Cliente',
                                    };
                                @endphp
                                <span class="{{ $roleClass }} text-xs px-2.5 py-1 rounded-full font-bold border">
                                    {{ $roleLabel }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="text-green-600 flex items-center gap-1.5 font-medium bg-green-50 px-2 py-1 rounded-md w-fit">
                                    <div class="w-1.5 h-1.5 rounded-full bg-green-600"></div> Activo
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-500">
                                {{ $user->ubicacion_nombre ?: 'N/A' }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button class="p-1.5 hover:bg-gray-100 rounded text-gray-500 hover:text-blue-600 transition"
                                        title="Editar">
                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                    </button>
                                    <button class="p-1.5 hover:bg-gray-100 rounded text-gray-500 hover:text-red-600 transition"
                                        title="Bloquear">
                                        <i data-lucide="ban" class="w-4 h-4"></i>
                                    </button>

                                    <div class="relative group/menu">
                                        <button
                                            class="p-1.5 hover:bg-gray-100 rounded text-gray-500 hover:text-gray-800 transition">
                                            <i data-lucide="more-vertical" class="w-4 h-4"></i>
                                        </button>

                                        <div
                                            class="hidden group-hover/menu:block absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg border border-gray-100 z-50">
                                            <div class="py-1">
                                                <form action="{{ route('admin.users.delete', $user->id_usuario) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('¿Estás seguro de que deseas eliminar permanentemente a este usuario y todos sus registros (propuestas, solicitudes, mensajes)? Esta acción no se puede deshacer.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="flex w-full items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 gap-2">
                                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                        Eliminar usuario
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500 italic">
                                No se encontraron usuarios.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between bg-gray-50">
            <span class="text-sm text-gray-500">
                Mostrando <span
                    class="font-bold text-gray-800">{{ $users->firstItem() ?? 0 }}-{{ $users->lastItem() ?? 0 }}</span> de
                <span class="font-bold text-gray-800">{{ $users->total() }}</span> usuarios
            </span>
            <div class="flex gap-2">
                {{ $users->links() }}
            </div>
=======
    <!-- Users Table Container -->
    <div id="usersTableContainer" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden relative">
        <!-- Overlay de carga -->
        <div id="loadingOverlay" class="absolute inset-0 bg-white/60 backdrop-blur-sm z-10 hidden flex items-center justify-center">
            <i data-lucide="loader-2" class="w-8 h-8 text-blue-600 animate-spin"></i>
>>>>>>> Stashed changes
        </div>
        
        @include('admin.partials.users_table')
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const roleFilter = document.getElementById('roleFilter');
    const statusFilter = document.getElementById('statusFilter');
    const tableContainer = document.getElementById('usersTableContainer');
    const loadingOverlay = document.getElementById('loadingOverlay');

    let debounceTimer;

    const fetchUsers = () => {
        loadingOverlay.classList.remove('hidden');
        
        const params = new URLSearchParams({
            search: searchInput.value,
            role: roleFilter.value,
            status: statusFilter.value
        });

        fetch(`{{ route('admin.users') }}?${params.toString()}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(html => {
            // Reemplazar la tabla pero mantener el overlay
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = html;
            
            // Buscar la etiqueta table y paginación en el HTML devuelto
            const newTable = tempDiv.querySelector('.overflow-x-auto');
            const newPagination = tempDiv.querySelector('.px-6.py-4.border-t');
            
            const currentTable = tableContainer.querySelector('.overflow-x-auto');
            const currentPagination = tableContainer.querySelector('.px-6.py-4.border-t');
            
            if (newTable && currentTable) currentTable.replaceWith(newTable);
            if (newPagination && currentPagination) currentPagination.replaceWith(newPagination);
            
            lucide.createIcons();
            attachPaginationListeners();
        })
        .finally(() => {
            loadingOverlay.classList.add('hidden');
        });
    };

    // Listeners para filtros
    searchInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(fetchUsers, 400);
    });

    roleFilter.addEventListener('change', fetchUsers);
    statusFilter.addEventListener('change', fetchUsers);

    // Listener para paginación AJAX
    function attachPaginationListeners() {
        const links = document.querySelectorAll('#usersTableContainer nav a');
        links.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                loadingOverlay.classList.remove('hidden');
                
                fetch(this.href, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(response => response.text())
                .then(html => {
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = html;
                    
                    const newTable = tempDiv.querySelector('.overflow-x-auto');
                    const newPagination = tempDiv.querySelector('.px-6.py-4.border-t');
                    
                    const currentTable = tableContainer.querySelector('.overflow-x-auto');
                    const currentPagination = tableContainer.querySelector('.px-6.py-4.border-t');
                    
                    if (newTable && currentTable) currentTable.replaceWith(newTable);
                    if (newPagination && currentPagination) currentPagination.replaceWith(newPagination);
                    
                    lucide.createIcons();
                    attachPaginationListeners();
                    
                    // Hacer scroll hacia arriba al cambiar de página
                    window.scrollTo({ top: tableContainer.offsetTop - 100, behavior: 'smooth' });
                })
                .finally(() => {
                    loadingOverlay.classList.add('hidden');
                });
            });
        });
    }

    attachPaginationListeners();

    // Lógica para bloquear/desbloquear
    window.toggleBlock = function(userId, isBlocked, buttonElement) {
        let motivo = null;

        if (!isBlocked) {
            // Se está bloqueando, pedimos motivo
            motivo = prompt('Escribe el motivo del bloqueo:');
            if (motivo === null) return; // Canceló el prompt
            if (motivo.trim() === '') {
                alert('Debes escribir un motivo para bloquear al usuario.');
                return;
            }
        } else {
            // Se está desbloqueando
            if (!confirm('¿Estás seguro de desbloquear a este usuario?')) return;
        }
        
        const originalIcon = buttonElement.innerHTML;
        buttonElement.innerHTML = '<i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i>';
        buttonElement.disabled = true;
        lucide.createIcons();

        fetch(`{{ url('/admin/users') }}/${userId}/toggle-block`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ motivo: motivo })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Refrescar la tabla completa para actualizar estado y colores
                fetchUsers();
                
                // Mostrar notificación tipo toast o alert
                alert(data.message);
            } else {
                alert(data.message || 'Ocurrió un error al actualizar el usuario.');
                buttonElement.innerHTML = originalIcon;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error de conexión al servidor.');
            buttonElement.innerHTML = originalIcon;
        })
        .finally(() => {
            buttonElement.disabled = false;
        });
    };
});
</script>
@endpush