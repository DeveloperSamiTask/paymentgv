<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - La Granja Villa</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f7f8f4;
            color: #1b271f;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .container {
            max-width: 560px;
            width: 100%;
            background: #ffffff;
            border-radius: 18px;
            padding: 48px 40px;
            box-shadow: 0 12px 28px rgba(0,0,0,0.08);
            text-align: center;
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
            color: #0e7205;
            margin-bottom: 32px;
            letter-spacing: 0.5px;
        }

        .error-code {
            font-size: 80px;
            font-weight: bold;
            color: #fce803;
            -webkit-text-stroke: 2px #001206;
            line-height: 1;
            margin-bottom: 16px;
        }

        .error-title {
            font-size: 22px;
            font-weight: bold;
            color: #1b271f;
            margin-bottom: 12px;
        }

        .error-message {
            font-size: 15px;
            color: #4a6b52;
            line-height: 1.6;
            margin-bottom: 32px;
        }

        .btn {
            display: inline-block;
            background: #0e7205;
            color: #ffffff;
            text-decoration: none;
            padding: 12px 28px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            transition: background 0.2s;
        }

        .btn:hover { background: #0a5c04; }

        .footer {
            margin-top: 40px;
            font-size: 12px;
            color: #8aab90;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">🌿 LA GRANJA VILLA</div>
        <div class="error-code">@yield('code')</div>
        <div class="error-title">@yield('title')</div>
        <div class="error-message">@yield('message')</div>
        <a href="https://lagranjavilla-tienda.com/" class="btn">Volver al inicio</a>
        <div class="footer">
            ¿Necesitas ayuda? Escríbenos a <strong>atencionalcliente@lagranjavilla.com</strong>
        </div>
    </div>
</body>
</html>
