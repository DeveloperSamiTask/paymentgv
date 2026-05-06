@php
use SimpleSoftwareIO\QrCode\Facades\QrCode;
@endphp
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
</head>
<body>
<style>

    body {
        font-family:  Arial, sans-serif;
        font-size: 10px;
    }

    h4, h3, h2 {
        margin: 0px;
    }

    p {
        margin: 0px;
        font-size: 12px;
    }
    .terms {
    font-size: 6.5px;
    line-height: 1.05;
}
    .cuadro {
        width: 700px;
        margin: 0px auto;
        border: 2px solid #001206;
    }

    .redondo {
        border-radius: 10px 10px 10px 10px;
        -moz-border-radius: 10px 10px 10px 10px;
        -webkit-border-radius: 10px 10px 10px 10px;
    }

    .main-head {
        background: #fce803;
        border-radius: 10px 10px 0px 0px;
        -moz-border-radius: 10px 10px 0px 0px;
        -webkit-border-radius: 10px 10px 0px 0px;
        border-bottom: 2px solid #001206;
    }

    .main-body {
        padding: 10px;
    }
</style>
<div class="cuadro redondo">
    <div class="main-head" align="center"><br>
        <h1 style="font-size:22px;"><strong>LA GRANJA VILLA Y SU MUNDO MAGICO</strong></h1>
        <h3><strong>TICKET DE INGRESO</strong></h3><br>
    </div>
    <div class="main-body">
        <table width="100%">
            <tr>
                <td width="32%" valign="top">
                    <h3>APELLIDOS Y NOMBRES</h3><p>{{ strtoupper($detail['beneficiary']) }}</p><br>
                    <h3>DISPOSITIVO</h3><p>{{ $detail['device'] }}</p><br>
                    <h3>COMPRADOR</h3><p>{{ strtoupper($customerName) }}</p><br>
                    <h3>PRECIO</h3><p>S/. {{ $detail['price'] }}</p>
                </td>
                <td width="25%" valign="top">
                    <h3>TIPO</h3><p>{{ $detail['ticket_title'] }}</p><br>
                    <h3>TURNO</h3><p>{{ $detail['shift'] }}</p><br>
                    <h3>NRO TICKET</h3><p>{{ $detail['detail_id'] }}</p><br>
                    <h3>SEDE</h3><p>{{ strtoupper($venueLabel) }}</p>
                </td>
                <td width="43%" align="right">
                @php
                $qr = base64_encode(
                    QrCode::format('png')
                        ->size(180)
                        ->margin(1)
                        ->errorCorrection('H')
                        ->generate($detail['detail_id'])
                );
                @endphp

                <img src="data:image/png;base64, {{ $qr }}">
                    <br><br>
                    <h3>FECHA ENTRADA</h3><p>{{ $detail['visit_date'] }}</p>
                </td>
            </tr>
        </table>
    </div>
</div>
<br/><br/>
<div class="terms">
    {!! $detail['terms_html'] !!}
</div>
</body>
</html>
