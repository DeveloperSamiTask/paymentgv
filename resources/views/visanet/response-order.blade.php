<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" type="image/png" href="https://lagranjavilla.com/tienda/PagoVisa/assets/img/logog.png">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <title>Respuesta Visa - La Granja Villa</title>
    <style>
        .color {
            background: #f8ff87 !important;
        }
        .summary-panel {
            background: #fff;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 14px 34px rgba(18, 30, 21, 0.08);
        }
        .summary-title {
            font-size: 35px;
            margin-bottom: 24px;
        }
        .custom-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: none;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 999;
            backdrop-filter: blur(4px);
        }
        .custom-modal-content {
            position: absolute;
            width: 90%;
            max-width: 640px;
            padding: 28px;
            background: #fff;
            border-radius: 18px;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%) scale(0.2);
            opacity: 0;
            transition: all 0.5s ease;
            box-shadow: 0 18px 46px rgba(0, 0, 0, 0.18);
        }
        .custom-modal.show .custom-modal-content {
            transform: translate(-50%, -50%) scale(1);
            opacity: 1;
        }
        .custom-modal-close {
            position: absolute;
            right: 19px;
            top: 12px;
            font-size: 34px;
            cursor: pointer;
            font-weight: bold;
        }
        .meta-label {
            font-weight: 700;
        }
        @media (max-width: 767px) {
            .summary-title {
                font-size: 28px;
            }
            .summary-panel .row {
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>
    <section style="height: 130px;">
        <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top color">
            <div class="container d-flex justify-content-center">
                <a class="navbar-brand" href="https://lagranjavilla.com/">
                    <img src="https://lagranjavilla.com/tienda/PagoVisa/assets/img/logog.png" width="90" height="90" alt="La Granja Villa">
                </a>
            </div>
        </nav>
    </section>

    <div class="container justify-content-center">
        @if ($approved)
            <div class="alert alert-success text-center" role="alert">
                EL PROCESO DE PAGO SE REALIZO SATISFACTORIAMENTE
            </div>
        @else
            <div class="alert alert-danger text-center" role="alert">
                Algo salio mal, por favor vuelva a intentarlo.
            </div>
        @endif

        <div class="summary-panel" id="PagoVisa">
            <p class="summary-title">Informacion del Pago</p>

            <div class="form-group row">
                <label class="col-sm-4 col-form-label meta-label">Numero de Pedido</label>
                <label class="col-sm-8 col-form-label">{{ $summary['purchase_number'] }}</label>
            </div>

            <div class="form-group row">
                <label class="col-sm-4 col-form-label meta-label">Nombre y Apellido</label>
                <label class="col-sm-8 col-form-label">{{ $summary['customer_name'] }}</label>
            </div>

            @if ($approved)
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label meta-label">Descripcion del Producto</label>
                    <label class="col-sm-8 col-form-label">{{ $summary['description'] }}</label>
                </div>

                <div class="form-group row">
                    <label class="col-sm-4 col-form-label meta-label">Cantidad</label>
                    <label class="col-sm-8 col-form-label">{{ $summary['product_count'] }}</label>
                </div>

                <div class="form-group row">
                    <label class="col-sm-4 col-form-label meta-label">Tipo de Moneda</label>
                    <label class="col-sm-8 col-form-label">{{ $summary['currency_label'] }}</label>
                </div>
            @endif

            <div class="form-group row">
                <label class="col-sm-4 col-form-label meta-label">Fecha y Hora del Pedido</label>
                <label class="col-sm-8 col-form-label">{{ $summary['transaction_date'] ?? 'No disponible' }}</label>
            </div>

            @if ($summary['card'])
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label meta-label">Tarjeta</label>
                    <label class="col-sm-8 col-form-label">{{ $summary['card'] }}@if($summary['brand']) ({{ $summary['brand'] }}) @endif</label>
                </div>
            @endif

            @if ($approved)
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label meta-label">Importe Pagado</label>
                    <label class="col-sm-8 col-form-label">{{ $summary['amount_paid'] }} {{ $summary['currency_paid'] }}</label>
                </div>

                @if ($processedCart)
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label meta-label">Pedido generado</label>
                        <label class="col-sm-8 col-form-label">
                            {{ $processedCart->intCartId }}
                            @if ($processingStatus === 'existing')
                                <span class="badge badge-info">ya existia</span>
                            @else
                                <span class="badge badge-success">registrado</span>
                            @endif
                        </label>
                    </div>
                @endif

                @if ($emailsQueued)
                    <div class="alert alert-info">
                        El correo de confirmacion fue enviado a la cola de trabajo.
                    </div>
                @elseif ($processingStatus === 'existing' || $emailStatus === 'skipped_existing_cart')
                    <div class="alert alert-secondary">
                        Este pedido ya habia sido procesado antes, por eso no se volvio a encolar el correo de confirmacion.
                    </div>
                @endif

                @if ($emailsQueued)
                    <p>En breve le enviaremos un mail de confirmacion del pedido.</p>
                @elseif ($processingStatus === 'existing' || $emailStatus === 'skipped_existing_cart')
                    <p>Este resultado corresponde a un pedido ya procesado, por lo que no se genero un nuevo envio de correo.</p>
                @endif
                <p>Para mayor seguridad, puede guardar esta informacion haciendo click en el boton <a href="#" id="onclick">Imprimir.</a></p>
                <label>
                    <a href="https://lagranjavilla.com/tienda/terminos_condiciones.pdf" target="_blank">Terminos y condiciones</a>
                </label>
            @else
                <p class="mt-3 mb-1"><strong>Detalle:</strong> {{ $result['action_description'] }}</p>
            @endif

            @if ($result['error_message'])
                <div class="alert alert-warning mt-3 mb-0">
                    {{ $result['error_message'] }}
                </div>
            @endif
        </div>
        <br>
    </div>

    <div class="container">
        <div class="row">
            <div class="col text-center">
                <a href="{{ route('visanet.order.checkout', ['orderId' => $order->intCartId, 'ts' => $bridgeQuery['ts'], 'sig' => $bridgeQuery['sig']]) }}" class="btn btn-warning color">
                    {{ $approved ? 'Finalizar' : 'Regresar' }}
                </a>
            </div>
        </div>
    </div>

    <div class="custom-modal" id="info-modal">
        <div class="custom-modal-content" id="modal-content">
            <span class="custom-modal-close" id="close-modal">&times;</span>
            <h4 class="mb-3">Informacion adicional</h4>
            <p class="mb-0">Tu compra fue aprobada y esta visita cae dentro del rango especial configurado para mostrar este aviso.</p>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var printTrigger = document.getElementById('onclick');

            if (printTrigger) {
                printTrigger.addEventListener('click', function (event) {
                    event.preventDefault();
                    imprimirElemento(document.querySelector('#PagoVisa'));
                });
            }

            @if ($modalVisible)
                var modal = document.getElementById('info-modal');
                var closeButton = document.getElementById('close-modal');

                if (modal) {
                    modal.style.display = 'block';
                    modal.classList.add('show');
                }

                if (closeButton) {
                    closeButton.addEventListener('click', function () {
                        modal.style.display = 'none';
                        modal.classList.remove('show');
                    });
                }
            @endif
        });

        function imprimirElemento(elemento) {
            var ventana = window.open('', 'PRINT', 'height=500,width=900');
            ventana.document.write('<html><head><title>' + document.title + '</title>');
            ventana.document.write('<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">');
            ventana.document.write('</head><body style="padding:20px;">');
            ventana.document.write(elemento.innerHTML);
            ventana.document.write('</body></html>');
            ventana.document.close();
            ventana.focus();
            ventana.onload = function () {
                ventana.print();
                ventana.close();
            };
        }
    </script>
</body>
</html>
