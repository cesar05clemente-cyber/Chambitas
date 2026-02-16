@extends('layouts.cliente')

@section('title', 'Mensajes')

@push('styles')
    <style>
        .bg-chambitas-gray {
            background-color: #D9D9D9;
        }

        .bg-chambitas-blue {
            background-color: #2563EB;
        }

        /* Scrollbar personalizado */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #D9D9D9;
        }

        ::-webkit-scrollbar-thumb {
            background: #A0A0A0;
            border-radius: 4px;
        }
    </style>
@endpush

@section('content')
    <div class="flex h-full -m-6"> <!-- Negative margin to fill parent padding -->

        <!-- Columna Izquierda: Lista de Conversaciones -->
        <div
            class="w-full md:w-1/3 border-r border-gray-400 flex flex-col items-center justify-center p-8 text-center bg-gray-100 h-full">

            <!-- Icono de Mensajes Vacío -->
            <div class="mb-6">
                <i data-lucide="message-square" class="h-20 w-20 text-black mx-auto"></i>
            </div>

            <!-- Texto de Estado Vacío -->
            <h2 class="text-2xl font-black text-black mb-4 leading-tight">
                Aún no hay conversaciones
            </h2>

            <p class="text-sm text-gray-700 font-medium max-w-xs mx-auto">
                Las conversaciones aparecerán cuando un chambeador acepte tu solicitud
            </p>

        </div>

        <!-- Columna Derecha: Vista de Chat (Vacía/Placeholder) -->
        <div class="hidden md:flex flex-1 items-center justify-center bg-gray-200 h-full">
            <!-- Este espacio se llenará con la interfaz de chat al seleccionar una conversación -->
            <div class="text-gray-500">Selecciona una conversación para comenzar</div>
        </div>
    </div>
@endsection