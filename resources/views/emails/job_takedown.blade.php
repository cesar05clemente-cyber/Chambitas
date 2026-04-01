<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Aviso de Baja de Publicación</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f5; padding: 20px; color: #333; text-align: center;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 30px; border-radius: 8px; border-top: 4px solid #ef4444; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: left;">
        <h2 style="color: #b91c1c; margin-top: 0;">Aviso: Publicación Cancelada por Moderación</h2>
        <p>Hola <strong>{{ $client->nombre_completo }}</strong>,</p>
        
        <p>Te escribimos por parte del equipo de Seguridad y Moderación de Chambitas. Queremos informarte que tu publicación de trabajo reciente ha sido dada de baja de nuestra plataforma:</p>
        
        <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; padding: 15px; border-radius: 6px; margin: 20px 0;">
            <p style="margin: 0; font-size: 14px; font-weight: bold; color: #1e293b;">Trabajo: {{ $job->titulo_problema }}</p>
            <p style="margin: 5px 0 0 0; font-size: 12px; color: #64748b;">ID: #{{ $job->id_solicitud }}</p>
        </div>

        <p>Nuestro equipo detectó que esta publicación incumple con las normas y requerimientos de nuestra comunidad.</p>

        <div style="background-color: #fee2e2; border-left: 4px solid #ef4444; padding: 15px; margin: 20px 0;">
            <p style="margin: 0; font-size: 14px;"><strong>Motivo de la baja:</strong> {{ $categoria_infraccion }}</p>
            @if($motivo_admin)
            <p style="margin: 5px 0 0 0; font-size: 14px; color: #555;"><em>"{{ $motivo_admin }}"</em></p>
            @endif
            
            @if(str_contains($categoria_infraccion, 'Cláusula'))
            <p style="margin: 10px 0 0 0; font-size: 12px; color: #b91c1c;">Esta acción fue tomada fundamentada en nuestros <a href="{{ route('legal.terminos-cliente') }}" style="color: #b91c1c; text-decoration: underline;">Términos y Condiciones para Clientes</a>.</p>
            @endif
        </div>
        
        <p>Te recordamos que la reincidencia en la publicación de solicitudes indebidas o en violaciones directas a nuestras normativas puede derivar en la suspensión temporal o definitiva de tu cuenta de usuario (Términos: Strikes).</p>
        
        <p>Si consideras que esta medida es un error, por favor contesta a este correo electrónico adjuntando la evidencia pertinente. Agradecemos tu comprensión para ayudarnos a mantener a Chambitas como un espacio de trabajo ético y funcional.</p>

        <p>Atentamente,<br>Equipo de Seguridad de Chambitas</p>
    </div>
</body>
</html>
