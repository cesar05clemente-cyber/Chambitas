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
                <span
                    class="bg-yellow-100 text-yellow-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">Legal</span>
                <p class="text-gray-400 text-sm font-medium">Última actualización: {{ date('d/m/Y') }}</p>
            </div>

            <div class="space-y-10 text-gray-700 leading-relaxed">

                <section>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-10 h-10 rounded-lg bg-yellow-50 text-yellow-600 flex items-center justify-center flex-shrink-0 mt-1">
                            <i data-lucide="info" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2">1. Aviso Legal</h2>
                            <h3 class="font-semibold text-gray-800 mt-4 mb-2">1.1. Información General del Titular</h3>
                            <p class="mb-2">En cumplimiento con las normativas vigentes de comercio electrónico y servicios
                                digitales, se informa que la plataforma de software como servicio (SaaS) denominada
                                <strong>Chambitas</strong> (en adelante, "la Plataforma") es operada desde Tehuacán, Puebla,
                                México.
                            </p>
                            <ul class="list-disc pl-5 space-y-2 marker:text-yellow-500 mb-4">
                                <li><strong>Titular:</strong> Fouce Systems</li>
                                <li><strong>Correo electrónico de contacto:</strong> legal@chambitas.com</li>
                                <li><strong>Naturaleza del Servicio:</strong> Chambitas actúa exclusivamente como un
                                    proveedor de servicios tecnológicos (SaaS) que facilita el contacto, la comunicación y
                                    la gestión de propuestas entre terceros: los "Clientes" (oferentes de proyectos) y los
                                    "Chambeadores" (prestadores de servicios independientes).</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-10 h-10 rounded-lg bg-yellow-50 text-yellow-600 flex items-center justify-center flex-shrink-0 mt-1">
                            <i data-lucide="file-text" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2">2. Términos y Condiciones de Uso (Perfil:
                                Chambeador)</h2>

                            <h3 class="font-semibold text-gray-800 mt-4 mb-2">2.1. Aceptación de los Términos</h3>
                            <p class="mb-4">Al registrarse, acceder o utilizar la Plataforma bajo el perfil de "Chambeador",
                                usted acepta someterse a los presentes Términos y Condiciones. Si no está de acuerdo, debe
                                abstenerse de utilizar el servicio.</p>

                            <h3 class="font-semibold text-gray-800 mt-4 mb-2">2.2. Funcionalidades del Perfil Chambeador
                            </h3>
                            <p class="mb-2">Chambitas le otorga una licencia limitada, no exclusiva y revocable para
                                utilizar el SaaS con el fin de:</p>
                            <ul class="list-disc pl-5 space-y-2 marker:text-yellow-500 mb-4">
                                <li>Postularse a "chambas" (proyectos o trabajos) publicadas por Clientes.</li>
                                <li>Recibir, aceptar o rechazar propuestas directas enviadas por Clientes.</li>
                                <li>Comunicarse con los Clientes a través del sistema de mensajería interno.</li>
                                <li>Calificar el desempeño y trato de los Clientes una vez finalizada la relación comercial.
                                </li>
                            </ul>

                            <h3 class="font-semibold text-gray-800 mt-4 mb-2">2.3. Naturaleza de la Relación Jurídica</h3>
                            <p class="mb-4"><strong>Cláusula de No Laboralidad:</strong> Chambitas es una plataforma de
                                intermediación tecnológica. Usted, como Chambeador, reconoce y acepta que <strong>no existe
                                    ninguna relación de subordinación, dependencia, ni vínculo laboral, patronal, de
                                    sociedad o agencia entre usted y Chambitas</strong>. Usted actúa como un contratista
                                independiente frente a los Clientes. Chambitas no retiene impuestos sobre la renta ni
                                contribuciones de seguridad social en su nombre, siendo esto su estricta y única
                                responsabilidad legal y fiscal.</p>

                            <h3 class="font-semibold text-gray-800 mt-4 mb-2">2.4. Obligaciones del Chambeador</h3>
                            <ul class="list-disc pl-5 space-y-2 marker:text-yellow-500 mb-4">
                                <li><strong>Veracidad:</strong> Proveer información real, comprobable y actualizada sobre
                                    sus habilidades y experiencia.</li>
                                <li><strong>Cumplimiento:</strong> Ejecutar las propuestas aceptadas con diligencia,
                                    profesionalismo y en los plazos acordados directamente con el Cliente.</li>
                            </ul>

                            <h3 class="font-semibold text-gray-800 mt-4 mb-2">2.5. Limitación de Responsabilidad</h3>
                            <p>Chambitas no garantiza un número mínimo de ofertas de trabajo ni el éxito de sus
                                postulaciones. Asimismo, <strong>Chambitas no se hace responsable por el impago,
                                    incumplimiento de contrato, daños o disputas derivadas de la relación directa entre el
                                    Cliente y el Chambeador</strong>. Cualquier conflicto deberá resolverse entre las partes
                                involucradas, aunque Chambitas podrá facilitar los registros de mensajería en caso de
                                disputa oficial, si la ley lo requiere.</p>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-10 h-10 rounded-lg bg-yellow-50 text-yellow-600 flex items-center justify-center flex-shrink-0 mt-1">
                            <i data-lucide="shield" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2">3. Política de Privacidad</h2>

                            <h3 class="font-semibold text-gray-800 mt-4 mb-2">3.1. Datos Personales Recabados</h3>
                            <p class="mb-2">Para el funcionamiento del SaaS, recopilamos:</p>
                            <ul class="list-disc pl-5 space-y-2 marker:text-yellow-500 mb-4">
                                <li><strong>Datos de Identificación y Contacto:</strong> Nombre completo, correo
                                    electrónico.</li>
                                <li><strong>Datos Profesionales:</strong> Habilidades, currículum, portafolio y
                                    certificaciones (si las proporciona).</li>
                                <li><strong>Datos de Interacción:</strong> Calificaciones recibidas y otorgadas, historial
                                    de postulaciones, ofertas aceptadas/rechazadas y contenido de mensajería.</li>
                                <li><strong>Datos Técnicos:</strong> Dirección IP, tipo de navegador, sistema operativo y
                                    logs de uso.</li>
                            </ul>

                            <h3 class="font-semibold text-gray-800 mt-4 mb-2">3.2. Finalidad del Tratamiento</h3>
                            <p class="mb-2">Sus datos son utilizados exclusivamente para:</p>
                            <ol class="list-decimal pl-5 space-y-2 marker:text-yellow-500 mb-4">
                                <li>Crear y gestionar su perfil de Chambeador.</li>
                                <li>Emparejar su perfil con ofertas de trabajo relevantes de los Clientes.</li>
                                <li>Permitir la comunicación entre las partes.</li>
                                <li>Mantener el sistema de reputación y calificaciones público dentro de la red.</li>
                            </ol>

                            <h3 class="font-semibold text-gray-800 mt-4 mb-2">3.3. Transferencia de Datos</h3>
                            <p>Al postularse o aceptar una oferta, usted consiente explícitamente que su perfil, nombre y
                                datos de contacto profesional sean compartidos con el Cliente correspondiente para fines de
                                ejecución del trabajo.</p>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-10 h-10 rounded-lg bg-yellow-50 text-yellow-600 flex items-center justify-center flex-shrink-0 mt-1">
                            <i data-lucide="cookie" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2">4. Política de Cookies</h2>
                            <p class="mb-4">Chambitas utiliza cookies y tecnologías similares para garantizar el
                                funcionamiento del SaaS y mejorar la experiencia del usuario.</p>
                            <ul class="list-disc pl-5 space-y-2 marker:text-yellow-500 mb-4">
                                <li><strong>Cookies Estrictamente Necesarias:</strong> Esenciales para mantener su sesión
                                    activa de forma segura mientras navega entre postulaciones y mensajes. No pueden
                                    desactivarse en nuestros sistemas.</li>
                                <li><strong>Cookies de Rendimiento y Análisis:</strong> Nos permiten contar las visitas y
                                    fuentes de tráfico para medir y mejorar el rendimiento de nuestra plataforma.</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-10 h-10 rounded-lg bg-yellow-50 text-yellow-600 flex items-center justify-center flex-shrink-0 mt-1">
                            <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2">5. Reglas de la Plataforma y Política de Uso
                                Aceptable</h2>
                            <p class="mb-4">Para garantizar un entorno seguro, profesional y confiable, todos los usuarios
                                bajo el perfil de "Chambeador" deben adherirse estrictamente a las siguientes normas de
                                conducta. Cualquier uso que afecte negativamente la imagen de Chambitas, la seguridad de la
                                red o la experiencia de otros usuarios será sancionado.</p>

                            <h3 class="font-semibold text-gray-800 mt-4 mb-2">5.1. Clasificación de Infracciones y Sanciones
                            </h3>
                            <p class="mb-4">Las violaciones a estas reglas se clasifican según su gravedad. Chambitas se
                                reserva el derecho de auditar mensajes, perfiles y reseñas en caso de reporte para aplicar
                                las siguientes medidas:</p>

                            <div class="bg-yellow-50 rounded-xl p-6 mb-6 border border-yellow-100">
                                <h4 class="font-bold text-yellow-800 mb-3 text-lg flex items-center gap-2">
                                    <i data-lucide="alert-circle" class="w-5 h-5"></i> A. Infracciones Moderadas
                                </h4>
                                <p class="mb-3 text-sm text-yellow-900">Conductas que alteran el orden y la convivencia
                                    profesional en la plataforma, pero que no constituyen un delito ni un riesgo extremo de
                                    seguridad.</p>

                                <p class="font-semibold text-yellow-800 mb-2 text-sm">Conductas incluidas:</p>
                                <ul class="list-disc pl-5 space-y-1 marker:text-yellow-500 mb-4 text-sm text-yellow-900">
                                    <li>Uso de lenguaje inapropiado, vulgaridades u obscenidades en descripciones de perfil,
                                        mensajes privados o reseñas.</li>
                                    <li>Envío de propuestas que contengan faltas de respeto leves o tono hostil.</li>
                                    <li>Comportamientos agresivos, impuntualidad extrema o falta de profesionalismo
                                        reportados y evidenciados por el Cliente durante la ejecución de un trabajo.</li>
                                    <li>Hacer spam (envío masivo de propuestas irrelevantes o repetitivas).</li>
                                </ul>

                                <p class="font-semibold text-yellow-800 mb-2 text-sm">Sanción aplicable:</p>
                                <ul class="list-disc pl-5 space-y-1 marker:text-yellow-500 text-sm text-yellow-900">
                                    <li><strong>1ª Ofensa:</strong> Suspensión temporal de la cuenta por 72 horas y
                                        advertencia formal.</li>
                                    <li><strong>2ª Ofensa:</strong> Suspensión temporal de 1 a 4 semanas, dependiendo de la
                                        evaluación del equipo de moderación.</li>
                                    <li><strong>3ª Ofensa:</strong> Ban permanente de la plataforma.</li>
                                </ul>
                            </div>

                            <div class="bg-red-50 rounded-xl p-6 mb-6 border border-red-100">
                                <h4 class="font-bold text-red-800 mb-3 text-lg flex items-center gap-2">
                                    <i data-lucide="x-octagon" class="w-5 h-5"></i> B. Infracciones Graves (Permanentemente
                                    Baneables)
                                </h4>
                                <p class="mb-3 text-sm text-red-900">Actos que violan la ley, representan un peligro para la
                                    comunidad, destruyen la confianza en el ecosistema SaaS o dañan irremediablemente la
                                    reputación de la Plataforma. Incurrir en cualquiera de estas faltas resultará en la
                                    expulsión inmediata y definitiva (Ban Permanente).</p>

                                <p class="font-semibold text-red-800 mb-2 text-sm">Conductas incluidas:</p>
                                <ul class="list-disc pl-5 space-y-2 marker:text-red-500 text-sm text-red-900 mb-4">
                                    <li><strong>Falsificación de documentos:</strong> Uso de identidad falsa, robo de
                                        portafolios, o alteración de credenciales, certificaciones o documentos oficiales.
                                    </li>
                                    <li><strong>Contenido Ilegal y Mercados Prohibidos:</strong> Promoción, venta o
                                        facilitación de sustancias ilegales, armas de fuego, explosivos, o la promoción de
                                        grupos delictivos y actividades ilícitas.</li>
                                    <li><strong>Servicios no autorizados:</strong> Ofrecimiento, solicitud o promoción de
                                        servicios sexuales, escoltas o pornografía.</li>
                                    <li><strong>Violencia y Odio:</strong> Envío de mensajes, propuestas o reseñas que
                                        contengan discursos de odio (discriminación por raza, género, religión, orientación
                                        sexual), amenazas de violencia física, acoso sistemático (stalking) o insultos
                                        graves y directos hacia un Cliente u otro usuario.</li>
                                    <li><strong>Fraude:</strong> Intentos de estafa, phishing, extorsión o manipulación del
                                        sistema de pagos de la plataforma.</li>
                                    <li><strong>Explotación de Vulnerabilidades Técnicas y Abuso del Sistema
                                            (Bugs):</strong> Queda estrictamente prohibido el descubrimiento, encubrimiento,
                                        aprovechamiento, explotación o manipulación de cualquier error de software, fallo de
                                        diseño, vulnerabilidad de seguridad o "bug" presente en la Plataforma. Esto abarca
                                        cualquier acción destinada a:
                                        <ul class="list-disc pl-5 mt-2 space-y-1">
                                            <li><strong>Beneficio Propio o Enriquecimiento Ilícito:</strong> Utilizar fallos
                                                para eludir el pago de comisiones, alterar artificialmente el sistema de
                                                calificaciones, acceder a funciones de pago sin autorización, o manipular el
                                                algoritmo de visibilidad de propuestas.</li>
                                            <li><strong>Daño a Terceros:</strong> Comprometer la información, los fondos o
                                                la experiencia de uso de los Clientes u otros Chambeadores.</li>
                                            <li><strong>Daño a la Infraestructura de Chambitas:</strong> Sobrecargar,
                                                desestabilizar o dañar los servidores, bases de datos o la integridad
                                                operativa del SaaS (incluyendo, de manera enunciativa, ataques de denegación
                                                de servicio, inyección de código, scraping no autorizado o ingeniería
                                                inversa).</li>
                                        </ul>
                                    </li>
                                </ul>

                                <p class="font-semibold text-red-800 mb-2 text-sm">Sanción aplicable:</p>
                                <p class="text-sm text-red-900">Esta conducta se clasifica bajo la política de Tolerancia
                                    Cero. Su detección resultará en el Ban Permanente e inmediato de la cuenta infractora,
                                    la retención definitiva de cualquier fondo o saldo pendiente en la Plataforma, y la
                                    anulación de contratos activos. Asimismo, Chambitas se reserva el derecho absoluto de
                                    ejercer las acciones legales (civiles y penales) correspondientes por daños, perjuicios
                                    y delitos informáticos ante las autoridades competentes.</p>
                            </div>

                            <h3 class="font-semibold text-gray-800 mt-6 mb-2">5.2. Política de Apelaciones</h3>
                            <p class="mb-4">Chambitas reconoce que pueden existir malentendidos o reportes malintencionados.
                                Por ello, se establece el siguiente proceso de resolución:</p>

                            <div class="space-y-4">
                                <div>
                                    <h4 class="font-semibold text-gray-800 mb-1 flex items-center gap-2">
                                        <i data-lucide="refresh-cw" class="w-4 h-4 text-blue-500"></i> Situaciones
                                        Apelables:
                                    </h4>
                                    <p class="text-gray-700 text-sm pl-6 mb-2">Los Chambeadores podrán apelar las
                                        suspensiones temporales derivadas de Infracciones Moderadas (ej. un reporte de
                                        comportamiento agresivo que el Chambeador considere falso o injustificado por parte
                                        del Cliente).</p>
                                    <p class="text-gray-700 text-sm pl-6">El usuario tendrá un plazo de 5 días hábiles desde
                                        la notificación de suspensión para enviar pruebas (capturas de pantalla, correos,
                                        registros de trabajo) al equipo de soporte. La decisión del equipo de moderación
                                        tras revisar la apelación será definitiva.</p>
                                </div>

                                <div>
                                    <h4 class="font-semibold text-gray-800 mb-1 flex items-center gap-2">
                                        <i data-lucide="shield-alert" class="w-4 h-4 text-red-500"></i> Situaciones NO
                                        Apelables (Tolerancia Cero):
                                    </h4>
                                    <p class="text-gray-700 text-sm pl-6">No existe derecho de apelación para cuentas
                                        suspendidas por Infracciones Graves. Si la plataforma detecta falsificación de
                                        identidad comprobada, discursos de odio, promoción de servicios sexuales o venta de
                                        artículos ilegales, la cuenta será clausurada irreversiblemente, los fondos
                                        pendientes podrían ser retenidos para investigaciones legales, y los datos del
                                        usuario podrán ser puestos a disposición de las autoridades competentes si la ley lo
                                        requiere.</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </section>

                <section>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-10 h-10 rounded-lg bg-yellow-50 text-yellow-600 flex items-center justify-center flex-shrink-0 mt-1">
                            <i data-lucide="shield-off" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2">6. Deslinde y Limitación de Responsabilidades
                                (Exención de Responsabilidad)</h2>
                            <p class="mb-4">Al utilizar los servicios de la plataforma SaaS Chambitas, el usuario en su
                                calidad de "Chambeador" comprende, reconoce y acepta expresamente las siguientes
                                limitaciones de responsabilidad, las cuales son fundamentales para la provisión del
                                servicio:</p>

                            <h3 class="font-semibold text-gray-800 mt-4 mb-2">6.1. Naturaleza del Servicio y Relación entre
                                Usuarios</h3>
                            <p class="mb-2">Chambitas actúa de manera exclusiva como un intermediario tecnológico y
                                proveedor de software (SaaS) diseñado para facilitar la conexión, comunicación y gestión de
                                proyectos entre Clientes y Chambeadores. En consecuencia, Chambitas no es parte de ningún
                                contrato, acuerdo o relación comercial, laboral o de prestación de servicios que se
                                formalice entre los usuarios.</p>

                            <p class="mb-2">Chambitas se deslinda de toda responsabilidad derivada de:</p>
                            <ul class="list-disc pl-5 space-y-2 marker:text-yellow-500 mb-4">
                                <li>El incumplimiento de contratos, acuerdos de confidencialidad (NDA) o plazos pactados
                                    entre el Cliente y el Chambeador.</li>
                                <li>La falta de pago, retención injustificada de fondos o fraudes perpetrados por el Cliente
                                    en contra del Chambeador.</li>
                                <li>La legalidad, moralidad o seguridad de las "chambas" o proyectos publicados por los
                                    Clientes.</li>
                            </ul>

                            <h3 class="font-semibold text-gray-800 mt-6 mb-2">6.2. Provisión del Servicio "Tal Cual" (As Is)
                            </h3>
                            <p class="mb-4">La plataforma, sus herramientas y funciones se proporcionan "tal cual" y "según
                                disponibilidad". Chambitas no otorga ninguna garantía, explícita o implícita, respecto a la
                                idoneidad del SaaS para un propósito particular, la obtención de ganancias, o la generación
                                de un volumen específico de ofertas de trabajo para el Chambeador.</p>

                            <h3 class="font-semibold text-gray-800 mt-6 mb-2">6.3. Fallas Técnicas y Disponibilidad de la
                                Plataforma</h3>
                            <p class="mb-2">Chambitas realiza sus mejores esfuerzos para mantener el SaaS operativo, seguro
                                y libre de errores; sin embargo, no garantiza el acceso ininterrumpido al sistema. Chambitas
                                no será responsable por daños, pérdidas de oportunidades de trabajo o lucro cesante
                                resultantes de:</p>
                            <ul class="list-disc pl-5 space-y-2 marker:text-yellow-500 mb-4">
                                <li>Caídas del servidor, mantenimiento programado o fallas en la infraestructura de red.
                                </li>
                                <li>Errores en el código (bugs), pérdida de datos o fallos en el sistema de mensajería y
                                    postulaciones.</li>
                                <li>Ciberataques, hackeos, vulneraciones de seguridad o la propagación de virus maliciosos a
                                    través de archivos adjuntos compartidos por los Clientes.</li>
                            </ul>

                            <h3 class="font-semibold text-gray-800 mt-6 mb-2">6.4. Daños Indirectos y Lucro Cesante</h3>
                            <p class="mb-4">En la máxima medida permitida por la legislación aplicable (incluyendo el Código
                                de Comercio y el Código Civil Federal de México), en ningún caso Chambitas, sus directores,
                                empleados, socios o agentes serán responsables por daños indirectos, incidentales,
                                punitivos, especiales o consecuentes; incluyendo, de manera enunciativa, la pérdida de
                                beneficios, pérdida de datos, daño a la reputación o interrupción del negocio derivados del
                                uso o la incapacidad de usar la plataforma.</p>

                        <div class="w-10 h-10 rounded-lg bg-red-50 text-red-600 flex items-center justify-center flex-shrink-0 mt-8">
                            <i data-lucide="shield-alert" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2 mt-4">6. Infracciones y Causales de Suspensión</h2>
                            <p class="mb-4">Para proteger a nuestra comunidad, Chambitas puede suspender tu cuenta permanentemente o emitir "Strikes" (3 Strikes resultan en cierre) si violas nuestras políticas. A continuación las cláusulas principales:</p>
                            
                            <div class="space-y-4">
                                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                                    <h3 class="font-bold text-gray-900 text-sm mb-1">Cláusula 6.1: Suplantación de Identidad y Fraude KYC</h3>
                                    <p class="text-sm text-gray-600">Usar documentos falsos o la cuenta de un tercero para operar en la plataforma. Ésta falta resulta en un baneo INMEDIATO y permanente.</p>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                                    <h3 class="font-bold text-gray-900 text-sm mb-1">Cláusula 6.2: Acoso o Conducta Inapropiada</h3>
                                    <p class="text-sm text-gray-600">Tratar de forma irrespetuosa, amenazante o acosar al cliente antes, durante o después del servicio. Incluye cualquier tipo de agresión física o verbal.</p>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                                    <h3 class="font-bold text-gray-900 text-sm mb-1">Cláusula 6.3: Daño a la Propiedad e Incumplimiento</h3>
                                    <p class="text-sm text-gray-600">No presentarse reiteradamente a los servicios pactados o causar daños intencionales a la propiedad del cliente durante la ejecución de tu trabajo.</p>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                                    <h3 class="font-bold text-gray-900 text-sm mb-1">Cláusula 6.4: Cobros Abusivos y Subcontratación</h3>
                                    <p class="text-sm text-gray-600">Intimidar para cobrar tarifas exageradas al llegar al sitio o enviar a terceros anónimos/no registrados a hacer el trabajo en tu lugar.</p>
                                </div>
                            </div>
                            
                            <h3 class="font-semibold text-gray-800 mt-6 mb-2">6.5. Límite Máximo de Responsabilidad</h3>
                            <p class="mb-4">En caso de que una autoridad jurisdiccional competente determine que Chambitas
                                tiene algún grado de responsabilidad frente al Chambeador por eventos ocurridos dentro de la
                                plataforma, la responsabilidad total y acumulada de Chambitas se limitará estrictamente a la
                                cantidad que el Chambeador haya pagado a la plataforma por concepto de comisiones o
                                suscripciones durante los tres (3) meses inmediatamente anteriores al evento que originó el
                                reclamo, o en su defecto, a la cantidad de $500.00 MXN (Quinientos pesos mexicanos), lo que
                                resulte menor.</p>

                            <h3 class="font-semibold text-gray-800 mt-6 mb-2">6.6. Aceptación Final</h3>
                            <p class="mb-4">El uso continuo de la plataforma constituye la aceptación total y sin reservas
                                de este deslinde de responsabilidades, de las reglas de uso aceptable, de la política de
                                privacidad y de la totalidad de los Términos y Condiciones aquí expuestos. Si el Chambeador
                                no está de acuerdo con cualquiera de las disposiciones de este documento legal, su único y
                                exclusivo recurso es suspender inmediatamente el uso de la plataforma Chambitas y solicitar
                                la eliminación de su cuenta.</p>
                        </div>
                    </div>
                </section>

            </div>

            <div class="mt-12 pt-8 border-t border-gray-100 flex justify-center">
                @if(Auth::check())
                <a href="{{ Auth::user()->id_rol == 2 ? route('chambeador.dashboard') : url('/') }}" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-xl shadow-lg transition transform hover:-translate-y-1">
                    Entendido, Ir a mi Panel
                </a>
                @else
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('register.chambeador') }}" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-xl shadow-lg transition transform hover:-translate-y-1">
                    Entendido, Volver Atrás
                </a>
                @endif
            </div>

            <div class="mt-4 text-center">
                 <a href="{{ route('landing.chambeador') }}" class="text-sm text-gray-400 hover:text-yellow-600 font-medium">Volver a la Página Principal</a>
            </div>

        </div>
    </div>
@endsection