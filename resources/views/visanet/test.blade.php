<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Niubiz</title>
    <style>
        :root {
            --green: #0d6b31;
            --lime: #79b63d;
            --sand: #f5f0e3;
            --ink: #142019;
            --line: #d8dfd1;
            --error: #9a2b2b;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at top left, rgba(121, 182, 61, 0.2), transparent 28%),
                linear-gradient(180deg, #fffdf8 0%, #eef5e8 100%);
            min-height: 100vh;
        }
        .shell {
            max-width: 1120px;
            margin: 0 auto;
            padding: 40px 20px 60px;
        }
        .hero {
            background: linear-gradient(135deg, rgba(13, 107, 49, 0.96), rgba(23, 142, 66, 0.92));
            color: #fff;
            border-radius: 28px;
            padding: 30px;
            box-shadow: 0 20px 46px rgba(13, 107, 49, 0.18);
        }
        .hero h1 {
            margin: 0 0 10px;
            font-size: clamp(2rem, 4vw, 3rem);
        }
        .hero p {
            margin: 0;
            line-height: 1.6;
            max-width: 780px;
        }
        .grid {
            display: grid;
            grid-template-columns: minmax(320px, 420px) 1fr;
            gap: 24px;
            margin-top: 24px;
        }
        .card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 14px 32px rgba(22, 44, 28, 0.08);
        }
        .card h2 {
            margin-top: 0;
        }
        label {
            display: block;
            margin: 14px 0 8px;
            font-weight: 600;
        }
        input {
            width: 100%;
            border: 1px solid #cfd8c7;
            border-radius: 14px;
            padding: 14px 16px;
            font-size: 1rem;
        }
        button {
            margin-top: 18px;
            width: 100%;
            border: 0;
            border-radius: 14px;
            padding: 14px 18px;
            background: var(--green);
            color: #fff;
            font-size: 1rem;
            cursor: pointer;
        }
        .muted {
            color: #607264;
            line-height: 1.55;
        }
        .error {
            margin-top: 16px;
            padding: 14px 16px;
            border-radius: 16px;
            background: rgba(154, 43, 43, 0.08);
            border: 1px solid rgba(154, 43, 43, 0.18);
            color: var(--error);
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border-radius: 999px;
            background: rgba(121, 182, 61, 0.15);
            color: var(--green);
            font-weight: 700;
            padding: 9px 14px;
        }
        .summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 14px;
            margin: 18px 0;
        }
        .summary div {
            border: 1px solid #e7ede3;
            border-radius: 18px;
            padding: 14px 16px;
        }
        .summary strong {
            display: block;
            margin-bottom: 6px;
            color: #55705d;
            font-size: 0.88rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .checkout-box {
            margin-top: 18px;
            padding: 18px;
            border: 1px dashed rgba(13, 107, 49, 0.22);
            border-radius: 18px;
            background: #fafdf8;
        }
        code, pre {
            font-family: Consolas, Monaco, monospace;
        }
        pre {
            margin: 16px 0 0;
            padding: 16px;
            border-radius: 18px;
            background: #101b14;
            color: #effff1;
            overflow: auto;
            line-height: 1.5;
        }
        @media (max-width: 900px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main class="shell">
        <section class="hero">
            <h1>Prueba visual de Niubiz</h1>
            <p>Esta pantalla sirve solo para validar que Niubiz devuelve la sesion y que aparece el boton web del checkout. No depende de la base heredada ni del flujo final todavia.</p>
        </section>

        <section class="grid">
            <article class="card">
                <h2>Datos de prueba</h2>
                <form method="POST" action="{{ route('visanet.test.create') }}">
                    @csrf

                    <label for="amount">Monto</label>
                    <input id="amount" name="amount" type="number" min="1" step="0.01" value="{{ old('amount', $input['amount']) }}" required>

                    <label for="product">Producto</label>
                    <input id="product" name="product" type="text" value="{{ old('product', $input['product']) }}" required>

                    <label for="email">Correo</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $input['email']) }}" required>

                    <button type="submit">Generar boton de Niubiz</button>
                </form>

                @if ($errors->any())
                    <div class="error">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if ($errorMessage)
                    <div class="error">
                        {{ $errorMessage }}
                    </div>
                @endif
            </article>

            <article class="card">
                <h2>Checkout</h2>

                @if ($sessionKey && $checkoutData)
                    <div class="badge">Sesion generada correctamente</div>

                    <div class="summary">
                        <div>
                            <strong>Monto</strong>
                            <span>S/ {{ $checkoutData['amount'] }}</span>
                        </div>
                        <div>
                            <strong>Producto</strong>
                            <span>{{ $checkoutData['product'] }}</span>
                        </div>
                        <div>
                            <strong>Pedido</strong>
                            <span>{{ $checkoutData['purchase_number'] }}</span>
                        </div>
                        <div>
                            <strong>Merchant</strong>
                            <span>{{ $checkoutData['merchant_id'] }}</span>
                        </div>
                    </div>

                    <p class="muted">Si todo esta bien, abajo debe mostrarse el boton o launcher del checkout web de Niubiz.</p>

                    <div class="checkout-box">
                        <form id="frmVisaNet" action="{{ route('visanet.test.response') }}" method="POST">
                            @csrf
                            <script src="{{ $checkoutData['js_url'] }}"
                                data-sessiontoken="{{ $sessionKey }}"
                                data-channel="web"
                                data-merchantid="{{ $checkoutData['merchant_id'] }}"
                                data-purchasenumber="{{ $checkoutData['purchase_number'] }}"
                                data-amount="{{ $checkoutData['amount'] }}"
                                data-expirationminutes="5"
                                data-timeouturl="{{ url()->current() }}">
                            </script>
                        </form>
                    </div>

                    <pre>{{ json_encode(['sessionKey' => $sessionKey, 'checkout' => $checkoutData], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                @else
                    <p class="muted">Completa el formulario de la izquierda para generar una sesion de prueba y verificar que Niubiz pinte el boton web.</p>
                @endif
            </article>
        </section>
    </main>
</body>
</html>
