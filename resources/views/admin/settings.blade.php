@extends('layouts.admin')

@section('title', 'Configuración')
@section('header-title', 'Configuración de la Plataforma')


@section('content')
    <div class="max-w-4xl mx-auto space-y-6">

        <!-- General Settings Card -->
        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                <div class="p-3 bg-blue-50 text-blue-600 rounded-lg">
                    <i data-lucide="globe" class="w-6 h-6"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Ajustes Generales</h3>
                    <p class="text-sm text-gray-500">Información básica visible para los usuarios.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-gray-700">Nombre del Sitio</label>
                    <input type="text" value="Chambitas"
                        class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-gray-700">Correo de Soporte</label>
                    <input type="email" value="soporte@chambitas.com"
                        class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div class="space-y-2 md:col-span-2">
                    <label class="text-sm font-semibold text-gray-700">Descripción (SEO)</label>
                    <textarea rows="3"
                        class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">Conecta con los mejores profesionales para tus tareas del hogar.</textarea>
                </div>
            </div>
        </div>

        <!-- Business Settings Card -->
        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                <div class="p-3 bg-yellow-50 text-yellow-600 rounded-lg">
                    <i data-lucide="dollar-sign" class="w-6 h-6"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Reglas de Negocio</h3>
                    <p class="text-sm text-gray-500">Configuración de pagos y comisiones.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-gray-700">Comisión por Chambita (%)</label>
                    <div class="relative">
                        <input type="number" value="10"
                            class="w-full pl-4 pr-8 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                            min="0" max="100">
                        <span class="absolute right-3 top-2 text-gray-400 text-sm">%</span>
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-gray-700">Moneda Base</label>
                    <select
                        class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="MXN" selected>MXN (Peso Mexicano)</option>
                        <option value="USD">USD (Dólar Americano)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- System Mode Card -->
        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                <div class="p-3 bg-red-50 text-red-600 rounded-lg">
                    <i data-lucide="server" class="w-6 h-6"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Estado del Sistema</h3>
                    <p class="text-sm text-gray-500">Control de acceso y mantenimiento.</p>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div>
                    <h4 class="font-semibold text-gray-900">Modo Mantenimiento</h4>
                    <p class="text-sm text-gray-500 mt-1">Si se activa, solo los administradores podrán acceder.
                    </p>
                </div>

                <!-- Simple Toggle -->
                <div class="relative inline-block w-12 mr-2 align-middle select-none transition duration-200 ease-in">
                    <input type="checkbox" name="toggle" id="toggle"
                        class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer border-gray-300 transition-all duration-300" />
                    <label for="toggle"
                        class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer transition-colors duration-300"></label>
                </div>
            </div>
        </div>

        <!-- Save Button -->
        <div class="flex justify-end pt-4">
            <button
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-blue-200 transform hover:-translate-y-0.5 transition-all flex items-center gap-2">
                <i data-lucide="save" class="w-5 h-5"></i>
                Guardar Cambios
            </button>
        </div>

    </div>
@endsection