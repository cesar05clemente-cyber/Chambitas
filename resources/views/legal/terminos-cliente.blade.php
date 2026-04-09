@extends('layouts.legal')

@section('title', 'Términos y Condiciones - Clientes')

@section('content')
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-700 to-blue-900 py-16 text-center text-white relative overflow-hidden dark:from-blue-900 dark:to-slate-950">
        <!-- Decorative Background -->
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-40 h-40 rounded-full bg-black/10 blur-2xl"></div>

        <h1 class="text-4xl md:text-5xl font-black mb-4 relative z-10">Términos y Condiciones</h1>
        <p class="text-blue-200 text-lg font-medium relative z-10 dark:text-blue-400">Para Clientes de Chambitas</p>
    </div>

    <div class="max-w-4xl mx-auto px-4 -mt-10 pb-20 relative z-20">
        <div class="bg-white rounded-3xl shadow-xl p-8 md:p-12 border border-blue-50 dark:bg-slate-800 dark:border-slate-700 transition-colors duration-300">
            <div class="flex items-center justify-between mb-8 border-b border-gray-100 pb-4 dark:border-slate-700">
                <span
                    class="bg-blue-100 text-blue-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide dark:bg-blue-900/40 dark:text-blue-400">Legal</span>
                <p class="text-gray-400 text-sm font-medium dark:text-slate-500">Última actualización: {{ date('d/m/Y') }}</p>
            </div>

            <div class="space-y-10 text-gray-700 leading-relaxed dark:text-slate-300">

                <section>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 mt-1 dark:bg-blue-950/30 dark:text-blue-400">
                            <i data-lucide="info" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2 dark:text-white">1. Aviso Legal</h2>
                            <h3 class="font-bold text-gray-800 mt-4 mb-2 dark:text-blue-100/80">1.1. Información General del Titular</h3>
                            <p class="mb-2">En cumplimiento con las normativas vigentes de comercio electrónico y servicios
                                digitales, se informa que la plataforma de software como servicio (SaaS) denominada
                                Chambitas (en adelante, "la Plataforma") es operada desde Tehuacán, Puebla, México.</p>
                            <p class="mb-2"><strong>Titular:</strong> FOUCE Systems</p>
                            <p class="mb-2"><strong>Correo electrónico de contacto:</strong> legal@chambitas.com</p>
                            <p><strong>Naturaleza del Servicio:</strong> Chambitas actúa exclusivamente como un proveedor de
                                servicios tecnológicos (SaaS) que facilita el contacto, la comunicación y la gestión de
                                propuestas entre terceros: los "Clientes" (oferentes de proyectos) y los "Chambeadores"
                                (prestadores de servicios independientes).</p>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 mt-1 dark:bg-blue-950/30 dark:text-blue-400">
                            <i data-lucide="file-text" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2 dark:text-white">2. Términos y Condiciones de Uso (Perfil:
                                Cliente)</h2>

                            <h3 class="font-bold text-gray-800 mt-4 mb-2 dark:text-blue-100/80">2.1. Aceptación de los Términos</h3>
                            <p class="mb-4">Al registrarse, acceder o utilizar la Plataforma bajo el perfil de "Cliente",
                                usted acepta someterse a los presentes Términos y Condiciones. Si no está de acuerdo, debe
                                abstenerse de utilizar el servicio.</p>

                            <h3 class="font-bold text-gray-800 mt-4 mb-2">2.2. Funcionalidades del Perfil Cliente</h3>
                            <p class="mb-2">Chambitas le otorga una licencia limitada, no exclusiva y revocable para
                                utilizar el SaaS con el fin de:</p>
                            <ul class="list-disc pl-5 space-y-2 marker:text-blue-500 mb-4">
                                <li>Publicar "chambas" (ofertas de trabajo o proyectos).</li>
                                <li>Enviar ofertas directas a Chambeadores registrados.</li>
                                <li>Recibir, revisar, aceptar o rechazar las propuestas enviadas por los Chambeadores.</li>
                                <li>Cancelar trabajos (sujeto a las políticas de cancelación y reembolso vigentes).</li>
                                <li>Comunicarse con los Chambeadores a través del sistema de mensajería interno.</li>
                                <li>Calificar el desempeño y la calidad del trabajo de los Chambeadores.</li>
                            </ul>

                            <h3 class="font-bold text-gray-800 mt-4 mb-2">2.3. Naturaleza de la Relación Jurídica</h3>
                            <p class="mb-4"><strong>Cláusula de Intermediación:</strong> Chambitas es una plataforma
                                tecnológica. Usted, como Cliente, reconoce y acepta que los Chambeadores son contratistas
                                independientes. Chambitas no es el empleador de los Chambeadores, no supervisa su trabajo,
                                ni actúa como agencia de empleo. Cualquier relación civil, comercial o laboral que pudiera
                                derivarse de la contratación de un Chambeador es de su exclusiva responsabilidad legal y
                                fiscal.</p>

                            <h3 class="font-bold text-gray-800 mt-4 mb-2">2.4. Obligaciones del Cliente</h3>
                            <ul class="list-disc pl-5 space-y-2 marker:text-blue-500 mb-4">
                                <li><strong>Claridad y Veracidad:</strong> Publicar descripciones de trabajo claras, lícitas
                                    y con alcances bien definidos, especificando los requerimientos reales del proyecto.
                                </li>
                                <li><strong>Cumplimiento de Pagos:</strong> Honrar los acuerdos económicos pactados con el
                                    Chambeador tras la aceptación de una propuesta y la finalización del trabajo.</li>
                            </ul>

                            <h3 class="font-bold text-gray-800 mt-4 mb-2">2.5. Limitación de Responsabilidad</h3>
                            <p>Chambitas no garantiza la calidad, seguridad o legalidad de los servicios prestados por el
                                Chambeador, ni su capacidad para completar el trabajo. Chambitas no se hace responsable por
                                retrasos, abandono de proyectos, trabajos defectuosos o disputas derivadas de la relación
                                directa entre usted y el Chambeador.</p>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 mt-1 dark:bg-blue-950/30 dark:text-blue-400">
                            <i data-lucide="shield" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2 dark:text-white">3. Política de Privacidad</h2>

                            <h3 class="font-bold text-gray-800 mt-4 mb-2 dark:text-blue-100/80">3.1. Datos Personales Recabados</h3>
                            <p class="mb-2">Para el funcionamiento del SaaS, recopilamos:</p>
                            <ul class="list-disc pl-5 space-y-2 marker:text-blue-500 mb-4">
                                <li><strong>Datos de Interacción:</strong> Calificaciones otorgadas y recibidas, historial
                                    de ofertas publicadas, propuestas aceptadas/rechazadas y contenido de mensajería.</li>
                                <li><strong>Datos Técnicos:</strong> Dirección IP, tipo de navegador, sistema operativo y
                                    logs de uso.</li>
                            </ul>

                            <h3 class="font-bold text-gray-800 mt-4 mb-2">3.2. Finalidad del Tratamiento</h3>
                            <p class="mb-2">Sus datos son utilizados exclusivamente para:</p>
                            <ul class="list-disc pl-5 space-y-2 marker:text-blue-500 mb-4">
                                <li>Crear y gestionar su perfil de Cliente.</li>
                                <li>Procesar pagos y emitir facturación correspondientes al uso del SaaS.</li>
                                <li>Mostrar sus ofertas de trabajo a la red de Chambeadores.</li>
                                <li>Mantener el sistema de reputación público.</li>
                            </ul>

                            <h3 class="font-bold text-gray-800 mt-4 mb-2">3.3. Transferencia de Datos</h3>
                            <p>Al publicar una oferta o enviar un mensaje directo, usted consiente que la descripción de su
                                proyecto y su nombre de perfil sean visibles para los Chambeadores.</p>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 mt-1 dark:bg-blue-950/30 dark:text-blue-400">
                            <i data-lucide="cookie" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2 dark:text-white">4. Política de Cookies</h2>
                            <p class="mb-4">Chambitas utiliza cookies y tecnologías similares para garantizar el
                                funcionamiento del SaaS y mejorar la experiencia del usuario.</p>
                            <ul class="list-disc pl-5 space-y-2 marker:text-blue-500">
                                <li><strong>Cookies Estrictamente Necesarias:</strong> Esenciales para procesar pagos de
                                    forma segura y mantener su sesión activa. No pueden desactivarse.</li>
                                <li><strong>Cookies de Rendimiento y Análisis:</strong> Nos permiten medir el rendimiento de
                                    la plataforma y el alcance de las publicaciones de trabajo.</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 mt-1 dark:bg-blue-950/30 dark:text-blue-400">
                            <i data-lucide="alert-circle" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2 dark:text-white">5. Reglas de la Plataforma y Política de Uso
                                Aceptable</h2>
                            <p class="mb-4">Para garantizar un entorno seguro, todos los usuarios bajo el perfil de
                                "Cliente" deben adherirse a las siguientes normas.</p>

                            <h3 class="font-bold text-gray-800 mt-4 mb-2">5.1. Clasificación de Infracciones y Sanciones
                            </h3>

                            <h4 class="font-semibold text-gray-800 mt-4 mb-2">A. Infracciones Moderadas</h4>
                            <p class="mb-2">Conductas que alteran el orden profesional en la plataforma:</p>
                            <p class="font-medium text-gray-700 mb-1">Conductas incluidas:</p>
                            <ul class="list-disc pl-5 space-y-2 marker:text-blue-500 mb-4">
                                <li>Cancelación abusiva, injustificada y repetitiva de trabajos ya asignados.</li>
                                <li>Uso de lenguaje inapropiado o falta de respeto hacia los postulantes en la mensajería o
                                    en las descripciones de las "chambas".</li>
                                <li>Exigir trabajo adicional no estipulado en la propuesta original sin la compensación
                                    correspondiente.</li>
                                <li>Publicación de ofertas falsas, engañosas o incompletas (Spam).</li>
                            </ul>
                            <p class="font-medium text-gray-700 mb-1">Sanción aplicable:</p>
                            <ul class="list-disc pl-5 space-y-2 marker:text-blue-500 mb-4">
                                <li><strong>1ª Ofensa:</strong> Suspensión temporal de la cuenta por 72 horas y advertencia
                                    formal.</li>
                                <li><strong>2ª Ofensa:</strong> Suspensión temporal de 1 a 4 semanas.</li>
                                <li><strong>3ª Ofensa:</strong> Ban permanente.</li>
                            </ul>

                            <h4 class="font-semibold text-gray-800 mt-4 mb-2">B. Infracciones Graves (Permanentemente
                                Baneables - Tolerancia Cero)</h4>
                            <p class="mb-2">Actos que violan la ley o destruyen la confianza en el ecosistema SaaS
                                resultarán en el Ban Permanente e inmediato:</p>
                            <p class="font-medium text-gray-700 mb-1">Conductas incluidas:</p>
                            <ul class="list-disc pl-5 space-y-2 marker:text-blue-500 mb-4">
                                <li><strong>Trabajos Ilegales:</strong> Publicar "chambas" que soliciten actos ilícitos,
                                    piratería, robo de datos, lavado de dinero, promoción de drogas, armas o contrabando.
                                </li>
                                <li><strong>Servicios no autorizados:</strong> Solicitar u ofrecer servicios sexuales, de
                                    escoltas o relacionados con explotación.</li>
                                <li><strong>Violencia y Odio:</strong> Discursos de odio, discriminación explícita en las
                                    ofertas de trabajo, acoso a Chambeadores, amenazas o extorsión.</li>
                                <li><strong>Fraude y Evasión Financiera:</strong> Uso de tarjetas de crédito robadas,
                                    realizar "chargebacks" (contracargos) maliciosos tras recibir el trabajo, o estafar a
                                    los Chambeadores reteniendo pagos injustificadamente.</li>
                                <li><strong>Explotación de Vulnerabilidades Técnicas (Bugs):</strong> El descubrimiento,
                                    encubrimiento o explotación de cualquier error de software en Chambitas para alterar
                                    precios, evadir pagos de comisiones, acceder a datos de terceros o dañar la
                                    infraestructura de los servidores (mediante inyección de código, scraping, etc.).</li>
                            </ul>
                            <p class="font-medium text-gray-700 mb-1">Sanción aplicable:</p>
                            <p class="mb-4">Expulsión definitiva, cancelación de proyectos activos, y Chambitas se reserva
                                el derecho de entregar la evidencia digital (IPs, correos, registros) a las autoridades
                                competentes en Tehuacán o a nivel federal.</p>

                            <h3 class="font-bold text-gray-800 mt-4 mb-2">5.2. Política de Apelaciones</h3>
                            <ul class="list-disc pl-5 space-y-2 marker:text-blue-500">
                                <li><strong>Situaciones Apelables:</strong> Los Clientes podrán apelar suspensiones
                                    temporales por Infracciones Moderadas enviando pruebas (capturas, acuerdos) al soporte
                                    en un plazo de 5 días hábiles.</li>
                                <li><strong>Situaciones NO Apelables:</strong> Las cuentas suspendidas por Infracciones
                                    Graves (fraude, trabajos ilegales, abuso de bugs) no tienen derecho a apelación.</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 mt-1 dark:bg-blue-950/30 dark:text-blue-400">
                            <i data-lucide="eye" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2 dark:text-white">6. Monitoreo, Auditoría y Moderación de la
                                Plataforma</h2>

                            <h3 class="font-bold text-gray-800 mt-4 mb-2">6.1. Consentimiento de Monitoreo</h3>
                            <p class="mb-4">Al utilizar Chambitas, el Cliente acepta que no tiene una expectativa de
                                privacidad absoluta en las comunicaciones y archivos enviados a través de la plataforma.
                                Chambitas se reserva el derecho de monitorear y auditar la actividad (mensajes, ofertas
                                publicadas, archivos adjuntos y logs de acceso).</p>

                            <h3 class="font-bold text-gray-800 mt-4 mb-2">6.2. Casos de Intervención</h3>
                            <p class="mb-2">El equipo de moderación accederá a esta información exclusivamente cuando:</p>
                            <ul class="list-disc pl-5 space-y-2 marker:text-blue-500">
                                <li>El sistema automatizado detecte palabras clave asociadas a actividades ilícitas o
                                    evasión de la plataforma.</li>
                                <li>Un Chambeador levante un reporte formal por acoso, fraude o incumplimiento de pago.</li>
                                <li>Exista sospecha de uso de métodos de pago fraudulentos.</li>
                                <li>Sea requerido por una autoridad judicial competente.</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 mt-1 dark:bg-blue-950/30 dark:text-blue-400">
                            <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2 dark:text-white">7. Deslinde y Limitación de Responsabilidades
                                (Exención de Responsabilidad)</h2>

                            <h3 class="font-bold text-gray-800 mt-4 mb-2">7.1. Naturaleza del Servicio y Relación entre
                                Usuarios</h3>
                            <p class="mb-2">Chambitas es un software intermediario. Chambitas se deslinda de toda
                                responsabilidad derivada de:</p>
                            <ul class="list-disc pl-5 space-y-2 marker:text-blue-500 mb-4">
                                <li>El incumplimiento de plazos, mala calidad del código, diseño o servicio entregado por el
                                    Chambeador.</li>
                                <li>Fugas de información confidencial del Cliente (propiedad intelectual) por parte del
                                    Chambeador, recomendándose la firma de un NDA externo.</li>
                            </ul>

                            <h3 class="font-bold text-gray-800 mt-4 mb-2">7.2. Provisión del Servicio "Tal Cual" (As Is)
                            </h3>
                            <p class="mb-4">La plataforma se proporciona "tal cual". Chambitas no garantiza que el Cliente
                                encontrará al trabajador ideal para su proyecto, ni garantiza los tiempos de respuesta de
                                los usuarios.</p>

                            <h3 class="font-bold text-gray-800 mt-4 mb-2">7.3. Fallas Técnicas</h3>
                            <p class="mb-4">Chambitas no será responsable por la pérdida de datos, lucro cesante o retrasos
                                en la contratación resultantes de caídas del servidor, bugs, mantenimientos o ciberataques.
                            </p>

                        <div class="w-10 h-10 rounded-lg bg-red-50 text-red-600 flex items-center justify-center flex-shrink-0 mt-8 dark:bg-red-950/30 dark:text-red-400">
                            <i data-lucide="shield-alert" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2 mt-4 dark:text-white">6. Infracciones y Causales de Suspensión</h2>
                            <p class="mb-4">Chambitas se reserva el derecho de suspender temporal o permanentemente cuentas que violen nuestras políticas. Las siguientes cláusulas determinan motiv                            <div class="space-y-4">
                                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 dark:bg-slate-900/50 dark:border-slate-700">
                                    <h3 class="font-bold text-gray-900 text-sm mb-1 dark:text-blue-100">Cláusula 6.1: Fraude o Manipulación del Sistema</h3>
                                    <p class="text-sm text-gray-600 dark:text-slate-400">Crear cuentas múltiples para auto-calificarse, usar documentos falsos o cancelar servicios intencionadamente después de que el trabajo fue realizado para evitar pagar.</p>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 dark:bg-slate-900/50 dark:border-slate-700">
                                    <h3 class="font-bold text-gray-900 text-sm mb-1 dark:text-blue-100">Cláusula 6.2: Acoso, Discriminación y Violencia</h3>
                                    <p class="text-sm text-gray-600 dark:text-slate-400">Proferir insultos, acosar verbal o físicamente a los Chambeadores, o tener cualquier tipo de trato discriminatorio por raza, género o religión.</p>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 dark:bg-slate-900/50 dark:border-slate-700">
                                    <h3 class="font-bold text-gray-900 text-sm mb-1 dark:text-blue-100">Cláusula 6.3: Uso Ilegal de la Plataforma</h3>
                                    <p class="text-sm text-gray-600 dark:text-slate-400">Solicitar o ejecutar servicios que contravengan las leyes locales, lavado de dinero o cualquier actividad ilícita.</p>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 dark:bg-slate-900/50 dark:border-slate-700">
                                    <h3 class="font-bold text-gray-900 text-sm mb-1 dark:text-blue-100">Cláusula 6.4: Evadir el Sistema (Acuerdos por Fuera)</h3>
                                    <p class="text-sm text-gray-600 dark:text-slate-400">Incitar a los Chambeadores a realizar los pagos o acuerdos por fuera de la plataforma ignorando los reportes o las comisiones de seguridad de la plataforma intencionalmente.</p>
                                </div>
                            </div>
es de seguridad de la plataforma intencionalmente.</p>
                                </div>
                            </div>
                            
                            <h3 class="font-bold text-gray-800 mt-6 mb-2">7.4. Límite Máximo de Responsabilidad</h3>
                            <p class="mb-4">La responsabilidad total de Chambitas frente al Cliente por cualquier evento
                                ocurrido dentro de la plataforma se limitará estrictamente a la cantidad que el Cliente haya
                                pagado a Chambitas por concepto de comisiones de intermediación durante los tres (3) meses
                                inmediatamente anteriores al reclamo.</p>

                            <h3 class="font-bold text-gray-800 mt-4 mb-2">7.5. Aceptación Final</h3>
                            <p>El uso de la plataforma para publicar trabajos o contactar usuarios constituye la aceptación
                                total de este deslinde de responsabilidades y de los Términos y Condiciones.</p>
                        </div>
                    </div>
                </section>

            </div>

            <div class="mt-12 pt-8 border-t border-gray-100 flex justify-center dark:border-slate-700">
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
                <a href="{{ route('welcome') }}" class="text-sm text-gray-400 hover:text-blue-600 font-medium dark:text-slate-500 dark:hover:text-blue-400">Volver a la Página Principal</a>
            </div>

        </div>
    </div>
@endsection