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

        @forelse($verificaciones as $v)
            <!-- Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        @if($v->avatar)
                            <img src="{{ $v->avatar }}" alt="Avatar" class="w-10 h-10 rounded-full object-cover">
                        @else
                            <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-700 font-bold">
                                {{ strtoupper(substr($v->nombre_completo, 0, 2)) }}
                            </div>
                        @endif
                        <div>
                            <div class="font-bold text-gray-900">{{ $v->nombre_completo }}</div>
                            <div class="text-xs text-gray-500">{{ $v->email_contacto }}</div>
                        </div>
                    </div>
                    <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded font-medium">Pendiente</span>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Documento:</span>
                        <span class="font-medium text-gray-900">{{ $v->documento_tipo }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Fecha envío:</span>
                        <span class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($v->fecha_subida)->format('d M, h:i:s A') }}</span>
                    </div>

                    <!-- Document Preview -->
                    <a href="{{ $v->archivo_url }}" target="_blank"
                        class="h-32 bg-gray-100 rounded-lg flex items-center justify-center border-2 border-dashed border-gray-200 cursor-pointer hover:bg-gray-50 transition relative group overflow-hidden">
                        
                        <!-- Try to show image preview if it's an image -->
                        @if(preg_match('/\.(jpg|jpeg|png)$/i', $v->archivo_url))
                             <img src="{{ $v->archivo_url }}" alt="Documento"
                            class="absolute inset-0 w-full h-full object-cover opacity-50 rounded-lg group-hover:opacity-75 transition">
                        @else
                            <div class="absolute inset-0 flex items-center justify-center opacity-20">
                                <i data-lucide="file-text" class="w-16 h-16 text-gray-400"></i>
                            </div>
                        @endif

                        <div class="relative z-10 flex flex-col items-center">
                            <i data-lucide="eye" class="w-6 h-6 text-gray-500 mb-1 group-hover:text-blue-600 transition"></i>
                            <span class="text-xs text-gray-600 group-hover:text-blue-600 transition font-bold">Ver Documento</span>
                        </div>
                    </a>

                    <div class="grid grid-cols-2 gap-3 pt-2">
                        <form action="{{ route('admin.verifications.reject', $v->id_verificacion) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center justify-center gap-2 py-2.5 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 font-medium text-sm transition transition-all active:scale-95">
                                <i data-lucide="x" class="w-4 h-4"></i> Rechazar
                            </button>
                        </form>
                        
                        <form action="{{ route('admin.verifications.approve', $v->id_verificacion) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center justify-center gap-2 py-2.5 rounded-lg bg-green-600 hover:bg-green-700 text-white font-medium text-sm shadow-md shadow-green-200 transition transition-all active:scale-95">
                                <i data-lucide="check" class="w-4 h-4"></i> Aprobar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="check-circle" class="w-8 h-8 text-gray-400"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900">¡Todo al día!</h3>
                <p class="text-gray-500">No hay solicitudes de verificación pendientes.</p>
            </div>
        @endforelse

    </div>
@endsection