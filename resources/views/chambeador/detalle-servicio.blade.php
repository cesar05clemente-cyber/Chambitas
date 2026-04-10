@extends('layouts.chambeador')

@section('title', 'Detalle del Servicio')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header Navigation -->
        <div class="mb-6">
            @php
                $backUrl = request('from') === 'mis-trabajos'
                    ? route('chambeador.mis-trabajos')
                    : route('chambeador.servicios', ['cat' => request('cat')]);
            @endphp
            <a href="{{ $backUrl }}"
                class="inline-flex items-center text-gray-500 hover:text-gray-700 transition-colors dark:text-slate-400 dark:hover:text-slate-200">
                <i data-lucide="arrow-left" class="w-5 h-5 mr-1"></i>
                {{ request('from') === 'mis-trabajos' ? 'Volver a mis trabajos' : 'Volver a servicios' }}
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden dark:bg-slate-800 dark:border-slate-700">

            <!-- Job Header -->
            <div class="h-48 bg-yellow-500 relative">
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent flex items-end p-6">
                    <div>
                        <span class="inline-block px-3 py-1 bg-white/20 backdrop-blur-md text-white text-xs font-bold rounded-full mb-2 border border-white/30">
                            {{ $solicitud->categoria->nombre_servicio ?? 'General' }}
                        </span>
                        <h1 class="text-2xl md:text-3xl font-black text-white leading-tight">
                            {{ $solicitud->titulo_problema }}
                        </h1>
                    </div>
                </div>
            </div>

            <div class="p-6 md:p-8">

                <!-- Client Info -->
                <a href="{{ route('chambeador.cliente.perfil', ['id' => $solicitud->cliente->id_usuario ?? 0, 'solicitud' => $solicitud->id_solicitud, 'from' => request('from')]) }}"
                    class="flex items-center gap-4 mb-8 pb-8 border-b border-gray-100 group hover:bg-gray-50 p-4 -ml-4 rounded-xl transition-colors cursor-pointer dark:border-slate-700 dark:hover:bg-slate-700/50">
                    @if($solicitud->cliente->avatar ?? false)
                        <img src="{{ $solicitud->cliente->avatar }}" alt="Avatar"
                            class="w-14 h-14 rounded-full object-cover border border-gray-100 dark:border-slate-600">
                    @else
                        <div class="w-14 h-14 bg-gray-200 rounded-full flex items-center justify-center text-xl font-bold text-gray-500 dark:bg-slate-700 dark:text-slate-400 border border-gray-100 dark:border-slate-600">
                            {{ substr($solicitud->cliente->nombre_completo ?? 'C', 0, 1) }}
                        </div>
                    @endif
                    <div class="flex-1">
                        <h3 class="font-bold text-lg text-gray-900 group-hover:text-blue-600 transition-colors dark:text-white dark:group-hover:text-blue-400">
                            {{ $solicitud->cliente->nombre_completo ?? 'Cliente Anónimo' }}
                        </h3>
                        <div class="flex items-center text-sm text-gray-500 dark:text-slate-400">
                            <i data-lucide="map-pin" class="w-4 h-4 mr-1"></i>
                            <span>{{ $solicitud->cliente->ubicacion_nombre ?? 'Ubicación proporcionada' }}</span>
                            <span class="mx-2 text-gray-300 dark:text-slate-600">•</span>
                            <span class="text-yellow-500 font-bold">★ {{ number_format($solicitud->cliente->calificacion_promedio ?? 5.0, 1) }}</span>
                        </div>
                    </div>
                    @if(!$tienePropuesta)
                        <div class="ml-auto text-right flex-shrink-0">
                            <p class="text-sm text-gray-500 dark:text-slate-400">Presupuesto</p>
                            <p class="text-2xl font-black text-green-600 dark:text-green-400">${{ number_format($solicitud->presupuesto_estimado, 2) }}</p>
                        </div>
                    @else
                        <i data-lucide="chevron-right" class="w-6 h-6 text-gray-300 group-hover:text-blue-500 transition-colors ml-auto mr-4 dark:text-slate-600 dark:group-hover:text-blue-400"></i>
                    @endif
                </a>

                <!-- Job Description -->
                @php
                    $descripcionPura = Str::before($solicitud->descripcion_detallada, "\n\nFecha requerida:");
                    $fechaReqRaw     = Str::after($solicitud->descripcion_detallada, "\n\nFecha requerida: ");
                    $fechaReqMatch   = null;
                    if (!empty($fechaReqRaw) && $fechaReqRaw !== $solicitud->descripcion_detallada) {
                        try {
                            $fechaReqMatch = \Carbon\Carbon::parse($fechaReqRaw)->locale('es')->translatedFormat('l d \d\e F, h:i A');
                        } catch (\Exception $e) {
                            $fechaReqMatch = $fechaReqRaw;
                        }
                    }
                @endphp

                <div class="mb-8">
                    <h3 class="font-bold text-lg text-gray-900 mb-3 dark:text-white">Detalles del trabajo</h3>
                    <p class="text-gray-600 leading-relaxed whitespace-pre-line dark:text-slate-400">
                        {{ $descripcionPura }}
                    </p>
                </div>

                <!-- ✅ IMÁGENES DE LA SOLICITUD -->
                @php
                    $imagenes = json_decode($solicitud->imagenes ?? '[]', true) ?? [];
                @endphp
                @if(!empty($imagenes))
                    <div class="mb-8">
                        <h3 class="font-bold text-lg text-gray-900 mb-3 dark:text-white flex items-center gap-2">
                            <i data-lucide="image" class="w-5 h-5 text-blue-500"></i>
                            Fotos del problema
                        </h3>
                        <div class="flex flex-wrap gap-3">
                            @foreach($imagenes as $index => $url)
                                {{-- ✅ FIX: onclick maneja Capacitor vs web. Sin target="_blank" --}}
                                <a href="{{ $url }}"
                                   onclick="abrirImagen(event, '{{ $url }}')"
                                   class="block w-28 h-28 rounded-xl overflow-hidden border-2 border-gray-100 dark:border-slate-700 hover:border-blue-400 transition-all shadow-sm hover:shadow-md">
                                    <img src="{{ $url }}" alt="Foto {{ $index + 1 }}"
                                        class="w-full h-full object-cover">
                                </a>
                            @endforeach
                        </div>
                        <p class="text-xs text-gray-400 dark:text-slate-500 mt-2">Toca una imagen para verla en tamaño completo.</p>
                    </div>
                @endif

                <!-- Job Stats -->
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
                    @if($tienePropuesta)
                        <div class="bg-gray-50 p-4 rounded-xl dark:bg-slate-700/50">
                            <p class="text-xs text-blue-500 font-bold uppercase mb-1 dark:text-blue-400">Tu cotización</p>
                            <p class="font-medium text-gray-900 dark:text-white">${{ number_format($tienePropuesta->monto_presupuestado, 2) }}</p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-xl dark:bg-slate-700/50">
                            <p class="text-xs text-blue-500 font-bold uppercase mb-1 dark:text-blue-400">Tu tiempo de llegada</p>
                            <p class="font-medium text-gray-900 text-sm dark:text-white">
                                @if(Str::contains($tienePropuesta->comentario_propuesta, 'Llegada programada:'))
                                    {{ Str::after($tienePropuesta->comentario_propuesta, 'Llegada programada: ') }}
                                @elseif(Str::contains($tienePropuesta->comentario_propuesta, 'Programado para:'))
                                    {{ Str::after($tienePropuesta->comentario_propuesta, 'Programado para: ') }}
                                @elseif(Str::contains($tienePropuesta->comentario_propuesta, 'Tiempo estimado:'))
                                    {{ Str::after($tienePropuesta->comentario_propuesta, 'Tiempo estimado: ') }}
                                @else
                                    Pendiente / No especificado
                                @endif
                            </p>
                        </div>
                    @else
                        <div class="bg-gray-50 p-4 rounded-xl flex items-center gap-3 border border-gray-100 dark:bg-slate-700/50 dark:border-slate-600">
                            <i data-lucide="calendar" class="w-5 h-5 text-blue-500 dark:text-blue-400"></i>
                            <div>
                                <p class="text-[10px] text-gray-500 font-black uppercase tracking-wider leading-none mb-1 dark:text-slate-400">Día Requerido</p>
                                <p class="font-bold text-gray-900 text-sm dark:text-white">
                                    {{ $fechaReqMatch ? Str::before($fechaReqMatch, ',') : 'No especificada' }}
                                </p>
                            </div>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-xl flex items-center gap-3 border border-gray-100 dark:bg-slate-700/50 dark:border-slate-600">
                            <i data-lucide="clock" class="w-5 h-5 text-blue-500 dark:text-blue-400"></i>
                            <div>
                                <p class="text-[10px] text-gray-500 font-black uppercase tracking-wider leading-none mb-1 dark:text-slate-400">Hora Requerida</p>
                                <p class="font-bold text-gray-900 text-sm dark:text-white">
                                    {{ $fechaReqMatch ? Str::after($fechaReqMatch, ', ') : 'Lo antes posible' }}
                                </p>
                            </div>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-xl hidden md:flex items-center gap-3 border border-gray-100 dark:bg-slate-700/50 dark:border-slate-600">
                            <i data-lucide="credit-card" class="w-5 h-5 text-green-500 dark:text-green-400"></i>
                            <div>
                                <p class="text-[10px] text-gray-500 font-black uppercase tracking-wider leading-none mb-1 dark:text-slate-400">Pago</p>
                                <p class="font-bold text-gray-900 text-sm dark:text-white">Efectivo / Trans.</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col gap-3">
                    @if($tienePropuesta)
                        <form action="{{ route('chambeador.propuesta.cancelar', $tienePropuesta->id_propuesta) }}" method="POST" class="w-full form-cancelar-propuesta">
                            @csrf
                            @method('DELETE')
                            @if($tienePropuesta->enviado_por_cliente)
                                <button type="submit" data-mensaje="¿Estás seguro de rechazar esta oferta directa? Se le notificará al cliente en el chat."
                                    class="w-full py-4 bg-red-500 hover:bg-red-400 text-white font-black rounded-xl shadow-lg shadow-red-500/30 text-center transition-all transform active:scale-95 text-lg">
                                    Rechazar Oferta Directa
                                </button>
                            @else
                                <button type="submit" data-mensaje="¿Estás seguro de cancelar y eliminar esta propuesta?"
                                    class="w-full py-4 bg-red-500 hover:bg-red-400 text-white font-black rounded-xl shadow-lg shadow-red-500/30 text-center transition-all transform active:scale-95 text-lg">
                                    Cancelar Propuesta
                                </button>
                            @endif
                        </form>
                    @else
                        @php
                            $categoriaAOficio = [
                                'Plomeria'     => 'Plomeria',
                                'Electricidad' => 'Electricidad',
                                'Carpinteria'  => 'Carpinteria',
                                'Albañileria'  => 'Albañileria',
                                'Pintura'      => 'Pintura',
                                'Jardineria'   => 'Jardineria',
                                'Limpieza'     => 'Limpieza',
                                'Mecanica'     => 'Mecanica',
                                'Tecnologia'   => 'Tecnologia',
                                'Herreria'     => 'Herreria',
                                'Cerrajeria'   => 'Cerrajeria',
                            ];
                            $oficioRequerido = $categoriaAOficio[$solicitud->categoria->nombre_servicio ?? ''] ?? null;
                            $userOficio      = auth()->user()->oficio;
                        @endphp

                        @if(empty($userOficio) || strtolower($userOficio) === 'otro')
                            <div class="p-4 bg-orange-50 border border-orange-200 rounded-xl mb-2">
                                <p class="text-sm text-orange-800 font-medium mb-3">
                                    <i data-lucide="alert-triangle" class="w-4 h-4 inline mr-1"></i>
                                    Para postularte, primero debes configurar tu perfil con un oficio válido.
                                </p>
                                <a href="{{ route('chambeador.miperfiledit') }}"
                                    class="block w-full py-3 bg-orange-500 hover:bg-orange-600 text-white font-bold rounded-xl text-center transition-colors shadow-sm">
                                    Configurar Oficio Ahora
                                </a>
                            </div>
                        @elseif($oficioRequerido && $userOficio !== $oficioRequerido)
                            <div class="p-4 bg-red-50 border border-red-200 rounded-xl mb-2">
                                <p class="text-sm text-red-800 font-medium mb-3">
                                    <i data-lucide="alert-triangle" class="w-4 h-4 inline mr-1"></i>
                                    Este trabajo requiere un especialista en <strong>{{ $oficioRequerido }}</strong>. Tu oficio actual es <strong>{{ $userOficio }}</strong>.
                                </p>
                                <a href="{{ route('chambeador.miperfiledit') }}"
                                    class="block w-full py-3 bg-red-500 hover:bg-red-600 text-white font-bold rounded-xl text-center transition-colors shadow-sm">
                                    Cambiar mi Oficio
                                </a>
                            </div>
                        @else
                            <a href="{{ route('chambeador.generarpropuesta', ['id' => $solicitud->id_solicitud, 'cat' => request('cat')]) }}"
                                class="w-full py-4 bg-yellow-400 hover:bg-yellow-300 text-black font-black rounded-xl shadow-lg shadow-yellow-400/30 text-center transition-all transform active:scale-95 text-lg">
                                Postular a este trabajo
                            </a>
                        @endif

                        <button type="button" onclick="window.history.back()"
                            class="w-full py-3 text-gray-500 font-medium hover:bg-gray-50 rounded-xl transition-colors dark:text-slate-400 dark:hover:bg-slate-700/50 dark:hover:text-white">
                            Ignorar por ahora
                        </button>
                    @endif
                </div>

            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // ✅ FIX: Abre links externos de forma compatible con Capacitor y web
        function abrirImagen(e, url) {
    e.preventDefault();
    const isNative = /wv|WebView/i.test(navigator.userAgent)
        || window.Capacitor
        || window.capacitor
        || navigator.userAgent.includes('chambitas');

    if (isNative) {
        window.location.href = url;
    } else {
        window.open(url, '_blank');
    }
}

        document.querySelectorAll('.form-cancelar-propuesta').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const btn  = this.querySelector('button[type="submit"]');
                const text = btn ? btn.getAttribute('data-mensaje') : '¿Estás seguro de realizar esta acción?';
                Swal.fire({
                    title: '¿Estás seguro?',
                    text: text,
                    icon: 'warning',
                    width: '22rem',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, continuar',
                    cancelButtonText: 'Cancelar',
                    reverseButtons: true,
                    customClass: {
                        popup: 'rounded-3xl shadow-2xl',
                        confirmButton: 'rounded-xl font-bold py-2 px-4 text-sm',
                        cancelButton: 'rounded-xl font-bold py-2 px-4 text-sm'
                    }
                }).then((result) => { if (result.isConfirmed) this.submit(); });
            });
        });
    </script>
    @endpush
@endsection