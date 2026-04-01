<div class="overflow-x-auto">
    <table class="w-full text-sm text-left text-gray-600">
        <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
            <tr>
                <th scope="col" class="px-6 py-4 font-semibold">Usuario</th>
                <th scope="col" class="px-6 py-4 font-semibold">Rol</th>
                <th scope="col" class="px-6 py-4 font-semibold">Estado</th>
                <th scope="col" class="px-6 py-4 font-semibold hidden md:table-cell">Ubicación</th>
                <th scope="col" class="px-6 py-4 text-center font-semibold">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($usuarios as $user)
                <tr class="hover:bg-gray-50 transition group">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            @if($user->avatar)
                                <img src="{{ $user->avatar }}" class="w-10 h-10 rounded-full object-cover">
                            @else
                                @php
                                    $nombres = explode(' ', $user->nombre_completo);
                                    $iniciales = strtoupper(substr($nombres[0] ?? 'U', 0, 1) . substr($nombres[1] ?? '', 0, 1));
                                    $bgColor = $user->id_rol == 2 ? 'bg-yellow-100 text-yellow-700' : 'bg-blue-100 text-blue-700';
                                @endphp
                                <div class="w-10 h-10 rounded-full {{ $bgColor }} flex items-center justify-center font-bold">
                                    {{ $iniciales }}
                                </div>
                            @endif
                            <div>
                                <div class="font-bold text-gray-900">{{ $user->nombre_completo ?: 'Sin Nombre' }}</div>
                                <div class="text-xs text-gray-500">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        @if($user->id_rol == 2)
                            <span class="bg-yellow-100 text-yellow-800 text-xs px-2.5 py-1 rounded-full font-bold border border-yellow-200">Chambeador</span>
                        @elseif($user->id_rol == 3)
                            <span class="bg-blue-100 text-blue-800 text-xs px-2.5 py-1 rounded-full font-bold border border-blue-200">Cliente</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if(!$user->is_blocked)
                            <span class="text-green-600 flex items-center gap-1.5 font-medium bg-green-50 px-2 py-1 rounded-md w-fit">
                                <div class="w-1.5 h-1.5 rounded-full bg-green-600"></div> Activo
                            </span>
                        @else
                            <span class="text-red-600 flex items-center gap-1.5 font-medium bg-red-50 px-2 py-1 rounded-md w-fit">
                                <div class="w-1.5 h-1.5 rounded-full bg-red-600"></div> Bloqueado
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-gray-500 hidden md:table-cell">
                        {{ $user->ubicacion_nombre ?: 'Sin ubicación' }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-center gap-2 opacity-100 md:opacity-0 md:group-hover:opacity-100 transition-opacity">
                            <!-- Botón Editar eliminado por requerimiento -->
                            <button data-action="toggle-block"
                                    data-id="{{ $user->id_usuario }}"
                                    data-blocked="{{ $user->is_blocked ? 'true' : 'false' }}"
                                    data-name="{{ htmlspecialchars($user->nombre_completo, ENT_QUOTES, 'UTF-8') }}"
                                    data-role="{{ $user->id_rol }}"
                                    class="p-1.5 hover:bg-gray-100 rounded text-gray-500 {{ $user->is_blocked ? 'hover:text-green-600' : 'hover:text-red-600' }} transition"
                                    title="{{ $user->is_blocked ? 'Desbloquear' : 'Bloquear' }}">
                                <i data-lucide="{{ $user->is_blocked ? 'unlock' : 'ban' }}" class="w-4 h-4"></i>
                            </button>

                            @if(!$user->is_blocked)
                            <button data-action="send-warning"
                                    data-id="{{ $user->id_usuario }}"
                                    data-name="{{ htmlspecialchars($user->nombre_completo, ENT_QUOTES, 'UTF-8') }}"
                                    data-strikes="{{ $user->strikesCount() }}"
                                    data-role="{{ $user->id_rol }}"
                                    class="p-1.5 hover:bg-yellow-50 rounded text-yellow-500 hover:text-yellow-600 transition"
                                    title="Enviar Advertencia ({{ $user->strikesCount() }}/3 strikes)">
                                <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                            </button>
                            @endif
                            <!-- Botón Opciones eliminado por requerimiento -->
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                        <i data-lucide="users" class="w-12 h-12 text-gray-300 mx-auto mb-3"></i>
                        <p class="text-lg font-medium">No se encontraron usuarios</p>
                        <p class="text-sm">Intenta ajustar tu búsqueda o filtros.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
    {{ $usuarios->links() }}
</div>
