@extends('layouts.chambeador')

@section('title', 'Dashboard')

@section('header-title', '¡Hola, María! 👋')

@section('content')
    <div class="max-w-7xl mx-auto space-y-6">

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
                            <!-- Item 1 -->
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                                            <i data-lucide="send" class="w-4 h-4"></i>
                                        </div>
                                        <div>
                                            <p class="text-gray-900 font-medium">Propuesta Enviada</p>
                                            <p class="text-xs text-gray-500">Reparación de fuga en baño - Juan
                                                Pérez</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="text-xs text-gray-400">Hace 2 horas</span>
                                </td>
                            </tr>
                            <!-- Item 2 -->
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-green-50 text-green-600 rounded-lg">
                                            <i data-lucide="message-circle" class="w-4 h-4"></i>
                                        </div>
                                        <div>
                                            <p class="text-gray-900 font-medium">Nuevo Mensaje</p>
                                            <p class="text-xs text-gray-500">Cliente Roberto: "¿Puedes venir
                                                mañana?"</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="text-xs text-gray-400">Hace 5 horas</span>
                                </td>
                            </tr>
                            <!-- Item 3 -->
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