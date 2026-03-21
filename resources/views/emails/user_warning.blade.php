<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Aviso Importante</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f5; padding: 20px; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 30px; border-radius: 8px; border-top: 4px solid #f59e0b; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <h2 style="color: #d97706; margin-top: 0;">Aviso de Sistema - Strike Recibido</h2>
        <p>Hola <strong>{{ $user->nombre_completo }}</strong>,</p>
        
        <p>Te escribimos por parte del equipo de Administracion de Chambitas. Recientemente hemos detectado actividad en tu cuenta que incumple con nuestras politicas de comunidad.</p>
        
        <div style="background-color: #fef3c7; border-left: 4px solid #f59e0b; padding: 15px; margin: 20px 0;">
            <p style="margin: 0; font-size: 14px;"><strong>Motivo de la advertencia:</strong> {{ $advertencia->categoria_advertencia }}</p>
            <p style="margin: 5px 0 0 0; font-size: 14px; color: #555;"><em>"{{ $advertencia->motivo_detallado }}"</em></p>
        </div>
        
        <p>Al momento, tienes <strong>{{ $strikesCount }} de 3 strikes posibles</strong> en tu cuenta. Te recordamos que al acumular 3 strikes, tu cuenta sera bloqueada de forma automatica.</p>
        
        <p>Por favor, revisa nuestras normas de comunidad para mantener un ambiente de trabajo seguro y respetuoso para todos en Chambitas.</p>
        
        <p>Atentamente,<br>Equipo de Seguridad de Chambitas</p>
    </div>
</body>
</html>
