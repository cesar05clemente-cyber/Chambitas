@extends('layouts.legal')

@section('title', 'Términos y Condiciones - Chambeadores')

@section('content')
    <!-- Header -->
    <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 py-16 text-center text-white relative overflow-hidden">
        <!-- Decorative Background -->
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-white/20 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-40 h-40 rounded-full bg-black/5 blur-2xl"></div>
        
        <h1 class="text-4xl md:text-5xl font-black mb-4 relative z-10 drop-shadow-md">Términos y Condiciones</h1>
        <p class="text-yellow-100 text-lg font-bold relative z-10">Para Profesionales Chambitas</p>
    </div>

    <div class="max-w-4xl mx-auto px-4 -mt-10 pb-20 relative z-20">
        <div class="bg-white rounded-3xl shadow-xl p-8 md:p-12 border-t-8 border-yellow-500">
            <div class="flex items-center justify-between mb-8 border-b border-gray-100 pb-4">
                <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">Legal</span>
                <p class="text-gray-400 text-sm font-medium">Última actualización: {{ date('d/m/Y') }}</p>
            </div>
            
            <div class="space-y-10 text-gray-700 leading-relaxed">
                
                <section>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-yellow-50 text-yellow-600 flex items-center justify-center flex-shrink-0 mt-1">
                            <i data-lucide="info" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2">1. Introducción</h2>
                            <p>Al registrarte como "Chambeador", te unes a nuestra comunidad de profesionales independientes. Estos términos rigen tu relación con Chambitas y con los Clientes.</p>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-yellow-50 text-yellow-600 flex items-center justify-center flex-shrink-0 mt-1">
                            <i data-lucide="award" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2">2. Estatus Independiente</h2>
                            <p>Reconoces que eres un contratista independiente y NO un empleado de Chambitas. Eres responsable de tus propios impuestos, herramientas y seguros necesarios para realizar tu trabajo.</p>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-yellow-50 text-yellow-600 flex items-center justify-center flex-shrink-0 mt-1">
                            <i data-lucide="star" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2">3. Calidad y Profesionalismo</h2>
                            <ul class="list-disc pl-5 space-y-2 marker:text-yellow-500">
                                <li>Te comprometes a realizar los servicios con diligencia y calidad.</li>
                                <li>Debes cumplir con los horarios y acuerdos pactados con el Cliente.</li>
                                <li>Mantener una calificación promedio mínima es requisito para permanecer en la plataforma.</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-yellow-50 text-yellow-600 flex items-center justify-center flex-shrink-0 mt-1">
                            <i data-lucide="shield-check" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2">4. Verificación de Identidad</h2>
                            <p class="mb-2">Para operar como Chambeador, debes someterte a nuestro proceso de verificación. Proporcionar documentos falsos o alterados resultará en la baja permanente y posibles acciones legales.</p>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-yellow-50 text-yellow-600 flex items-center justify-center flex-shrink-0 mt-1">
                            <i data-lucide="dollar-sign" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2">5. Comisiones y Pagos</h2>
                            <p>Chambitas puede cobrar una comisión por servicio o una suscripción mensual (Premium) por el uso de la plataforma. Los detalles de estas tarifas se te comunicarán claramente antes de aceptar cualquier cargo.</p>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-yellow-50 text-yellow-600 flex items-center justify-center flex-shrink-0 mt-1">
                            <i data-lucide="ban" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2">6. Prohibiciones</h2>
                            <p class="mb-2">Está estrictamente prohibido:</p>
                            <ul class="list-disc pl-5 space-y-2 marker:text-red-500">
                                <li>Subcontratar a terceros no verificados para realizar el trabajo.</li>
                                <li>Solicitar pagos por adelantado fuera de la plataforma sin garantías.</li>
                                <li>Realizar trabajos que pongan en riesgo tu seguridad o la del cliente.</li>
                            </ul>
                        </div>
                    </div>
                </section>

            </div>

            <div class="mt-12 pt-8 border-t border-gray-100 flex justify-center">
                <a href="{{ route('register.chambeador') }}" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-xl shadow-lg transition transform hover:-translate-y-1">
                    Entendido, Volver al Registro
                </a>
            </div>
            
             <div class="mt-4 text-center">
                 <a href="{{ route('landing.chambeador') }}" class="text-sm text-gray-400 hover:text-yellow-600 font-medium">Volver al Inicio</a>
            </div>

        </div>
    </div>
@endsection
