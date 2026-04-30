<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmacion de compra</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; color: #1b271f; background: #f7f8f4; margin: 0; padding: 24px;">
    <div style="max-width: 720px; margin: 0 auto; background: #ffffff; border-radius: 18px; padding: 28px; box-shadow: 0 12px 28px rgba(0,0,0,0.06);">
        <h1 style="margin-top: 0; color: #0e7205;">Confirmacion de compra</h1>
        <p>Hola {{ trim(($client?->sClieApel ?? '').' '.($client?->sClieName ?? '')) ?: $order->varCartTitulo }},</p>
        <p>Tu pago fue aprobado correctamente. Este correo fue enviado desde la cola de trabajo para evitar retrasos durante el checkout.</p>

        <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse: collapse; margin-top: 18px;">
            <tr>
                <td style="border: 1px solid #d7e2d4; font-weight: bold;">Pedido</td>
                <td style="border: 1px solid #d7e2d4;">{{ $order->intCartId }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid #d7e2d4; font-weight: bold;">Codigo de reserva</td>
                <td style="border: 1px solid #d7e2d4;">{{ $order->varCartCreserva }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid #d7e2d4; font-weight: bold;">Cantidad</td>
                <td style="border: 1px solid #d7e2d4;">{{ $order->intCartCant }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid #d7e2d4; font-weight: bold;">Total pagado</td>
                <td style="border: 1px solid #d7e2d4;">S/. {{ number_format((float) $order->decCartTotal, 2) }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid #d7e2d4; font-weight: bold;">Pedido generado</td>
                <td style="border: 1px solid #d7e2d4;">{{ $cart->intCartId }}</td>
            </tr>
        </table>

        <p style="margin-top: 22px;">En el siguiente paso podemos migrar aqui tambien el envio del ticket y sus adjuntos PDF.</p>
        <p style="margin-bottom: 0;">La Granja Villa</p>
    </div>
</body>
</html>
