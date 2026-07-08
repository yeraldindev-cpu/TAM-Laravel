<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifica tu cuenta</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f5f5f5; padding: 20px;">
    @php
        $logoPath = public_path('assets/img/logo.png');
        $logoSrc = file_exists($logoPath) ? $message->embed($logoPath) : asset('assets/img/placeholders/logo.svg');
    @endphp
    <div style="max-width: 600px; margin: 0 auto; background-color: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); overflow: hidden;">
        <div style="background: linear-gradient(135deg, #0d47a1 0%, #1565c0 100%); padding: 30px; text-align: center;">
            <img src="{{ $logoSrc }}" alt="TAM Logo" style="max-height: 60px; width: auto; display: block; margin: 0 auto 15px;">
            <h1 style="color: white; margin: 15px 0 0 0; font-size: 24px;">Bienvenido a TAM</h1>
        </div>
        <div style="padding: 40px 30px;">
            <p style="color: #333; font-size: 16px; margin: 0 0 20px 0;">Hola <strong>{{ $name }}</strong>,</p>
            <p style="color: #555; font-size: 14px; line-height: 1.6; margin: 0 0 30px 0;">Gracias por registrarte en <strong>TAM</strong>. Para verificar tu cuenta, utiliza el siguiente código:</p>
            <div style="background-color: #f0f7ff; border-left: 4px solid #0d47a1; padding: 20px; margin: 30px 0; border-radius: 4px; text-align: center;">
                <p style="color: #666; font-size: 12px; margin: 0 0 10px 0; text-transform: uppercase; letter-spacing: 1px;">Código de verificación:</p>
                <p style="color: #0d47a1; font-size: 32px; font-weight: bold; margin: 0; letter-spacing: 2px; font-family: monospace;">{{ strtoupper($code) }}</p>
            </div>
            <p style="color: #999; font-size: 12px; margin: 20px 0;"><strong>Este código expirará en 3 minutos</strong></p>
            <p style="color: #666; font-size: 13px; line-height: 1.6; margin: 30px 0 0 0;">Si no solicitaste este registro, puedes ignorar este correo.</p>
        </div>
        <div style="background-color: #f9f9f9; padding: 20px 30px; border-top: 1px solid #eee; text-align: center;">
            <p style="color: #999; font-size: 12px; margin: 0;">© 2026 TAM - Plataforma Academica. Todos los derechos reservados.</p>
            <p style="color: #bbb; font-size: 11px; margin: 8px 0 0 0;">Este es un correo automatizado, no responda a este mensaje.</p>
        </div>
    </div>
</body>
</html>
