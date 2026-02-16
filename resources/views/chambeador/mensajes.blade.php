@extends('layouts.chambeador')

@section('title', 'Mensajes')

@section('header-title', 'Mensajes')

@section('content')
    <div class="flex flex-1 overflow-hidden bg-gray-50 h-[calc(100vh-8rem)] rounded-xl border border-gray-200">

        <!-- Columna Izquierda: Lista de Conversaciones -->
        <div
            class="w-full md:w-1/3 border-r border-gray-200 flex flex-col items-center justify-center p-8 text-center bg-white">

            <!-- Icono de Mensajes Vacío -->
            <div class="mb-6">
                <i data-lucide="message-square-off" class="w-16 h-16 text-gray-300 mx-auto"></i>
            </div>

            <!-- Texto de Estado Vacío -->
            <h2 class="text-xl font-bold text-gray-900 mb-2">
                Aún no hay conversaciones
            </h2>

            <p class="text-sm text-gray-500 max-w-xs mx-auto">
                Las conversaciones aparecerán cuando un cliente acepte tu propuesta.
            </p>

        </div>

        <!-- Columna Derecha: Vista de Chat (Vacía/Placeholder) -->
        <div class="hidden md:flex flex-1 items-center justify-center bg-gray-50">
            <div class="text-center text-gray-400">
                <i data-lucide="message-circle" class="w-12 h-12 mx-auto mb-2 opacity-50"></i>
                <p class="text-sm">Selecciona una conversación para comenzar</p>
            </div>
        </div>

    </div>
@endsection