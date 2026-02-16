@extends('layouts.admin')

@section('title', 'Gestión de Usuarios')
@section('header-title', 'Gestión de Usuarios')

@section('header-actions')
    <button
        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-bold flex items-center gap-2 transition">
        <i data-lucide="user-plus" class="w-4 h-4"></i>
        <span class="hidden md:inline">Nuevo Usuario</span>
    </button>
@endsection

@section('content')
    <!-- Filters -->
    <div
        class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 flex flex-col md:flex-row gap-4 items-center justify-between">
        <div class="relative w-full md:w-96">
            <i data-lucide="search" class="absolute left-3 top-2.5 w-5 h-5 text-gray-400"></i>
            <input type="text" placeholder="Buscar por nombre o correo..."
                class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm">
        </div>

        <div class="flex gap-3 w-full md:w-auto">
            <select
                class="px-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-600 outline-none focus:border-blue-500">
                <option value="">Todos los roles</option>
                <option value="cliente">Cliente</option>
                <option value="chambeador">Chambeador</option>
            </select>
            <select
                class="px-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-600 outline-none focus:border-blue-500">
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
                    <!-- User Row 1 -->
                    <tr class="hover:bg-gray-50 transition group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold">
                                    JP
                                </div>
                                <div>
                                    <div class="font-bold text-gray-900">Juan Pérez</div>
                                    <div class="text-xs text-gray-500">juan.perez@email.com</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span
                                class="bg-blue-100 text-blue-800 text-xs px-2.5 py-1 rounded-full font-bold border border-blue-200">Cliente</span>
                        </td>
                        <td class="px-6 py-4">
                            <span
                                class="text-green-600 flex items-center gap-1.5 font-medium bg-green-50 px-2 py-1 rounded-md w-fit">
                                <div class="w-1.5 h-1.5 rounded-full bg-green-600"></div> Activo
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-500">
                            CDMX, México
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
                                <button class="p-1.5 hover:bg-gray-100 rounded text-gray-500 hover:text-gray-800 transition"
                                    title="Más opciones">
                                    <i data-lucide="more-vertical" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- User Row 2 -->
                    <tr class="hover:bg-gray-50 transition group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-700 font-bold">
                                    MG
                                </div>
                                <div>
                                    <div class="font-bold text-gray-900">María García</div>
                                    <div class="text-xs text-gray-500">maria.garcia@email.com</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span
                                class="bg-yellow-100 text-yellow-800 text-xs px-2.5 py-1 rounded-full font-bold border border-yellow-200">Chambeador</span>
                        </td>
                        <td class="px-6 py-4">
                            <span
                                class="text-green-600 flex items-center gap-1.5 font-medium bg-green-50 px-2 py-1 rounded-md w-fit">
                                <div class="w-1.5 h-1.5 rounded-full bg-green-600"></div> Activo
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-500">
                            Guadalajara, Jalisco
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
                                <button class="p-1.5 hover:bg-gray-100 rounded text-gray-500 hover:text-gray-800 transition"
                                    title="Más opciones">
                                    <i data-lucide="more-vertical" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- User Row 3 -->
                    <tr class="hover:bg-gray-50 transition group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 font-bold">
                                    CR
                                </div>
                                <div>
                                    <div class="font-bold text-gray-900">Carlos Ruiz</div>
                                    <div class="text-xs text-gray-500">carlos.ruiz@email.com</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span
                                class="bg-blue-100 text-blue-800 text-xs px-2.5 py-1 rounded-full font-bold border border-blue-200">Cliente</span>
                        </td>
                        <td class="px-6 py-4">
                            <span
                                class="text-red-600 flex items-center gap-1.5 font-medium bg-red-50 px-2 py-1 rounded-md w-fit">
                                <div class="w-1.5 h-1.5 rounded-full bg-red-600"></div> Bloqueado
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-500">
                            Monterrey, Nuevo León
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button class="p-1.5 hover:bg-gray-100 rounded text-gray-500 hover:text-blue-600 transition"
                                    title="Editar">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </button>
                                <button
                                    class="p-1.5 hover:bg-gray-100 rounded text-gray-500 hover:text-green-600 transition"
                                    title="Desbloquear">
                                    <i data-lucide="unlock" class="w-4 h-4"></i>
                                </button>
                                <button class="p-1.5 hover:bg-gray-100 rounded text-gray-500 hover:text-gray-800 transition"
                                    title="Más opciones">
                                    <i data-lucide="more-vertical" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between bg-gray-50">
            <span class="text-sm text-gray-500">Mostrando <span class="font-bold text-gray-800">1-10</span> de
                <span class="font-bold text-gray-800">1,245</span> usuarios</span>
            <div class="flex gap-2">
                <button class="px-3 py-1 text-sm border border-gray-300 rounded hover:bg-white disabled:opacity-50"
                    disabled>Anterior</button>
                <button class="px-3 py-1 text-sm border border-gray-300 rounded hover:bg-white">Siguiente</button>
            </div>
        </div>
    </div>
@endsection