<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cuenta Suspendida</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f5; padding: 20px; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 30px; border-radius: 8px; border-top: 4px solid #dc2626; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <h2 style="color: #b91c1c; margin-top: 0;">Tu cuenta ha sido suspendida</h2>
        <p>Hola <strong>{{ $user->nombre_completo }}</strong>,</p>
        
        <p>Te informamos que tu cuenta en Chambitas ha sido suspendida permanentemente debido a la acumulacion de strikes o infracciones graves a nuestras politicas.</p>
        
        <div style="background-color: #fee2e2; border-left: 4px solid #ef4444; padding: 15px; margin: 20px 0;">
            <p style="margin: 0; font-size: 14px;"><strong>Motivo del bloqueo:</strong> {{ $logBloqueo->categoria_bloqueo }}</p>
            <p style="margin: 5px 0 0 0; font-size: 14px; color: #555;"><em>"{{ $logBloqueo->motivo_detallado }}"</em></p>
            @if(str_contains($logBloqueo->categoria_bloqueo, 'Cláusula'))
            <p style="margin: 10px 0 0 0; font-size: 12px; color: #b91c1c;">Esta acción fue tomada de manera irrevocable bajo nuestros <a href="{{ $user->id_rol == 3 ? route('legal.terminos-cliente') : route('legal.terminos-chambeador') }}" style="color: #b91c1c; text-decoration: underline;">Términos y Condiciones</a>, debido a la violación directa de la cláusula y lineamiento especificado.</p>
            @endif
        </div>
        
        <p>Mientras tu cuenta este suspendida, no podras enviar ofertas ni iniciar nuevos trabajos. Si crees que esto es un error, puedes apelar esta decision haciendo clic en el siguiente boton:</p>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ url('/cuenta-suspendida') }}" style="background-color: #ef4444; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold;">Meter una Apelacion</a>
        </div>
        
        <p>Atentamente,<br>Equipo de Seguridad de Chambitas</p>
    </div>
</body>
</html>
