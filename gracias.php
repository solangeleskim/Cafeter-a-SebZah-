<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gracias por tu compra - SebZah</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f6f1eb;
            background-image: radial-gradient(#e5dacb 1px, transparent 1px);
            background-size: 20px 20px;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .thank-you-container {
            background: #fffdf9;
            padding: 40px;
            border-radius: 16px;
            border: 1px solid #eadfd1;
            box-shadow: 0 10px 28px rgba(59, 36, 20, 0.08);
            max-width: 500px;
            width: 100%;
            text-align: center;
            box-sizing: border-box;
        }
        .cafe-tag {
            display: inline-block;
            background-color: #f3e8da;
            color: #6f4427;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 5px 12px;
            border-radius: 999px;
            margin-bottom: 16px;
        }
        .icon-success {
            width: 80px;
            height: 80px;
            background: #efe3d5;
            border: 2px solid #d7bfa3;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px auto;
        }
        .icon-success svg {
            width: 42px;
            height: 42px;
            color: #4a2c18;
        }
        h1 {
            color: #2f1b0e;
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 26px;
        }
        .message {
            color: #5c4636;
            line-height: 1.6;
            margin-bottom: 25px;
            font-size: 16px;
        }
        .message strong {
            color: #3b2414;
        }
        .order-info {
            background: #faf4ec;
            border-left: 4px solid #c68b59;
            padding: 15px 20px;
            border-radius: 6px;
            margin-bottom: 30px;
            text-align: left;
            font-size: 14px;
            color: #5c4636;
            line-height: 1.5;
        }
        .btn-home {
            display: inline-block;
            background-color: #4a2c18;
            color: #fffdf9;
            text-decoration: none;
            padding: 14px 30px;
            border-radius: 10px;
            font-weight: bold;
            font-size: 16px;
            transition: background-color 0.2s, transform 0.1s;
            width: 100%;
            box-sizing: border-box;
        }
        .btn-home:hover {
            background-color: #351e0f;
        }
        .btn-home:active {
            transform: scale(0.98);
        }

        /* Ajustes para celulares */
        @media (max-width: 480px) {
            .thank-you-container {
                padding: 30px 20px;
            }
            h1 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>

    <div class="thank-you-container">
        <span class="cafe-tag">Cafetería SebZah</span>

        <div class="icon-success">
            <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"></path>
            </svg>
        </div>

        <h1>¡Pedido confirmado!</h1>
        
        <p class="message">
            Muchas gracias por tu compra en <strong>SebZah</strong>. Ya estamos preparando tu pedido con todo el sabor de casa.
        </p>

        <a href="index.php" class="btn-home">Volver al menú</a>
    </div>

</body>
</html>