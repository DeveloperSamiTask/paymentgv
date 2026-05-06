<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmacion de compra - La Granja Villa</title>
</head>
<body style="margin:0; padding:0; background:#f0f4ed; font-family: Arial, Helvetica, sans-serif; color:#1b271f;">

    <div style="max-width:600px; margin:32px auto; background:#ffffff; border-radius:16px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.08);">

        {{-- Header --}}
        <div style="background:#0e7205; padding:28px 32px; text-align:center;">

            <img
                src="https://lagranjavilla.com/img/logo.png"
                alt="La Granja Villa"
                style="max-width:180px; width:100%; height:auto; display:block; margin:0 auto 12px;"
            >

            <p style="margin:0; color:#c8f0c0; font-size:13px; text-transform:uppercase; letter-spacing:1px;">
                Confirmación de Compra
            </p>
        </div>

        {{-- Saludo --}}
        <div style="padding:28px 32px 0;">
            <h2 style="margin:0 0 8px; font-size:20px; color:#0e7205;">¡Gracias por tu compra!</h2>
            <p style="margin:0; font-size:14px; color:#4a6b52; line-height:1.6;">
                Hola <strong>{{ $customerName }}</strong>, tu pago fue aprobado correctamente.<br>
                Adjunto a este correo encontrarás tus entradas en formato PDF. En el ingreso al parque se te solicitará una copia impresa junto con tu DNI.
            </p>
        </div>

        {{-- Código de reserva --}}
        <div style="margin:24px 32px 0; background:#f7fbf4; border:1px solid #c8e6c0; border-radius:10px; padding:16px 20px; display:flex; justify-content:space-between; align-items:center;">
            <table width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="vertical-align:middle;">
                        <p style="margin:0; font-size:12px; color:#4a6b52;">Tu código de reserva es</p>
                        <p style="margin:4px 0 0; font-size:24px; font-weight:bold; color:#0e7205; letter-spacing:3px;">{{ $reservationCode }}</p>
                    </td>
                    <td style="vertical-align:middle; text-align:right; width:200px;">
                        <a href="https://www.lagranjavilla.com/politicas/" style="display:block; color:#0e7205; font-size:12px; text-decoration:none; margin-bottom:4px;">→ Ver políticas del parque</a>
                        <a href="https://www.lagranjavilla.com/terminos/" style="display:block; color:#0e7205; font-size:12px; text-decoration:none;">→ Ver términos y condiciones</a>
                    </td>
                </tr>
            </table>
        </div>

        {{-- Tabla resumen --}}
        <div style="padding:20px 32px 0;">
            <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse; font-size:13px;">
                <thead>
                    <tr style="background:#f0f4ed;">
                        <th style="border:1px solid #d7e2d4; padding:10px 12px; text-align:left; font-size:11px; text-transform:uppercase; color:#4a6b52; letter-spacing:0.5px;">Sede</th>
                        <th style="border:1px solid #d7e2d4; padding:10px 12px; text-align:left; font-size:11px; text-transform:uppercase; color:#4a6b52; letter-spacing:0.5px;">Cliente</th>
                        <th style="border:1px solid #d7e2d4; padding:10px 12px; text-align:left; font-size:11px; text-transform:uppercase; color:#4a6b52; letter-spacing:0.5px;">Fecha compra</th>
                        <th style="border:1px solid #d7e2d4; padding:10px 12px; text-align:left; font-size:11px; text-transform:uppercase; color:#4a6b52; letter-spacing:0.5px;">Cantidad</th>
                        <th style="border:1px solid #d7e2d4; padding:10px 12px; text-align:right; font-size:11px; text-transform:uppercase; color:#4a6b52; letter-spacing:0.5px;">Total pagado</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="border:1px solid #d7e2d4; padding:10px 12px;">{{ $venueLabel }}</td>
                        <td style="border:1px solid #d7e2d4; padding:10px 12px;">{{ $customerName }}</td>
                        <td style="border:1px solid #d7e2d4; padding:10px 12px;">{{ $purchaseDate }}</td>
                        <td style="border:1px solid #d7e2d4; padding:10px 12px;">{{ $cart->intCartCant }}</td>
                        <td style="border:1px solid #d7e2d4; padding:10px 12px; text-align:right; font-weight:bold; color:#0e7205;">S/. {{ number_format((float) $cart->decCartTotal, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Detalle de entradas --}}
        <div style="padding:20px 32px 0;">
            <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse; font-size:13px;">
                <thead>
                    <tr style="background:#f0f4ed;">
                        <th style="border:1px solid #d7e2d4; padding:10px 12px; text-align:left; font-size:11px; text-transform:uppercase; color:#4a6b52;">#</th>
                        <th style="border:1px solid #d7e2d4; padding:10px 12px; text-align:left; font-size:11px; text-transform:uppercase; color:#4a6b52;">Fecha visita</th>
                        <th style="border:1px solid #d7e2d4; padding:10px 12px; text-align:left; font-size:11px; text-transform:uppercase; color:#4a6b52;">Entrada</th>
                        <th style="border:1px solid #d7e2d4; padding:10px 12px; text-align:left; font-size:11px; text-transform:uppercase; color:#4a6b52;">Beneficiario</th>
                        <th style="border:1px solid #d7e2d4; padding:10px 12px; text-align:right; font-size:11px; text-transform:uppercase; color:#4a6b52;">Importe</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($detailRows as $detail)
                    <tr>
                        <td style="border:1px solid #d7e2d4; padding:10px 12px; color:#4a6b52;">{{ $detail['index'] }}</td>
                        <td style="border:1px solid #d7e2d4; padding:10px 12px;">{{ $detail['visit_date'] }}</td>
                        <td style="border:1px solid #d7e2d4; padding:10px 12px;">
                            <strong>{{ $detail['ticket_title'] }}</strong><br>
                            <span style="font-size:11px; color:#4a6b52;">{{ $venueLabel }}</span>
                        </td>
                        <td style="border:1px solid #d7e2d4; padding:10px 12px;">
                            {{ $detail['beneficiary'] }}
                            @if ($detail['dni'])
                                <br><span style="font-size:11px; color:#4a6b52;">DNI: {{ $detail['dni'] }}</span>
                            @endif
                        </td>
                        <td style="border:1px solid #d7e2d4; padding:10px 12px; text-align:right;">S/. {{ $detail['amount'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Nota tickets adjuntos --}}
        <div style="margin:20px 32px 0; background:#fffde7; border-left:4px solid #fce803; border-radius:0 8px 8px 0; padding:12px 16px;">
            <p style="margin:0; font-size:13px; color:#6b5a00;">
                📎 <strong>Tus tickets están adjuntos a este correo.</strong> Descárgalos e imprímelos antes de tu visita.
            </p>
        </div>

        {{-- Footer --}}
        <div style="padding:24px 32px; margin-top:24px; border-top:1px solid #eef0ec; text-align:center;">
            <p style="margin:0 0 6px; font-size:13px; color:#4a6b52;">¿Necesitas ayuda? Contáctanos:</p>
            <p style="margin:0; font-size:13px; color:#0e7205; font-weight:bold;">atencionalcliente@lagranjavilla.com</p>
            <p style="margin:12px 0 0; font-size:11px; color:#9ab09e;">© La Granja Villa — lagranjavilla.com</p>
        </div>

    </div>

</body>
</html>
