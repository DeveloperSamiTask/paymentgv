<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Respuesta Niubiz</title>
    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(180deg, #fffdf8 0%, #eef5e8 100%);
            color: #152019;
        }
        .shell {
            max-width: 920px;
            margin: 0 auto;
            padding: 48px 20px 60px;
        }
        .card {
            background: #fff;
            border-radius: 24px;
            padding: 26px;
            box-shadow: 0 16px 34px rgba(21, 32, 25, 0.1);
        }
        a {
            color: #0d6b31;
            text-decoration: none;
            font-weight: 700;
        }
        pre {
            margin-top: 18px;
            padding: 16px;
            border-radius: 18px;
            background: #101b14;
            color: #effff1;
            overflow: auto;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <main class="shell">
        <section class="card">
            <h1>Respuesta de prueba</h1>
            <p>Esta pantalla solo recibe el retorno del checkout de prueba para confirmar que el formulario ya puede hablar con Niubiz.</p>

            <pre>{{ json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>

            <p><a href="{{ route('visanet.test.index') }}">Volver a la prueba</a></p>
        </section>
    </main>
</body>
</html>
