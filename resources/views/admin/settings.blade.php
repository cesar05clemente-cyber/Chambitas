@extends('layouts.admin')

@section('title', 'Configuración')
@section('header-title', 'Configuración de la Plataforma')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">

        {{-- Mensaje de éxito --}}
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center gap-2">
                <i data-lucide="check-circle" class="w-5 h-5 text-green-500 shrink-0"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- Errores de validación --}}
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl">
                <ul class="list-disc list-inside space-y-1 text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.settings.save') }}">
            @csrf

            {{-- Ajustes Generales --}}
            <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 mb-6">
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
                        <input type="text" name="site_name"
                            value="{{ old('site_name', $config['site_name'] ?? 'Chambitas') }}"
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none @error('site_name') border-red-400 @enderror">
                        @error('site_name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-gray-700">Correo de Soporte</label>
                        <input type="email" name="support_email"
                            value="{{ old('support_email', $config['support_email'] ?? '') }}"
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none @error('support_email') border-red-400 @enderror">
                        @error('support_email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2 md:col-span-2">
                        <label class="text-sm font-semibold text-gray-700">Descripción (SEO)</label>
                        <textarea name="site_description" rows="3"
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none @error('site_description') border-red-400 @enderror">{{ old('site_description', $config['site_description'] ?? '') }}</textarea>
                        @error('site_description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Moneda --}}
            <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 mb-6">
                <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                    <div class="p-3 bg-yellow-50 text-yellow-600 rounded-lg">
                        <i data-lucide="dollar-sign" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Moneda</h3>
                        <p class="text-sm text-gray-500">Moneda base que se mostrará en la plataforma.</p>
                    </div>
                </div>

                <div class="max-w-xs">
                    <label class="text-sm font-semibold text-gray-700 block mb-2">Moneda Base</label>
                    <select name="currency"
                        class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="MXN" {{ ($config['currency'] ?? 'MXN') === 'MXN' ? 'selected' : '' }}>
                            MXN (Peso Mexicano)
                        </option>
                        <option value="USD" {{ ($config['currency'] ?? '') === 'USD' ? 'selected' : '' }}>
                            USD (Dólar Americano)
                        </option>
                    </select>
                </div>
            </div>

            {{-- Modo Mantenimiento --}}
            <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 mb-6">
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
                        <p class="text-sm text-gray-500 mt-1">Si se activa, solo los administradores podrán acceder.</p>
                    </div>
                    <div class="relative inline-block w-12 mr-2 align-middle select-none transition duration-200 ease-in">
                        <input type="checkbox" name="maintenance_mode" id="toggle" value="1"
                            {{ ($config['maintenance_mode'] ?? '0') === '1' ? 'checked' : '' }}
                            class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer border-gray-300 transition-all duration-300" />
                        <label for="toggle"
                            class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer transition-colors duration-300"></label>
                    </div>
                </div>
            </div>

            {{-- Botón Guardar --}}
            <div class="flex justify-end pt-4">
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-blue-200 transform hover:-translate-y-0.5 transition-all flex items-center gap-2">
                    <i data-lucide="save" class="w-5 h-5"></i>
                    Guardar Cambios
                </button>
            </div>

        </form>
    </div>
@endsection