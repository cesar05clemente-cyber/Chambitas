@extends('layouts.admin')

@section('title', 'Gestión de Chambitas')
@section('header-title', 'Gestión de Chambitas')


@section('content')
    <!-- Filters -->
    <div
        class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 flex flex-col md:flex-row gap-4 items-center justify-between">
        <div class="relative w-full md:w-96">
            <i data-lucide="search" class="absolute left-3 top-2.5 w-5 h-5 text-gray-400"></i>
            <input type="text" placeholder="Buscar por título..."
                class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm">
        </div>

        <div class="flex gap-3 w-full md:w-auto">
            <select
                class="px-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-600 outline-none focus:border-blue-500">
                <option value="">Todas las categorías</option>
                <option value="plomeria">Plomería</option>
                <option value="electricidad">Electricidad</option>
                <option value="limpieza">Limpieza</option>
            </select>
            <select
                class="px-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-600 outline-none focus:border-blue-500">
                <option value="">Todos los estados</option>
                <option value="activo">Abierta</option>
                <option value="en_proceso">En Proceso</option>
                <option value="finalizado">Finalizada</option>
            </select>
        </div>
    </div>

    <!-- Jobs Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-semibold">Título</th>
                        <th scope="col" class="px-6 py-4 font-semibold">Cliente</th>
                        <th scope="col" class="px-6 py-4 font-semibold">Categoría</th>
                        <th scope="col" class="px-6 py-4 font-semibold">Presupuesto</th>
                        <th scope="col" class="px-6 py-4 font-semibold">Estado</th>
                        <th scope="col" class="px-6 py-4 font-semibold">Fecha Pub.</th>
                        <th scope="col" class="px-6 py-4 text-center font-semibold">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <!-- Job Row 1 -->
                    <tr class="hover:bg-gray-50 transition group">
                        <td class="px-6 py-4 font-medium text-gray-900">
                            Reparación de fuga en baño
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-[10px]">
                                    JP</div>
                                Juan Pérez
                            </div>
                        </td>
                        <td class="px-6 py-4">Plomería</td>
                        <td class="px-6 py-4 font-bold text-gray-800">$500 - $800</td>
                        <td class="px-6 py-4">
                            <span
                                class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-bold">Abierta</span>
                        </td>
                        <td class="px-6 py-4 text-gray-500">Hace 2 horas</td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button class="p-1.5 hover:bg-gray-100 rounded text-gray-500 hover:text-blue-600 transition"
                                    title="Ver detalle">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </button>
                                <button class="p-1.5 hover:bg-gray-100 rounded text-gray-500 hover:text-red-600 transition"
                                    title="Dar de baja">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Job Row 2 -->
                    <tr class="hover:bg-gray-50 transition group">
                        <td class="px-6 py-4 font-medium text-gray-900">
                            Instalación de ventilador de techo
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-6 h-6 rounded-full bg-purple-100 flex items-center justify-center text-purple-700 font-bold text-[10px]">
                                    AM</div>
                                Ana Martínez
                            </div>
                        </td>
                        <td class="px-6 py-4">Electricidad</td>
                        <td class="px-6 py-4 font-bold text-gray-800">$350</td>
                        <td class="px-6 py-4">
                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full font-bold">En
                                Proceso</span>
                        </td>
                        <td class="px-6 py-4 text-gray-500">Ayer</td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button class="p-1.5 hover:bg-gray-100 rounded text-gray-500 hover:text-blue-600 transition"
                                    title="Ver detalle">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </button>
                                <button class="p-1.5 hover:bg-gray-100 rounded text-gray-500 hover:text-red-600 transition"
                                    title="Dar de baja">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Job Row 3 -->
                    <tr class="hover:bg-gray-50 transition group">
                        <td class="px-6 py-4 font-medium text-gray-900">
                            Limpieza profunda de departamento
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-6 h-6 rounded-full bg-gray-100 flex items-center justify-center text-gray-700 font-bold text-[10px]">
                                    LR</div>
                                Luis Rodríguez
                            </div>
                        </td>
                        <td class="px-6 py-4">Limpieza</td>
                        <td class="px-6 py-4 font-bold text-gray-800">$1,200</td>
                        <td class="px-6 py-4">
                            <span
                                class="bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded-full font-bold">Finalizada</span>
                        </td>
                        <td class="px-6 py-4 text-gray-500">Hace 3 días</td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button class="p-1.5 hover:bg-gray-100 rounded text-gray-500 hover:text-blue-600 transition"
                                    title="Ver detalle">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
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
                <span class="font-bold text-gray-800">89</span> chambitas</span>
            <div class="flex gap-2">
                <button class="px-3 py-1 text-sm border border-gray-300 rounded hover:bg-white disabled:opacity-50"
                    disabled>Anterior</button>
                <button class="px-3 py-1 text-sm border border-gray-300 rounded hover:bg-white">Siguiente</button>
            </div>
        </div>
    </div>
@endsection