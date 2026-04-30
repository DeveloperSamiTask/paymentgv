<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" type="image/png" href="https://lagranjavilla.com/tienda/PagoVisa/assets/img/logog.png">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <title>Pago Visa - La Granja Villa</title>
    <style>
        .color {
            background: #0e7205 !important;
        }
        .h {
            text-align: center;
        }
        .table-responsive {
            max-height: 320px;
        }
        .table td, .table th {
            padding: .45rem;
        }
        .alert-soft {
            background: #fff8e7;
            border: 1px solid #f1d788;
            color: #6d5600;
        }
    </style>
</head>
<body>
    <section style="height: 130px;">
        <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top color">
            <div class="container justify-content-center">
                <a class="navbar-brand" href="#">
                    <img src="https://lagranjavilla.com/tienda/PagoVisa/assets/img/logog.png" width="90" height="90" alt="La Granja Villa">
                </a>
            </div>
        </nav>
    </section>

    <div class="container">
        <h2 class="h font-weight-light"><b>PAGO CON VISA</b></h2>

        <div class="table-responsive">
            <table class="table h display responsive nowrap">
                <thead>
                    <tr>
                        <th colspan="2">Informacion del Pago</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th style="width: 50%">Numero de Pedido</th>
                        <td>{{ $checkoutData['purchase_number'] }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Nombre y Apellido</th>
                        <td>{{ $checkoutData['customer_name'] }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Descripcion del Producto</th>
                        <td>{{ $checkoutData['description'] }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Cantidad</th>
                        <td>{{ $checkoutData['product_count'] }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Tipo de Moneda</th>
                        <td>{{ $checkoutData['currency_label'] }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Fecha</th>
                        <td>{{ now()->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Importe a Pagar</th>
                        <td>S/. {{ $checkoutData['amount'] }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <br>

        @if ($errorMessage)
            <div class="alert alert-danger">
                {{ $errorMessage }}
            </div>
        @elseif ($sessionKey)
            <div class="row">
                <div class="form-group col-md-12">
                    <div class="alert alert-soft">
                        Marca la casilla para habilitar el checkout. Esta pantalla ya usa la orden real enviada por `idorder`.
                    </div>
                    <div class="mb-3">
                        <input type="checkbox" name="ckbTerms" id="ckbTerms">
                        <label for="ckbTerms">Acepto los <a href="https://lagranjavilla.com/tienda/terminos_condiciones.pdf" target="_blank">Terminos y condiciones</a></label>
                    </div>

                    <form id="frmVisaNet" action="{{ route('visanet.order.finalize', ['orderId' => $order->intCartId, 'state' => $checkoutData['state'], 'ts' => $checkoutData['ts'], 'sig' => $checkoutData['sig']]) }}" method="POST">
                        @csrf
                        <script src="{{ $checkoutData['js_url'] }}"
                            data-sessiontoken="{{ $sessionKey }}"
                            data-channel="web"
                            data-merchantid="{{ $checkoutData['merchant_id'] }}"
                            data-merchantlogo="https://lagranjavilla.com/tienda/PagoVisa/assets/img/log.jpg"
                            data-purchasenumber="{{ $checkoutData['purchase_number'] }}"
                            data-amount="{{ $checkoutData['amount'] }}"
                            data-expirationminutes="5"
                            data-timeouturl="{{ route('visanet.order.checkout', ['orderId' => $order->intCartId, 'ts' => $checkoutData['ts'], 'sig' => $checkoutData['sig']]) }}">
                        </script>
                    </form>
                </div>
            </div>
        @endif

        <div class="container">
            <div class="row">
                <div class="col text-center">
                    <a href="{{ route('visanet.test.index') }}" class="btn btn-info">Regresar</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var terms = document.getElementById('ckbTerms');
            var form = document.getElementById('frmVisaNet');

            if (!terms || !form) {
                return;
            }

            form.style.pointerEvents = 'none';
            form.style.opacity = '0.45';

            terms.addEventListener('change', function () {
                form.style.pointerEvents = this.checked ? 'auto' : 'none';
                form.style.opacity = this.checked ? '1' : '0.45';
            });
        });
    </script>
</body>
</html>
