@extends('layouts.guest')

@section('title', 'Chambitas - Encuentra Proveedores')

@push('styles')
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .bg-chambitas-yellow {
            background-color: #FBBF24;
        }

        .bg-chambitas-blue {
            background-color: #2563EB;
        }

        .bg-chambitas-tan {
            background-color: #4E5EA599;
        }

        /* Efectos de hover para botones */
        button:hover,
        a[class*="bg-blue"]:hover,
        a[class*="bg-chambitas"]:hover,
        a[class*="bg-red"]:hover,
        a[class*="bg-gray"]:hover,
        a[class*="bg-yellow"]:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }

        button,
        a[class*="bg-"] {
            transition: all 0.3s ease;
        }

        /* Efectos hover para tarjetas de características */
        .feature-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .feature-card-white {
            transition: all 0.4s ease;
        }

        .feature-card-white:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px rgba(251, 191, 36, 0.4), 0 0 40px rgba(251, 191, 36, 0.3);
            background: linear-gradient(135deg, #FBBF24 0%, #F59E0B 100%);
            border-color: transparent;
        }

        .feature-card-yellow:hover {
            transform: translateY(-12px) scale(1.05);
            box-shadow: 0 25px 50px rgba(251, 191, 36, 0.4), 0 0 40px rgba(251, 191, 36, 0.3), 0 0 60px rgba(251, 191, 36, 0.2);
            background: linear-gradient(135deg, #FBBF24 0%, #FCD34D 100%);
            border: 3px solid rgba(59, 130, 246, 0.5);
        }

        .feature-card-white:hover h3 {
            color: #1E3A8A !important;
        }

        .feature-card-white:hover .w-16 {
            background-color: #1E3A8A !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .feature-card-white:hover .w-16 i {
            stroke: #ffffff !important;
        }

        .dark .feature-card-white {
            background-color: #1e293b;
            border-color: #334155;
        }

        .dark .feature-card-white h3 {
            color: #f8fafc;
        }

        .dark .feature-card-white p {
            color: #94a3b8;
        }

        .feature-card-yellow:hover h3 {
            color: #1E3A8A;
            text-shadow: 0 2px 10px rgba(30, 58, 138, 0.3);
        }

        /* Dark mode step cards */
        .dark .step-card-yellow {
            background-color: #1e293b;
            border-color: #334155;
        }

        .dark .step-card-yellow .step-title {
            color: #f8fafc;
        }

        .dark .step-card-yellow .step-description {
            color: #cbd5e1;
        }

        .dark .step-card-yellow i {
            color: #fbbf24;
            opacity: 0.3;
        }

        /* Efectos hover para pasos de uso */
        .step-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .step-card .step-title {
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .step-card .step-description {
            opacity: 0;
            max-height: 0;
            transition: opacity 0.4s ease, max-height 0.4s ease, transform 0.4s ease;
            transform: translateY(10px);
        }

        .step-card:hover .step-title {
            opacity: 0;
            transform: translateY(-10px);
        }

        .step-card:hover .step-description {
            opacity: 1;
            max-height: 200px;
            transform: translateY(0);
        }

        .step-card-gray:hover {
            background: linear-gradient(135deg, #E5E7EB 0%, #D1D5DB 100%);
            box-shadow: 0 10px 30px rgba(107, 114, 128, 0.3), 0 0 20px rgba(107, 114, 128, 0.2);
            transform: translateY(-4px);
        }

        .step-card-yellow {
            background: #ffffff;
            border: 1px solid #e5e7eb;
        }

        .step-card-yellow:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
            transform: translateY(-6px);
            border: 2px solid #FBBF24;
        }

        /* Safe Area Utilities if app.css is not loaded */
        .pt-safe {
            padding-top: env(safe-area-inset-top, 24px);
        }

        .pb-safe {
            padding-bottom: env(safe-area-inset-bottom, 20px);
        }
    </style>
@endpush

@section('content')
    <div class="bg-white text-gray-900 pb-safe dark:bg-slate-900 dark:text-slate-100 transition-colors duration-300">
        <!-- Header / Navbar -->
        <header class="bg-white px-6 md:px-12 flex items-center justify-between sticky-header shadow-sm dark:bg-slate-900 dark:border-b dark:border-slate-800">
            <div class="flex items-center gap-2">
                <!-- Mockup Logo -->
                <div class="flex flex-col items-start leading-none">
                    <div
                        class="w-10 h-10 bg-yellow-500 rounded-full flex items-center justify-center text-white font-bold text-xs text-center p-1 mb-1">
                        CH
                    </div>
                </div>
                <div class="flex flex-col">
                    <span class="font-black text-gray-900 leading-none dark:text-white">CHAMBITAS</span>
                    <span class="text-[0.65rem] font-bold text-gray-500 uppercase tracking-widest leading-none dark:text-slate-400">Soy
                        Chambeador</span>
                </div>
            </div>

            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-600 dark:text-slate-400">
                <a href="#" class="bg-yellow-500 text-black px-4 py-1 rounded-md font-bold dark:bg-yellow-600">Inicio</a>
                <a href="{{ route('welcome') }}" class="text-blue-600 font-bold hover:text-blue-800 transition dark:text-blue-400 dark:hover:text-blue-300">Soy
                    Cliente</a>
                <a href="#como-usar" class="hover:text-blue-600 transition dark:hover:text-blue-400">Como usar Chambitas</a>
                <a href="#nosotros" class="hover:text-blue-600 transition dark:hover:text-blue-400">Nosotros</a>
                <a href="#" class="hover:text-blue-600 transition dark:hover:text-blue-400">Descargar la app</a>
            </nav>

            <div class="md:hidden">
                <button id="mobile-menu-btn" class="text-gray-600 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
            </div>
        </header>

        <!-- Mobile Menu (Hidden by default) -->
        <div id="mobile-menu"
            class="hidden md:hidden bg-white border-t border-gray-100 absolute top-16 left-0 w-full z-40 shadow-lg dark:bg-slate-900 dark:border-slate-800">
            <nav class="flex flex-col p-4 space-y-3 font-medium text-gray-600 dark:text-slate-400">
                <a href="#" class="hover:text-blue-600 dark:hover:text-blue-400">Inicio</a>
                <a href="{{ route('welcome') }}" class="text-blue-600 font-bold hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">Soy Cliente</a>
                <a href="#como-usar" class="hover:text-blue-600 dark:hover:text-blue-400">Como usar Chambitas</a>
                <a href="#nosotros" class="hover:text-blue-600 dark:hover:text-blue-400">Nosotros</a>
                <button id="install-app-btn"
                    class="bg-blue-600 text-white px-4 py-2 rounded-md font-bold text-center block w-full mt-2 dark:bg-blue-500">
                    Descargar la App
                </button>
            </nav>
        </div>

        <!-- Hero Section -->
        <section class="bg-chambitas-yellow relative overflow-hidden dark:bg-slate-950">
            <div class="container mx-auto px-6 py-16 md:py-24 flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 z-10">
                    <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-6 tracking-tight">CHAMBITAS</h1>
                    <p class="text-white text-lg md:text-xl max-w-md mb-10 leading-relaxed">
                        Encuentra proveedores verificados cerca de ti, plomería, electricidad, carpintería y más de 15
                        categorías de servicios.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('login.chambeador') }}"
                            class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-full shadow-lg transition transform hover:-translate-y-1 text-center">
                            INICIAR SESIÓN
                        </a>
                        <a href="{{ route('register.chambeador') }}"
                            class="px-8 py-3 bg-white text-yellow-600 font-bold rounded-full shadow-lg hover:bg-gray-100 transition transform hover:-translate-y-1 text-center">
                            CREAR CUENTA
                        </a>
                    </div>
                </div>

                <div class="md:w-1/2 mt-12 md:mt-0 relative flex flex-col items-center justify-center">
                    <!-- Decorative Elements -->
                    <div class="absolute top-0 right-0 w-64 h-64 bg-orange-400 rounded-3xl rotate-12 opacity-50 -z-0 dark:bg-orange-950/30"></div>
                    <div class="absolute bottom-10 left-10 w-48 h-48 bg-orange-500 rounded-3xl -rotate-6 opacity-30 -z-0 dark:bg-orange-900/20">
                    </div>

                    <!-- Hero Image (Worker) -->
                    <div class="relative z-10 mb-6">
                        <img src="{{ asset('images/trabajador-hero.png') }}" alt="Trabajador con casco"
                            class="rounded-2xl shadow-2xl w-full max-w-sm border-8 border-white/20">
                    </div>

                    <!-- Small Role Buttons (Under Image) -->


                </div>
            </div>
        </section>

        <!-- Why Choose Us Section -->
        <section class="bg-gray-200 py-20 dark:bg-slate-800">
            <div class="container mx-auto px-6">
                <h2 class="text-3xl md:text-4xl font-bold text-center text-black mb-16 dark:text-white">¿Por qué elegir Chambitas?</h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Card 1 -->
                    <div
                        class="feature-card feature-card-white bg-white rounded-2xl p-8 shadow-xl flex flex-col items-center text-center cursor-pointer">
                        <h3 class="text-xl font-bold mb-4 transition-colors duration-300">Proveedores Verificados</h3>
                        <p class="text-gray-600 text-sm mb-8">
                            Todos nuestros profesionales pasan por un riguroso proceso de validación de identidad y
                            antecedentes para tu tranquilidad.
                        </p>
                        <div class="w-16 h-16 bg-yellow-100 rounded-md mt-auto flex items-center justify-center text-yellow-600 dark:bg-yellow-900/30">
                            <i data-lucide="shield-check" class="w-8 h-8"></i>
                        </div>
                    </div>

                    <!-- Card 2 (Highlighted) -->
                    <div
                        class="feature-card feature-card-white bg-white rounded-2xl p-8 shadow-xl flex flex-col items-center text-center transform md:-translate-y-4 border-4 border-gray-100 cursor-pointer">
                        <h3 class="text-xl font-bold mb-4 transition-colors duration-300">Búsqueda Inteligente</h3>
                        <p class="text-gray-600 text-sm mb-8">
                            Todos nuestros profesionales pasan por un riguroso proceso de validación de identidad y
                            antecedentes para tu tranquilidad.
                        </p>
                        <div class="w-16 h-16 bg-yellow-100 rounded-md mt-auto flex items-center justify-center text-yellow-600 dark:bg-yellow-900/30">
                            <i data-lucide="search" class="w-8 h-8"></i>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div
                        class="feature-card feature-card-white bg-white rounded-2xl p-8 shadow-xl flex flex-col items-center text-center cursor-pointer dark:bg-slate-900 border dark:border-slate-800">
                        <h3 class="text-xl font-bold mb-4 transition-colors duration-300 dark:text-white">Reseñas auténticas</h3>
                        <p class="text-gray-600 text-sm mb-8 dark:text-slate-400">
                            Todos nuestros profesionales pasan por un riguroso proceso de validación de identidad y
                            antecedentes para tu tranquilidad.
                        </p>
                        <div class="w-16 h-16 bg-yellow-100 rounded-md mt-auto flex items-center justify-center text-yellow-600 dark:bg-yellow-900/30">
                            <i data-lucide="star" class="w-8 h-8"></i>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- How to use Section -->
        <section id="como-usar" class="bg-chambitas-yellow py-20 dark:bg-slate-950">
            <div class="container mx-auto px-6">
                <h2 class="text-3xl md:text-4xl font-bold text-center text-black mb-16 dark:text-yellow-500">¿Como usar Chambitas?</h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Step 1: Crear una cuenta -->
                    <div
                        class="step-card step-card-yellow rounded-lg p-6 h-40 flex items-center justify-center cursor-pointer shadow-lg">
                        <span class="step-title text-blue-900 font-bold text-lg text-center">Crear una cuenta</span>
                        <p
                            class="step-description text-blue-900 font-medium text-sm leading-relaxed px-2 text-center absolute">
                            Registra tu información básica y elige tu rol: chambeador o cliente.
                        </p>
                        <i data-lucide="user"
                            class="absolute bottom-4 right-4 w-10 h-10 text-blue-900 opacity-20 hover:opacity-100 transition-opacity"></i>
                    </div>

                    <!-- Step 2: Información necesaria (Highlighted/Expanded) -->
                    <div
                        class="step-card step-card-yellow rounded-lg p-6 h-40 flex items-center justify-center cursor-pointer shadow-lg">
                        <span class="step-title text-blue-900 font-bold text-lg text-center">Información necesaria</span>
                        <p
                            class="step-description text-blue-900 font-medium text-sm leading-relaxed px-2 text-center absolute">
                            Para la creación de una cuenta, es necesario tener en cuenta la siguiente información para la
                            creación de tu cuenta en chambitas.
                        </p>
                        <i data-lucide="file-text"
                            class="absolute bottom-4 right-4 w-10 h-10 text-blue-900 opacity-20 hover:opacity-100 transition-opacity"></i>
                    </div>

                    <!-- Step 3: Verificación -->
                    <div
                        class="step-card step-card-yellow rounded-lg p-6 h-40 flex items-center justify-center cursor-pointer shadow-lg">
                        <span class="step-title text-blue-900 font-bold text-lg text-center">Verificación</span>
                        <p
                            class="step-description text-blue-900 font-medium text-sm leading-relaxed px-2 text-center absolute">
                            Valida tu identidad con documentos oficiales para garantizar seguridad.
                        </p>
                        <i data-lucide="check"
                            class="absolute bottom-4 right-4 w-10 h-10 text-blue-900 opacity-20 hover:opacity-100 transition-opacity"></i>
                    </div>

                    <!-- Step 4: Solicitud de trabajo -->
                    <div
                        class="step-card step-card-yellow rounded-lg p-6 h-40 flex items-center justify-center cursor-pointer shadow-lg">
                        <span class="step-title text-blue-900 font-bold text-lg text-center">Solicitud de trabajo</span>
                        <p
                            class="step-description text-blue-900 font-medium text-sm leading-relaxed px-2 text-center absolute">
                            Busca servicios cercanos o publica tu oferta para que clientes te encuentren.
                        </p>
                        <i data-lucide="briefcase"
                            class="absolute bottom-4 right-4 w-10 h-10 text-blue-900 opacity-20 hover:opacity-100 transition-opacity"></i>
                    </div>

                    <!-- Step 5: Aceptación de trabajo -->
                    <div
                        class="step-card step-card-yellow rounded-lg p-6 h-40 flex items-center justify-center cursor-pointer shadow-lg">
                        <span class="step-title text-blue-900 font-bold text-lg text-center">Aceptación de trabajo</span>
                        <p
                            class="step-description text-blue-900 font-medium text-sm leading-relaxed px-2 text-center absolute">
                            Revisa propuestas, negocia detalles y acepta el trabajo que mejor se ajuste.
                        </p>
                        <i data-lucide="list-checks"
                            class="absolute bottom-4 right-4 w-10 h-10 text-blue-900 opacity-20 hover:opacity-100 transition-opacity"></i>
                    </div>

                    <!-- Step 6: Cambio de roles -->
                    <div
                        class="step-card step-card-yellow rounded-lg p-6 h-40 flex items-center justify-center cursor-pointer shadow-lg dark:bg-slate-900 dark:border-slate-800">
                        <span class="step-title text-blue-900 font-bold text-lg text-center dark:text-slate-200">Cambio de cuenta</span>
                        <p
                            class="step-description text-blue-900 font-medium text-sm leading-relaxed px-2 text-center absolute dark:text-slate-400">
                            Alterna entre ofrecer y solicitar servicios según tus necesidades.
                        </p>
                        <i data-lucide="refresh-cw"
                            class="absolute bottom-4 right-4 w-10 h-10 text-blue-900 opacity-20 hover:opacity-100 transition-opacity dark:text-yellow-500 dark:opacity-30"></i>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Us Section -->
        <section id="nosotros" class="bg-gray-100 py-16 dark:bg-slate-800">
            <div class="container mx-auto px-6">
                <h2 class="text-3xl md:text-4xl font-bold text-center text-black mb-4 dark:text-white">Acerca de Nosotros</h2>
                <div class="w-24 h-1 bg-chambitas-yellow mx-auto mb-12 dark:bg-yellow-500"></div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-6xl mx-auto">
                    <!-- Left Column - Company Description -->
                    <div class="bg-white rounded-lg p-8 shadow-lg dark:bg-slate-900 dark:border dark:border-slate-700">
                        <h3 class="text-2xl font-bold text-gray-800 mb-6 dark:text-white">Transformando el trabajo independiente en México
                        </h3>
                        <div class="space-y-4 text-gray-700 text-sm leading-relaxed dark:text-slate-300">
                            <p>
                                En Chambitas, creemos que el talento no debería tener barreras y que encontrar profesionales
                                adecuados para tus proyectos debería ser algo sencillo, seguro y eficiente.
                            </p>
                            <p>
                                Nacimos como una solución tecnológica diseñada específicamente para el ecosistema freelance,
                                con el objetivo de profesionalizar la manera en que se ofrecen y contratan servicios. Ya sea
                                que necesites un experto para un proyecto técnico o seas un profesional buscando expandir tu
                                cartera de clientes, Chambitas es el puente que conecta ambas puntas de la cadena
                                productiva.
                            </p>
                            <p class="font-semibold text-gray-900 mt-6 dark:text-yellow-500">Nuestra Misión</p>
                            <p>
                                Facilitar el crecimiento profesional y económico de los trabajadores independientes mediante
                                una plataforma integral que centraliza la gestión de tareas, la comunicación efectiva y la
                                seguridad en cada transacción.
                            </p>
                        </div>
                    </div>

                    <!-- Right Column - What Makes Us Different -->
                    <div class="bg-chambitas-yellow rounded-lg p-8 shadow-lg dark:bg-slate-950 dark:border dark:border-yellow-600/30">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6 dark:text-yellow-500">¿Qué nos hace diferentes?</h3>
                        <div class="space-y-6">
                            <!-- Enfoque en la Agilidad -->
                            <div>
                                <h4 class="font-bold text-gray-900 mb-2 dark:text-yellow-600">• Enfoque en la Agilidad:</h4>
                                <p class="text-gray-800 text-sm leading-relaxed dark:text-slate-400">
                                    Nuestra plataforma está diseñada para que la gestión de proyectos (o "chambitas")
                                    freelance sea rápida y sin burocracia innecesaria.
                                </p>
                            </div>

                            <!-- Talento Curado -->
                            <div>
                                <h4 class="font-bold text-gray-900 mb-2 dark:text-yellow-600">• Talento Curado:</h4>
                                <p class="text-gray-800 text-sm leading-relaxed dark:text-slate-400">
                                    Fomentamos una comunidad de confianza donde la calidad del trabajo y la profesionalidad
                                    de los usuarios está en primera prioridad.
                                </p>
                            </div>

                            <!-- Innovación Local -->
                            <div>
                                <h4 class="font-bold text-gray-900 mb-2 dark:text-yellow-600">• Innovación Local:</h4>
                                <p class="text-gray-800 text-sm leading-relaxed dark:text-slate-400">
                                    Entendemos las dinámicas del mercado laboral y adaptamos nuestras herramientas (desde el
                                    diseño de base de datos hasta la interfaz de usuario) para ofrecer una experiencia
                                    superior.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <footer class="bg-gray-800 text-white py-8 text-center text-sm dark:bg-slate-950 dark:border-t dark:border-slate-800">
            <div class="flex justify-center gap-6 mb-4">
                <a href="{{ route('legal.terminos-chambeador') }}" class="hover:text-yellow-400 transition dark:text-slate-400 dark:hover:text-yellow-500">Términos y
                    Condiciones</a>
                <a href="{{ route('legal.privacidad') }}" class="hover:text-yellow-400 transition dark:text-slate-400 dark:hover:text-yellow-500">Política de Privacidad</a>
            </div>
            <p class="dark:text-slate-500">&copy; 2025 Chambitas. Todos los derechos reservados.</p>
        </footer>
    </div>
@endsection

@push('scripts')
    <script>
        lucide.createIcons();

        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });



        // PWA Install Prompt
        let deferredPrompt;
        const installBtn = document.getElementById('install-app-btn');

        window.addEventListener('beforeinstallprompt', (e) => {
            // Prevent Chrome 67 and earlier from automatically showing the prompt
            e.preventDefault();
            // Stash the event so it can be triggered later.
            deferredPrompt = e;
            console.log('beforeinstallprompt fired');
        });

        installBtn.addEventListener('click', (e) => {
            if (deferredPrompt) {
                // Show the prompt
                deferredPrompt.prompt();
                // Wait for the user to respond to the prompt
                deferredPrompt.userChoice.then((choiceResult) => {
                    if (choiceResult.outcome === 'accepted') {
                        console.log('User accepted the A2HS prompt');
                    } else {
                        console.log('User dismissed the A2HS prompt');
                    }
                    deferredPrompt = null;
                });
            } else {
                console.log('Installation prompt not available');
                alert('Para instalar esta app: \n1. Abre el menú del navegador (3 puntos). \n2. Selecciona "Instalar aplicación" o "Agregar a pantalla de inicio".');
            }
        });
    </script>
@endpush