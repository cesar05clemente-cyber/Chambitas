<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación de Identidad - Chambitas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .bg-chambitas-yellow {
            background-color: #FBBF24;
        }
    </style>
</head>

<body class="bg-white min-h-screen flex items-center justify-center p-4">

    <!-- Container -->
    <div class="bg-chambitas-yellow w-full max-w-2xl rounded-3xl shadow-2xl p-8 md:p-12 relative overflow-hidden">

        <!-- Decoration Circle -->
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>

        <!-- Title -->
        <div class="text-center mb-8">
            <h1 class="text-3xl md:text-4xl font-black text-white mb-2 tracking-tight">
                Verifica tu Identidad
            </h1>
            <p class="text-white/90 text-sm md:text-base font-medium">
                Para mantener la seguridad de la comunidad, necesitamos validar quién eres.
            </p>
        </div>

        <form class="space-y-6">

            <!-- Document Type Selection -->
            <div class="space-y-2">
                <label class="block text-gray-800 font-bold ml-1">Tipo de documento</label>
                <div class="relative">
                    <select
                        class="w-full px-4 py-3 bg-white rounded-xl border-none focus:ring-2 focus:ring-blue-500 outline-none shadow-sm appearance-none cursor-pointer text-gray-700">
                        <option value="" disabled selected>Selecciona un documento</option>
                        <option value="ine">INE / IFE</option>
                        <option value="passport">Pasaporte</option>
                        <option value="license">Licencia de Conducir</option>
                    </select>
                    <i data-lucide="chevron-down"
                        class="absolute right-4 top-3.5 w-5 h-5 text-gray-500 pointer-events-none"></i>
                </div>
            </div>

            <!-- Drag & Drop Zone -->
            <div class="space-y-2">
                <label class="block text-gray-800 font-bold ml-1">Sube una foto clara</label>
                <div
                    class="border-3 border-dashed border-white/40 bg-white/10 rounded-2xl p-8 text-center hover:bg-white/20 transition-colors cursor-pointer group">
                    <div class="flex flex-col items-center justify-center space-y-3">
                        <div class="bg-white p-3 rounded-full shadow-md group-hover:scale-110 transition-transform">
                            <i data-lucide="upload-cloud" class="w-8 h-8 text-blue-600"></i>
                        </div>
                        <div class="text-white">
                            <span class="font-bold">Haz clic para subir</span> o arrastra tu archivo aquí
                        </div>
                        <p class="text-xs text-white/70">
                            PNG, JPG o PDF (Máx. 5MB)
                        </p>
                    </div>
                    <input type="file" class="hidden">
                </div>
            </div>

            <!-- Info Alert -->
            <div class="bg-blue-600/10 border border-blue-600/20 rounded-xl p-4 flex items-start gap-3">
                <i data-lucide="shield-check" class="w-6 h-6 text-blue-800 flex-shrink-0 mt-0.5"></i>
                <p class="text-sm text-blue-900 font-medium leading-relaxed">
                    Tus documentos son encriptados y solo se utilizan para verificar tu identidad. No compartimos esta
                    información con terceros.
                </p>
            </div>

            <!-- Submit Button -->
            <div class="pt-4 flex justify-center">
                <button type="button" onclick="alert('Documentos enviados para revisión (Simulación)')"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-black py-3.5 px-12 rounded-xl shadow-xl transform active:scale-95 transition-all text-lg flex items-center gap-2">
                    Enviar para revisión
                    <i data-lucide="arrow-right" class="w-5 h-5"></i>
                </button>
            </div>

        </form>

        <!-- Back Link -->
        <div class="text-center mt-6">
            <a href="{{ route('welcome') }}"
                class="text-sm font-bold text-gray-800 hover:text-white transition opacity-80 hover:opacity-100 flex items-center justify-center gap-1">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Volver al inicio
            </a>
        </div>

    </div>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>