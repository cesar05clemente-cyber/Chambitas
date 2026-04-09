@extends('layouts.legal')

@section('title', 'Política de Privacidad')

@section('content')
    <!-- Header -->
    <div class="bg-gradient-to-r from-emerald-600 to-teal-800 py-16 text-center text-white relative overflow-hidden dark:from-emerald-900 dark:to-slate-950">
        <!-- Decorative Background -->
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-40 h-40 rounded-full bg-black/10 blur-2xl"></div>
        
        <h1 class="text-4xl md:text-5xl font-black mb-4 relative z-10">Política de Privacidad</h1>
        <p class="text-emerald-100 text-lg font-medium relative z-10 dark:text-emerald-400">Cómo protegemos y usamos tu información en Chambitas</p>
    </div>

    <div class="max-w-4xl mx-auto px-4 -mt-10 pb-20 relative z-20">
        <div class="bg-white rounded-3xl shadow-xl p-8 md:p-12 border border-emerald-50 dark:bg-slate-800 dark:border-slate-700 transition-colors duration-300">
            <div class="flex items-center justify-between mb-8 border-b border-gray-100 pb-4 dark:border-slate-700">
                <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide dark:bg-emerald-900/40 dark:text-emerald-400">Legal y Seguridad</span>
                <p class="text-gray-400 text-sm font-medium dark:text-slate-500">Última actualización: {{ date('d/m/Y') }}</p>
            </div>
            
            <div class="space-y-10 text-gray-700 leading-relaxed dark:text-slate-300">
                
                <section>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0 mt-1 dark:bg-emerald-950/30 dark:text-emerald-400">
                            <i data-lucide="database" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2 dark:text-white">1. Información que Recopilamos</h2>
                            <p class="mb-2">Para brindarte un servicio seguro y eficiente, recopilamos los siguientes datos:</p>
                            <ul class="list-disc pl-5 space-y-2 marker:text-emerald-500 text-sm">
                                <li><strong>Datos de la Cuenta:</strong> Nombre, correo electrónico, número de teléfono y contraseña.</li>
                                <li><strong>Datos de Perfil y Verificación (KYC):</strong> Fotografías, identificaciones oficiales (INE, Pasaporte) y comprobantes de domicilio para validar la identidad de nuestros Chambeadores.</li>
                                <li><strong>Datos de Ubicación:</strong> Códigos postales y direcciones necesarias para conectar solicitudes de servicio geográficamente.</li>
                                <li><strong>Comunicaciones:</strong> Mensajes enviados a través del chat de la plataforma, que pueden ser monitoreados por seguridad en caso de reportes.</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0 mt-1 dark:bg-emerald-950/30 dark:text-emerald-400">
                            <i data-lucide="settings-2" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2 dark:text-white">2. Uso de tu Información</h2>
                            <p class="mb-2">Utilizamos tus datos personales exclusivamente para operar y mejorar Chambitas, incluyendo:</p>
                            <ul class="list-disc pl-5 space-y-2 marker:text-emerald-500 text-sm">
                                <li>Conectar Clientes con Chambeadores cercanos y capacitados.</li>
                                <li>Verificar la identidad y evitar el fraude en la plataforma.</li>
                                <li>Facilitar la resolución de disputas y atender reportes de la comunidad.</li>
                                <li>Enviar notificaciones sobre el estado de tus trabajos, apelaciones o pagos.</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0 mt-1 dark:bg-emerald-950/30 dark:text-emerald-400">
                            <i data-lucide="share-2" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2 dark:text-white">3. Compartición de Información</h2>
                            <p class="mb-2"><strong>No vendemos tus datos personales.</strong> Sin embargo, compartimos cierta información en las siguientes situaciones:</p>
                            <ul class="list-disc pl-5 space-y-2 marker:text-emerald-500 text-sm">
                                <li><strong>Entre usuarios:</strong> Compartimos tu nombre, foto de perfil, oficios y la dirección/ubicación del trabajo cuando un Cliente y un Chambeador interactúan para un servicio.</li>
                                <li><strong>Proveedores de Servicios:</strong> Con pasarelas de pago seguras o servicios de alojamiento en la nube (ej. AWS).</li>
                                <li><strong>Requerimientos Legales:</strong> Si las autoridades competentes lo solicitan mediante una orden judicial para investigar fraudes o actividades ilegales.</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0 mt-1 dark:bg-emerald-950/30 dark:text-emerald-400">
                            <i data-lucide="lock" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2 dark:text-white">4. Seguridad y Retención</h2>
                            <p class="mb-2">Implementamos medidas tecnológicas (como el cifrado de contraseñas y conexiones HTTPS) para proteger tus datos contra accesos no autorizados. Retenemos tu información mientras tu cuenta esté activa o durante el tiempo que la ley nos obligue a conservarla.</p>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0 mt-1 dark:bg-emerald-950/30 dark:text-emerald-400">
                            <i data-lucide="user-cog" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2 dark:text-white">5. Tus Derechos (ARCO)</h2>
                            <p>Tienes el derecho fundamental de Acceder, Rectificar, Cancelar u Oponerte al uso de tus datos. En todo momento puedes ir a los ajustes de tu perfil para actualizar o eliminar tu información. Si deseas eliminar tu cuenta permanentemente, contacta con nuestro equipo de soporte.</p>
                        </div>
                    </div>
                </section>

            </div>

            <div class="mt-12 pt-8 border-t border-gray-100 flex justify-center dark:border-slate-700">
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('welcome') }}" class="px-8 py-3 bg-gray-900 hover:bg-black text-white font-black rounded-xl shadow-lg transition transform hover:-translate-y-1 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-200">
                    Entendido, Volver al Inicio
                </a>
            </div>
            
        </div>
    </div>
@endsection
