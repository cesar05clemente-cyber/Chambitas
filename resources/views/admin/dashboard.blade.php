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
    <!-- Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
        <!-- Metric Card 1 -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center gap-4">
            <div class="p-3 rounded-full bg-blue-100">
                <i data-lucide="dollar-sign" class="w-6 h-6 text-blue-600"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Ganancias Totales</p>
                <p class="text-2xl font-bold text-gray-900">$12,450.50</p>
            </div>
        </div>
        <!-- Metric Card 2 -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center gap-4">
            <div class="p-3 rounded-full bg-green-100">
                <i data-lucide="briefcase" class="w-6 h-6 text-green-600"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Trabajos Completados</p>
                <p class="text-2xl font-bold text-gray-900">1,245</p>
            </div>
        </div>
        <!-- Metric Card 3 -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center gap-4">
            <div class="p-3 rounded-full bg-yellow-100">
                <i data-lucide="users" class="w-6 h-6 text-yellow-600"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Usuarios Activos</p>
                <p class="text-2xl font-bold text-gray-900">890</p>
            </div>
        </div>
        <!-- Metric Card 4 -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center gap-4">
            <div class="p-3 rounded-full bg-red-100">
                <i data-lucide="clock" class="w-6 h-6 text-red-600"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Verificaciones Pendientes</p>
                <p class="text-2xl font-bold text-gray-900">3</p>
            </div>
        </div>
    </div>

    <!-- Recent Activity Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-lg font-bold text-gray-800">Actividad Reciente</h3>
            <a href="#" class="text-blue-600 hover:text-blue-700 font-medium text-sm">Ver todo</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th scope="col" class="px-6 py-3">Actividad</th>
                        <th scope="col" class="px-6 py-3">Usuario</th>
                        <th scope="col" class="px-6 py-3">Fecha</th>
                        <th scope="col" class="px-6 py-3 text-center">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <!-- Activity Row 1 -->
                    <tr>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="p-2 rounded-full bg-blue-100">
                                    <i data-lucide="briefcase" class="w-4 h-4 text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Nuevo trabajo publicado</p>
                                    <p class="text-xs text-gray-500">Plomero para fuga en baño</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-[10px]">
                                    JP</div>
                                Juan Pérez
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-500">Hace 2 horas</td>
                        <td class="px-6 py-4 text-center">
                            <span
                                class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-bold">Completado</span>
                        </td>
                    </tr>
                    <!-- Activity Row 2 -->
                    <tr>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="p-2 rounded-full bg-yellow-100">
                                    <i data-lucide="user-check" class="w-4 h-4 text-yellow-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Usuario verificado</p>
                                    <p class="text-xs text-gray-500">María García (Chambeador)</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-6 h-6 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-700 font-bold text-[10px]">
                                    MG</div>
                                María García
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-500">Ayer</td>
                        <td class="px-6 py-4 text-center">
                            <span
                                class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-bold">Aprobado</span>
                        </td>
                    </tr>
                    <!-- Activity Row 3 -->
                    <tr>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="p-2 rounded-full bg-red-100">
                                    <i data-lucide="user-x" class="w-4 h-4 text-red-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Solicitud de verificación rechazada</p>
                                    <p class="text-xs text-gray-500">Carlos Ruiz (Cliente)</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-6 h-6 rounded-full bg-gray-100 flex items-center justify-center text-gray-700 font-bold text-[10px]">
                                    CR</div>
                                Carlos Ruiz
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-500">Hace 3 días</td>
                        <td class="px-6 py-4 text-center">
                            <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full font-bold">Rechazado</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection