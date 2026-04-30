<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket {{ $detail['detail_id'] }}</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            color: #162018;
            font-size: 12px;
            margin: 18px;
        }
        .card {
            border: 1px solid #c9d6c8;
            border-radius: 12px;
            padding: 18px;
        }
        .title {
            color: #0e7205;
            font-size: 24px;
            margin: 0 0 12px;
        }
        .subtitle {
            font-size: 16px;
            margin: 0 0 18px;
        }
        .meta-table,
        .terms-table {
            width: 100%;
            border-collapse: collapse;
        }
        .meta-table td,
        .terms-table td {
            border: 1px solid #d7e2d4;
            padding: 8px;
            vertical-align: top;
        }
        .label {
            width: 28%;
            font-weight: bold;
            background: #f4f8f0;
        }
        .terms {
            margin-top: 18px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1 class="title">La Granja Villa</h1>
        <p class="subtitle">Ticket de entrada</p>

        <table class="meta-table">
            <tr>
                <td class="label">Ticket</td>
                <td>{{ $detail['detail_id'] }}</td>
            </tr>
            <tr>
                <td class="label">Pedido</td>
                <td>{{ $cart->intCartId }}</td>
            </tr>
            <tr>
                <td class="label">Reserva</td>
                <td>{{ $cart->varCartCreserva }}</td>
            </tr>
            <tr>
                <td class="label">Sede</td>
                <td>{{ $venueLabel }}</td>
            </tr>
            <tr>
                <td class="label">Comprador</td>
                <td>{{ $customerName }}</td>
            </tr>
            <tr>
                <td class="label">Beneficiario</td>
                <td>
                    {{ $detail['beneficiary'] }}
                    @if ($detail['dni'])
                        <br>DNI: {{ $detail['dni'] }}
                    @endif
                </td>
            </tr>
            <tr>
                <td class="label">Entrada</td>
                <td>
                    {{ $detail['ticket_title'] }}
                    @if ($detail['ticket_name'])
                        <br>{{ $detail['ticket_name'] }}
                    @endif
                </td>
            </tr>
            <tr>
                <td class="label">Fecha de visita</td>
                <td>{{ $detail['visit_date'] }}</td>
            </tr>
            <tr>
                <td class="label">Dispositivo</td>
                <td>{{ $detail['device'] }}</td>
            </tr>
            <tr>
                <td class="label">Turno</td>
                <td>{{ $detail['shift'] }}</td>
            </tr>
            <tr>
                <td class="label">Importe</td>
                <td>S/. {{ $detail['price'] }}</td>
            </tr>
        </table>

        <div class="terms">
            <table class="terms-table">
                <tr>
                    <td>
                        <strong>Terminos de ingreso</strong>
                        <div style="margin-top: 8px;">{!! $detail['terms_html'] !!}</div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
