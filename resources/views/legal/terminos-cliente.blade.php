@extends('layouts.legal')

@section('title', 'Términos y Condiciones - Clientes')

@section('content')
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-700 to-blue-900 py-16 text-center text-white relative overflow-hidden">
        <!-- Decorative Background -->
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-40 h-40 rounded-full bg-black/10 blur-2xl"></div>
        
        <h1 class="text-4xl md:text-5xl font-black mb-4 relative z-10">Términos y Condiciones</h1>
        <p class="text-blue-200 text-lg font-medium relative z-10">Para Clientes de Chambitas</p>
    </div>

    <div class="max-w-4xl mx-auto px-4 -mt-10 pb-20 relative z-20">
        <div class="bg-white rounded-3xl shadow-xl p-8 md:p-12 border border-blue-50">
            <div class="flex items-center justify-between mb-8 border-b border-gray-100 pb-4">
                <span class="bg-blue-100 text-blue-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">Legal</span>
                <p class="text-gray-400 text-sm font-medium">Última actualización: {{ date('d/m/Y') }}</p>
            </div>
            
            <div class="space-y-10 text-gray-700 leading-relaxed">
                
                <section>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 mt-1">
                            <i data-lucide="info" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2">1. Introducción</h2>
                            <p>Bienvenido a Chambitas. Al registrarte como "Cliente", aceptas cumplir con estos términos y condiciones. Nuestra plataforma conecta a personas que buscan servicios ("Clientes") con proveedores independientes ("Chambeadores").</p>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 mt-1">
                            <i data-lucide="user-check" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2">2. Uso de la Cuenta</h2>
                            <ul class="list-disc pl-5 space-y-2 marker:text-blue-500">
                                <li>Eres responsable de mantener la confidencialidad de tus credenciales de acceso.</li>
                                <li>Debes proporcionar información veraz y actualizada en tu perfil y solicitudes de servicio.</li>
                                <li>Está prohibido crear cuentas falsas o utilizar la identidad de otra persona.</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 mt-1">
                            <i data-lucide="file-plus" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2">3. Solicitudes de Servicio</h2>
                            <p class="mb-2">Al publicar una solicitud, te comprometes a:</p>
                            <ul class="list-disc pl-5 space-y-2 marker:text-blue-500">
                                <li>Describir el trabajo con precisión y honestidad.</li>
                                <li>Ofrecer un presupuesto justo o estar abierto a negociar tarifas razonables.</li>
                                <li>No solicitar servicios ilegales o que violen nuestras políticas comunitarias.</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 mt-1">
                            <i data-lucide="credit-card" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2">4. Pagos y Cancelaciones</h2>
                            <p class="mb-2">Los acuerdos de pago se realizan directamente entre tú y el Chambeador, salvo que se utilice nuestra pasarela de pagos segura (si está disponible). Chambitas no se hace responsable por disputas de pago fuera de la plataforma.</p>
                            <p class="bg-blue-50 p-3 rounded-lg text-sm text-blue-800 border-l-4 border-blue-500">
                                <strong>Importante:</strong> Las cancelaciones deben realizarse con al menos 24 horas de anticipación para evitar penalizaciones en tu calificación.
                            </p>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 mt-1">
                            <i data-lucide="shield" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2">5. Seguridad y Conducta</h2>
                            <p>Esperamos un trato respetuoso hacia todos los Chambeadores. Cualquier reporte de abuso, discriminación o acoso resultará en la suspensión inmediata de tu cuenta.</p>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-red-50 text-red-600 flex items-center justify-center flex-shrink-0 mt-1">
                            <i data-lucide="shield-alert" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2">6. Infracciones y Causales de Suspensión</h2>
                            <p class="mb-4">Chambitas se reserva el derecho de suspender temporal o permanentemente cuentas que violen nuestras políticas. Las siguientes cláusulas determinan motivos de bloqueo o emisión de un "Strike" (3 Strikes resultan en cierre automático):</p>
                            
                            <div class="space-y-4">
                                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                                    <h3 class="font-bold text-gray-900 text-sm mb-1">Cláusula 6.1: Fraude o Manipulación del Sistema</h3>
                                    <p class="text-sm text-gray-600">Crear cuentas múltiples para auto-calificarse, usar documentos falsos o cancelar servicios intencionadamente después de que el trabajo fue realizado para evitar pagar.</p>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                                    <h3 class="font-bold text-gray-900 text-sm mb-1">Cláusula 6.2: Acoso, Discriminación y Violencia</h3>
                                    <p class="text-sm text-gray-600">Proferir insultos, acosar verbal o físicamente a los Chambeadores, o tener cualquier tipo de trato discriminatorio por raza, género o religión.</p>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                                    <h3 class="font-bold text-gray-900 text-sm mb-1">Cláusula 6.3: Uso Ilegal de la Plataforma</h3>
                                    <p class="text-sm text-gray-600">Solicitar o ejecutar servicios que contravengan las leyes locales, lavado de dinero o cualquier actividad ilícita.</p>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                                    <h3 class="font-bold text-gray-900 text-sm mb-1">Cláusula 6.4: Evadir el Sistema (Acuerdos por Fuera)</h3>
                                    <p class="text-sm text-gray-600">Incitar a los Chambeadores a realizar los pagos o acuerdos por fuera de la plataforma ignorando los reportes o las comisiones de seguridad de la plataforma intencionalmente.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 mt-1">
                            <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2">7. Limitación de Responsabilidad</h2>
                            <p>Chambitas actúa como intermediario. Aunque requerimos la verificación de identidad de nuestros Chambeadores, no garantizamos la calidad absoluta final del trabajo ni nos hacemos responsables por daños materiales directos o indirectos derivados de la ejecución del servicio contratado. Se insta a siempre resolver problemas a través del centro de mediaciones.</p>
                        </div>
                    </div>
                </section>

            </div>

            <div class="mt-12 pt-8 border-t border-gray-100 flex justify-center">
                @if(Auth::check())
                <a href="{{ Auth::user()->id_rol == 3 ? route('cliente.dashboard') : url('/') }}" class="px-8 py-3 bg-yellow-400 hover:bg-yellow-300 text-blue-900 font-black rounded-xl shadow-lg transition transform hover:-translate-y-1">
                    Entendido, Ir a mi Panel
                </a>
                @else
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('register.cliente') }}" class="px-8 py-3 bg-yellow-400 hover:bg-yellow-300 text-blue-900 font-black rounded-xl shadow-lg transition transform hover:-translate-y-1">
                    Entendido, Volver Atrás
                </a>
                @endif
            </div>
            
            <div class="mt-4 text-center">
                 <a href="{{ route('welcome') }}" class="text-sm text-gray-400 hover:text-blue-600 font-medium">Volver al Inicio</a>
            </div>

        </div>
    </div>
@endsection
