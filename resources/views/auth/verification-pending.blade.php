@extends('layouts.guest')

@section('title', 'Verificación Pendiente - Chambitas')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-xl shadow-lg text-center">
        <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-yellow-100 mb-6">
            <svg class="h-12 w-12 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        
        <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
            ¡Tu cuenta está en revisión!
        </h2>
        
        <p class="mt-2 text-sm text-gray-600">
            Gracias por registrarte como Chambeador. Hemos recibido tu documentación y nuestro equipo la está revisando.
        </p>

        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mt-6 text-left">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-blue-700">
                        Este proceso suele tardar menos de 24 horas. Te notificaremos por correo cuando tu cuenta esté activa.
                    </p>
                </div>
            </div>
        </div>

        <div class="mt-8 space-y-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gray-600 hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                    Cerrar Sesión
                </button>
            </form>
            
            <a href="{{ route('landing.chambeador') }}" class="block text-sm font-medium text-yellow-600 hover:text-yellow-500">
                Volver al inicio
            </a>
        </div>
    </div>
</div>
@endsection
