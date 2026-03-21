@extends('layouts.guest')

@section('title', 'Cuenta Suspendida - Chambitas')

@section('content')
<div class="min-h-screen w-full bg-gray-50 flex items-center justify-center p-4">
    <div class="max-w-2xl w-full bg-white rounded-3xl shadow-2xl border border-red-100 overflow-hidden text-center">
        <!-- Encabezado con Ícono de Advertencia Fuerte -->
        <div class="bg-red-50 p-8 border-b border-red-100 flex flex-col items-center">
            <div class="w-24 h-24 bg-red-100 rounded-full flex items-center justify-center mb-6 shadow-sm border-4 border-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h1 class="text-3xl font-black text-red-700 tracking-tight">Tu Cuenta de Chambitas ha sido Suspendida Permanentemente</h1>
            <p class="text-gray-700 mt-4 text-sm max-w-lg mx-auto bg-white/70 p-3 rounded-xl border border-red-200/50">
                Hola, <strong>{{ $user->nombre_completo }}</strong>. Lamentamos informarte que ya no podrás acceder a tu cuenta ni navegar por la plataforma en modo cliente o chambeador debido a una violación de nuestras reglas comunitarias o acumulación de 3 incidencias graves.
            </p>
        </div>

        <!-- Detalles de la Infracción -->
        <div class="p-8 text-left border-b border-gray-100 bg-red-50/20">
            <h2 class="text-xs font-black text-red-500 uppercase tracking-widest mb-4">Detalles del Cierre de Cuenta</h2>
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                <p class="text-[10px] text-gray-400 uppercase font-black mb-1">Motivo Principal del Bloqueo</p>
                <p class="text-lg font-bold text-gray-900 mb-4 pb-4 border-b border-gray-100">{{ $logBloqueo->categoria_bloqueo ?? 'Indefinido' }}</p>

                <p class="text-[10px] text-gray-400 uppercase font-black mb-1">Evidencia o Detalle Registrado por la Administración</p>
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 italic text-sm text-gray-700">
                    "{{ $logBloqueo->motivo_detallado ?? 'El equipo administrativo no dejó comentarios públicos adicionales.' }}"
                </div>
            </div>
        </div>

        <!-- Acciones Correctivas (Formulario de Apelación o Cierre) -->
        <div class="p-8 bg-gray-50 flex flex-col items-center">
            @if(isset($logBloqueo) && ($logBloqueo->estado_apelacion === 'ninguna' || $logBloqueo->estado_apelacion === 'rechazada'))
                <div class="bg-blue-50 border border-blue-100 rounded-2xl p-6 w-full text-center max-w-lg mb-6 shadow-sm">
                    <p class="text-[10px] text-blue-500 font-black uppercase tracking-widest mb-2">¿Es esto un Malentendido?</p>
                    <p class="text-sm text-blue-900 mb-5">
                        Si consideras que fuiste bloqueado injustamente, o cuentas con evidencia que demuestre que todo proviene de un error o falsa denuncia de acuerdo a nuestras normas, tienes <strong>el derecho irrevocable de enviar UN (1) intento de apelación formal</strong> al equipo superior de moderación para restaurar tu cuenta de Chambitas.
                    </p>
                    
                    <form method="POST" action="{{ route('cuenta.suspendida.apelar') }}" class="w-full flex justify-center">
                        @csrf
                        <input type="hidden" name="motivo_apelacion" value="Deseo meter mi apelacion respecto a mi bloqueo y espero me abran el canal de comunicacion.">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-8 rounded-xl flex items-center justify-center gap-3 transition-all transform hover:-translate-y-1 shadow-lg w-full max-w-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Someter Apelación Formal
                        </button>
                    </form>
                    <p class="text-[10px] text-center text-blue-500 mt-4">* El botón te permitirá iniciar tu proceso, se abrirá un ticket para ser evaluado en 72hrs *</p>

                    <div class="mt-4 pt-4 border-t border-blue-200">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-gray-500 hover:text-gray-800 font-bold text-sm underline underline-offset-4 transition">No quiero apelar, cerrar mi sesión e irme al inicio</button>
                        </form>
                    </div>
                </div>
            @else
                <div class="bg-green-50 border border-green-100 rounded-2xl p-6 w-full text-center max-w-lg mb-6 shadow-sm">
                    <h3 class="text-xl font-bold text-green-700 mb-2">¡La Apelación ha sido Emitida y se encuentra Activa!</h3>
                    <p class="text-green-800 text-sm">
                        Tu apelación está siendo revisada minuciosamente. El equipo de Administración la atiende de forma manual para evitar sesgos, y el proceso dictaminará una resolución en 72 horas hábiles. Por favor sé paciente.<br><br>
                        Se te notificará el resultado por correo.
                    </p>
                    <div class="mt-6">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white font-bold py-3 px-8 rounded-xl shadow-lg transition transform hover:-translate-y-1">Entendido, cerrar sesión</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Opcional si metiste validaciones / errores globales con JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('submit', function(e) {
    if(e.target.action.includes('apelar')) {
        e.preventDefault();
        const form = e.target;
        Swal.fire({
            title: "¿Confirmar Envío de Apelación?",
            text: "Nuestro administrador revisará tu historial manual una vez más. Asegúrate de estar dispuesto a cooperar si te contactamos por correo. Al enviar la apelación iniciarás el proceso.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#2563ea",
            cancelButtonColor: "#d1d5db",
            confirmButtonText: "Sí, meter apelación formal",
            cancelButtonText: "Cancelar"
        }).then((result) => {
            if (result.isConfirmed) {
                const btn = form.querySelector('button[type="submit"]');
                btn.innerHTML = '<span class="flex items-center gap-2"><svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Enviando...</span>';
                btn.disabled = true;

                fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                })
                .then(r => r.json())
                .then(data => {
                    if(data.success) {
                        Swal.fire('¡Apelación Sometida!', 'En breve los administradores verán esta solicitud en su panel.', 'success')
                        .then(() => location.reload());
                    } else {
                        Swal.fire('Error', data.message || 'Se produjo un error.', 'error');
                        btn.disabled = false;
                        btn.innerHTML = 'Someter Apelación Formal';
                    }
                })
                .catch(err => {
                    Swal.fire('Error del servidor', 'La solicitud se intentó cargar, pero hubo error interno.', 'error');
                    console.error(err);
                    btn.disabled = false;
                    btn.innerHTML = 'Someter Apelación Formal';
                });
            }
        });
    }
});
</script>
@endsection
