<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Registro Rechazado</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f5; padding: 20px; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 30px; border-radius: 8px; border-top: 4px solid #f97316; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <h2 style="color: #c2410c; margin-top: 0;">Tu solicitud de registro fue rechazada</h2>
        <p>Hola <strong>{{ $user->nombre_completo }}</strong>,</p>

        <p>Lamentablemente, tras revisar tu solicitud de registro como <strong>Chambeador</strong> en Chambitas, el equipo administrativo ha decidido no aceptarla en esta ocasión.</p>

        <div style="background-color: #fff7ed; border-left: 4px solid #f97316; padding: 15px; margin: 20px 0;">
            <p style="margin: 0; font-size: 14px;"><strong>Motivo de rechazo de registro:</strong></p>
            <p style="margin: 8px 0 0 0; font-size: 14px; color: #555;"><em>"{{ $motivo }}"</em></p>
        </div>

        <p>Si crees que esto es un error o deseas corregir la información de tu registro, puedes intentarlo nuevamente con los datos o documentos correctos.</p>

        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ url('/register/chambeador') }}" style="background-color: #f97316; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold;">Intentar registrarme de nuevo</a>
        </div>

        <p>Si tienes alguna duda, comunícate con nuestro equipo de soporte.</p>

        <p>Atentamente,<br>Equipo de Chambitas</p>
    </div>
</body>
</html>
