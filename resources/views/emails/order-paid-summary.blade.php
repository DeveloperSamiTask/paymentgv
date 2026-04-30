<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmacion de compra</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; color: #1b271f; background: #f7f8f4; margin: 0; padding: 24px;">
    <div style="max-width: 860px; margin: 0 auto; background: #ffffff; border-radius: 18px; padding: 28px; box-shadow: 0 12px 28px rgba(0,0,0,0.06);">
        <h1 style="margin-top: 0; color: #0e7205;">Confirmacion de compra</h1>
        <p>Hola {{ $customerName }},</p>
        <p>Tu pago fue aprobado correctamente y tu pedido ya fue registrado.</p>

        <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse: collapse; margin-top: 18px;">
            <tr>
                <td style="border: 1px solid #d7e2d4; font-weight: bold;">Pedido web</td>
                <td style="border: 1px solid #d7e2d4;">{{ $order->intCartId }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid #d7e2d4; font-weight: bold;">Pedido generado</td>
                <td style="border: 1px solid #d7e2d4;">{{ $cart->intCartId }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid #d7e2d4; font-weight: bold;">Codigo de reserva</td>
                <td style="border: 1px solid #d7e2d4;">{{ $reservationCode }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid #d7e2d4; font-weight: bold;">Sede</td>
                <td style="border: 1px solid #d7e2d4;">{{ $venueLabel }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid #d7e2d4; font-weight: bold;">Fecha de compra</td>
                <td style="border: 1px solid #d7e2d4;">{{ $purchaseDate }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid #d7e2d4; font-weight: bold;">Medio de pago</td>
                <td style="border: 1px solid #d7e2d4;">{{ $paymentLabel }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid #d7e2d4; font-weight: bold;">Cantidad</td>
                <td style="border: 1px solid #d7e2d4;">{{ $cart->intCartCant }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid #d7e2d4; font-weight: bold;">Subtotal</td>
                <td style="border: 1px solid #d7e2d4;">S/. {{ number_format((float) $cart->decCartStotal, 2) }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid #d7e2d4; font-weight: bold;">IGV</td>
                <td style="border: 1px solid #d7e2d4;">S/. {{ number_format((float) $cart->decCartIgv, 2) }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid #d7e2d4; font-weight: bold;">Total pagado</td>
                <td style="border: 1px solid #d7e2d4;">S/. {{ number_format((float) $cart->decCartTotal, 2) }}</td>
            </tr>
        </table>

        <h2 style="margin-top: 28px; color: #0e7205; font-size: 22px;">Detalle de entradas</h2>

        <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse: collapse; margin-top: 12px;">
            <thead>
                <tr style="background: #eef6e8;">
                    <th style="border: 1px solid #d7e2d4; text-align: left;">#</th>
                    <th style="border: 1px solid #d7e2d4; text-align: left;">Fecha visita</th>
                    <th style="border: 1px solid #d7e2d4; text-align: left;">Entrada</th>
                    <th style="border: 1px solid #d7e2d4; text-align: left;">Beneficiario</th>
                    <th style="border: 1px solid #d7e2d4; text-align: left;">Dispositivo</th>
                    <th style="border: 1px solid #d7e2d4; text-align: left;">Turno</th>
                    <th style="border: 1px solid #d7e2d4; text-align: left;">Importe</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($detailRows as $detail)
                    <tr>
                        <td style="border: 1px solid #d7e2d4; vertical-align: top;">{{ $detail['index'] }}</td>
                        <td style="border: 1px solid #d7e2d4; vertical-align: top;">{{ $detail['visit_date'] }}</td>
                        <td style="border: 1px solid #d7e2d4; vertical-align: top;">
                            <strong>{{ $detail['ticket_title'] }}</strong>
                            @if ($detail['ticket_name'])
                                <br>{{ $detail['ticket_name'] }}
                            @endif
                        </td>
                        <td style="border: 1px solid #d7e2d4; vertical-align: top;">
                            {{ $detail['beneficiary'] }}
                            @if ($detail['dni'])
                                <br>DNI: {{ $detail['dni'] }}
                            @endif
                        </td>
                        <td style="border: 1px solid #d7e2d4; vertical-align: top;">{{ $detail['device'] }}</td>
                        <td style="border: 1px solid #d7e2d4; vertical-align: top;">{{ $detail['shift'] }}</td>
                        <td style="border: 1px solid #d7e2d4; vertical-align: top;">S/. {{ $detail['amount'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if (count($ticketTerms))
            <h2 style="margin-top: 28px; color: #0e7205; font-size: 22px;">Terminos de ingreso</h2>

            @foreach ($ticketTerms as $terms)
                <div style="margin-top: 18px; padding: 18px; border: 1px solid #d7e2d4; border-radius: 12px; background: #fbfcf8;">
                    <h3 style="margin-top: 0; font-size: 18px;">{{ $terms['ticket_title'] }}</h3>
                    {!! $terms['terms_html'] !!}
                </div>
            @endforeach
        @endif

        <p style="margin-top: 26px;">Si necesitas ayuda con tu visita, puedes comunicarte con nuestro equipo de atencion al cliente.</p>
        <p style="margin-bottom: 0;">La Granja Villa</p>
    </div>
</body>
</html>
