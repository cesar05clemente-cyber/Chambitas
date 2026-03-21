<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cuenta Restaurada</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f5; padding: 20px; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 30px; border-radius: 8px; border-top: 4px solid #10b981; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <h2 style="color: #047857; margin-top: 0;">Aprobacion de Apelacion</h2>
        <p>Hola <strong>{{ $user->nombre_completo }}</strong>,</p>
        
        <p>Tenemos buenas noticias para ti. Nuestro equipo ha revisado tu caso y ha decidido <strong>restaurar el acceso a tu cuenta</strong>.</p>
        
        <p>Ya puedes iniciar sesion normalmente en Chambitas y volver a ofrecer u obtener servicios como lo hacias antes.</p>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ url('/login') }}" style="background-color: #2563eb; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold;">Iniciar Sesion Ahora</a>
        </div>
        
        <p>Recuerda revisar siempre nuestros terminos de servicio para asegurar la mejor convivencia en la comunidad.</p>
        
        <p>Bienvenido de vuelta,<br>Equipo de Seguridad de Chambitas</p>
    </div>
</body>
</html>
