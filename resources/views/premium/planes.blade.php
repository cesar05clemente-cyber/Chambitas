@extends('layouts.premium')

@section('title', 'Planes Premium - Chambitas')

@section('header-title', '🚀 Hazte Premium')

@section('content')
    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-5xl font-black text-gray-900 mb-4 tracking-tight dark:text-white">
                Consigue más trabajo rápido
            </h2>
            <p class="text-lg text-gray-500 max-w-2xl mx-auto dark:text-slate-400">
                Los chambeadores Premium reciben 5x más ofertas y aparecen primero en las búsquedas.
            </p>
        </div>

        <!-- Plans Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-6xl mx-auto relative items-center">

            <!-- Free Plan -->
            <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm relative overflow-hidden h-full flex flex-col dark:bg-slate-800 dark:border-slate-700">
                <h3 class="text-lg font-bold text-gray-900 mb-2 dark:text-white">Chambeador Actual</h3>
                <div class="flex items-baseline mb-4">
                    <span class="text-3xl font-black text-gray-900 dark:text-white">Gratis</span>
                </div>
                <p class="text-xs text-gray-500 mb-6 flex-grow dark:text-slate-400">
                    Perfecto para empezar a ofrecer tus servicios esporádicamente.
                </p>
                <a href="#"
                    class="block w-full py-3 bg-gray-50 text-gray-400 font-bold rounded-xl text-center cursor-not-allowed text-sm dark:bg-slate-900/50 dark:text-slate-500">
                    Plan Actual
                </a>

                <ul class="mt-6 space-y-3">
                    <li class="flex items-start text-gray-600 text-xs dark:text-slate-300">
                        <i data-lucide="check" class="w-4 h-4 text-green-500 mr-2 shrink-0"></i>
                        Perfil básico visible
                    </li>
                    <li class="flex items-start text-gray-600 text-xs dark:text-slate-300">
                        <i data-lucide="check" class="w-4 h-4 text-green-500 mr-2 shrink-0"></i>
                        Postular a 3 trabajos/día
                    </li>
                    <li class="flex items-start text-gray-400 text-xs dark:text-slate-500">
                        <i data-lucide="x" class="w-4 h-4 mr-2 shrink-0"></i>
                        Sin insignia verificada
                    </li>
                </ul>
            </div>

            <!-- Standard Plan (New) -->
            <div class="bg-white rounded-3xl p-6 border-2 border-blue-100 shadow-lg relative overflow-hidden transform md:scale-105 z-10 h-full flex flex-col dark:bg-slate-800 dark:border-blue-900/50">
                <div class="absolute top-0 inset-x-0 h-1 bg-blue-500"></div>
                <h3 class="text-lg font-bold text-gray-900 mb-2 dark:text-white">Estándar</h3>
                <div class="flex items-baseline mb-4">
                    <span class="text-4xl font-black text-gray-900 dark:text-white">$300</span>
                    <span class="text-gray-400 ml-1 text-xs font-medium dark:text-slate-500">/mes</span>
                </div>
                <p class="text-xs text-gray-500 mb-6 flex-grow dark:text-slate-400">
                    Para chambeadores constantes que buscan más oportunidades.
                </p>
                <a href="https://buy.stripe.com/test_7sY5kD4Whaaw6vQeQ2eZ202" target="_blank" rel="noopener noreferrer"
                    class="block w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-center shadow-md shadow-blue-200 transition text-sm dark:bg-blue-500 dark:hover:bg-blue-600 dark:shadow-none">
                    Elegir Estándar
                </a>

                <ul class="mt-6 space-y-3">
                    <li class="flex items-start text-gray-700 text-xs font-medium dark:text-slate-300">
                        <i data-lucide="check" class="w-4 h-4 text-blue-500 mr-2 shrink-0"></i>
                         Verificación Básica
                    </li>
                    <li class="flex items-start text-gray-700 text-xs font-medium dark:text-slate-300">
                        <i data-lucide="check" class="w-4 h-4 text-blue-500 mr-2 shrink-0"></i>
                        Postular a 6 trabajos/día
                    </li>
                    <li class="flex items-start text-gray-700 text-xs font-medium dark:text-slate-300">
                        <i data-lucide="check" class="w-4 h-4 text-blue-500 mr-2 shrink-0"></i>
                        Prioridad media en búsquedas
                    </li>
                </ul>
            </div>

            <!-- Premium Plan (Updated) -->
            <div
                class="bg-gray-900 rounded-3xl p-6 shadow-2xl relative overflow-hidden border-4 border-yellow-400 h-full flex flex-col">
                <!-- Badge -->
                <div
                    class="absolute top-0 right-0 bg-yellow-400 text-black text-[10px] font-black px-2 py-1 rounded-bl-lg uppercase tracking-wider">
                    Mejor Valor
                </div>

                <h3 class="text-lg font-bold text-white mb-2">Chambeador PRO 👑</h3>
                <div class="flex items-baseline mb-4">
                    <span class="text-4xl font-black text-white">$450</span>
                    <span class="text-gray-400 ml-1 text-xs font-medium">/mes</span>
                </div>
                <p class="text-xs text-gray-400 mb-6 flex-grow">
                    Máxima visibilidad y sin límites para profesionales.
                </p>
                <a href="https://buy.stripe.com/test_8x2dR960l4Qc3jEfU6eZ201" target="_blank" rel="noopener noreferrer"
                    class="block w-full py-3 bg-yellow-400 hover:bg-yellow-300 text-black font-black rounded-xl text-center shadow-lg shadow-yellow-400/20 transition transform hover:-translate-y-1 text-sm">
                    ¡Quiero ser PRO!
                </a>

                <ul class="mt-6 space-y-3">
                    <li class="flex items-start text-white text-xs font-medium">
                        <div class="p-0.5 bg-yellow-400/20 rounded-full mr-2 shrink-0">
                            <i data-lucide="check" class="w-3 h-3 text-yellow-400"></i>
                        </div>
                        Insignia "PRO" Destacada
                    </li>
                    <li class="flex items-start text-white text-xs font-medium">
                        <div class="p-0.5 bg-yellow-400/20 rounded-full mr-2 shrink-0">
                            <i data-lucide="check" class="w-3 h-3 text-yellow-400"></i>
                        </div>
                        Aparece PRIMERO en búsquedas
                    </li>
                    <li class="flex items-start text-white text-xs font-medium">
                        <div class="p-0.5 bg-yellow-400/20 rounded-full mr-2 shrink-0">
                            <i data-lucide="check" class="w-3 h-3 text-yellow-400"></i>
                        </div>
                        Postulaciones ILIMITADAS
                    </li>
                </ul>

                <!-- Glow Effect -->
                <div
                    class="absolute -bottom-20 -right-20 w-48 h-48 bg-yellow-400/20 blur-3xl rounded-full pointer-events-none">
                </div>
            </div>

        </div>

        <!-- Trust Seals -->
        <div class="mt-16 text-center">
            <p class="text-sm text-gray-400 mb-6 font-medium uppercase tracking-widest">Pago 100% Seguro vía</p>
            <div
                class="flex justify-center gap-6 items-center opacity-50 grayscale hover:grayscale-0 transition duration-500">
                <!-- Mock Logos (Text for now to avoid broken images) -->
                <span class="font-black text-xl text-blue-800">VISA</span>
                <span class="font-black text-xl text-red-600">Mastercard</span>
                <span class="font-black text-xl text-blue-500">PayPal</span>
            </div>
        </div>
    </div>
@endsection