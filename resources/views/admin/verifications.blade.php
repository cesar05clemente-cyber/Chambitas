@extends('layouts.admin')

@section('title', 'Verificaciones')
@section('header-title', 'Solicitudes de Verificación')

@section('header-actions')
    <div class="flex items-center gap-2 text-sm text-gray-500">
        <span class="w-2 h-2 rounded-full bg-red-500"></span>
        <span class="hidden md:inline">3 Pendientes</span>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

        <!-- Card 1 -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-700 font-bold">
                        MG
                    </div>
                    <div>
                        <div class="font-bold text-gray-900">María García</div>
                        <div class="text-xs text-gray-500">Chambeador</div>
                    </div>
                </div>
                <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded font-medium">Pendiente</span>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Documento:</span>
                    <span class="font-medium text-gray-900">INE / IFE</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Fecha envío:</span>
                    <span class="font-medium text-gray-900">06 Feb, 10:30 AM</span>
                </div>

                <!-- Document Preview Placeholder -->
                <div
                    class="h-32 bg-gray-100 rounded-lg flex items-center justify-center border-2 border-dashed border-gray-200 cursor-pointer hover:bg-gray-50 transition relative group">
                    <img src="/api/placeholder/400/320" alt="Documento"
                        class="absolute inset-0 w-full h-full object-cover opacity-50 rounded-lg">
                    <div class="relative z-10 flex flex-col items-center">
                        <i data-lucide="eye" class="w-6 h-6 text-gray-400 mb-1 group-hover:text-blue-600 transition"></i>
                        <span class="text-xs text-gray-500 group-hover:text-blue-600 transition">Ver
                            Documento</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-2">
                    <button
                        class="flex items-center justify-center gap-2 py-2.5 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 font-medium text-sm transition transition-all active:scale-95">
                        <i data-lucide="x" class="w-4 h-4"></i> Rechazar
                    </button>
                    <button
                        class="flex items-center justify-center gap-2 py-2.5 rounded-lg bg-green-600 hover:bg-green-700 text-white font-medium text-sm shadow-md shadow-green-200 transition transition-all active:scale-95">
                        <i data-lucide="check" class="w-4 h-4"></i> Aprobar
                    </button>
                </div>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold">
                        RA
                    </div>
                    <div>
                        <div class="font-bold text-gray-900">Roberto Álvarez</div>
                        <div class="text-xs text-gray-500">Chambeador</div>
                    </div>
                </div>
                <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded font-medium">Pendiente</span>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Documento:</span>
                    <span class="font-medium text-gray-900">Licencia de Conducir</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Fecha envío:</span>
                    <span class="font-medium text-gray-900">05 Feb, 04:15 PM</span>
                </div>

                <!-- Document Preview Placeholder -->
                <div
                    class="h-32 bg-gray-100 rounded-lg flex items-center justify-center border-2 border-dashed border-gray-200 cursor-pointer hover:bg-gray-50 transition relative group">
                    <div class="relative z-10 flex flex-col items-center">
                        <i data-lucide="eye" class="w-6 h-6 text-gray-400 mb-1 group-hover:text-blue-600 transition"></i>
                        <span class="text-xs text-gray-500 group-hover:text-blue-600 transition">Ver
                            Documento</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-2">
                    <button
                        class="flex items-center justify-center gap-2 py-2.5 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 font-medium text-sm transition transition-all active:scale-95">
                        <i data-lucide="x" class="w-4 h-4"></i> Rechazar
                    </button>
                    <button
                        class="flex items-center justify-center gap-2 py-2.5 rounded-lg bg-green-600 hover:bg-green-700 text-white font-medium text-sm shadow-md shadow-green-200 transition transition-all active:scale-95">
                        <i data-lucide="check" class="w-4 h-4"></i> Aprobar
                    </button>
                </div>
            </div>
        </div>

    </div>
@endsection