<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Información Legal - SebZah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-cafe: #f6f1ea;
            --surface-card: #fffdf9;
            --surface-pill: #efe7dc;
            --espresso: #2c1d14;
            --roast: #5a3b28;
            --caramel: #b86b35;
            --text-muted: #6e5d52;
            --border-soft: #e2d6c6;
            --shadow-soft: 0 12px 30px rgba(44, 29, 20, 0.07);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            line-height: 1.65;
            color: var(--espresso);
            background: var(--bg-cafe);
            background-image: radial-gradient(circle at top right, rgba(184, 107, 53, 0.08), transparent 45%);
            margin: 0;
            padding: 36px 20px;
            box-sizing: border-box;
        }

        .legal-container {
            max-width: 820px;
            margin: 0 auto;
            background: var(--surface-card);
            border: 1px solid var(--border-soft);
            border-radius: 18px;
            padding: 34px 38px;
            box-shadow: var(--shadow-soft);
            box-sizing: border-box;
        }

        .cafe-tag {
            display: inline-block;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--caramel);
            background: rgba(184, 107, 53, 0.12);
            padding: 5px 12px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        h1 {
            font-family: 'Fraunces', serif;
            color: var(--espresso);
            font-size: 1.95rem;
            font-weight: 700;
            margin: 0 0 22px;
            border-bottom: 1px solid var(--border-soft);
            padding-bottom: 14px;
            line-height: 1.2;
        }

        h3 {
            font-family: 'Fraunces', serif;
            color: var(--roast);
            font-size: 1.2rem;
            font-weight: 600;
            margin-top: 26px;
            margin-bottom: 10px;
        }

        p {
            margin: 0 0 14px;
            color: var(--espresso);
            font-size: 0.98rem;
        }

        ul {
            margin: 8px 0 22px;
            padding-left: 22px;
            color: var(--espresso);
        }

        li {
            margin-bottom: 8px;
            padding-left: 4px;
        }

        li::marker {
            color: var(--caramel);
            font-weight: 700;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 24px;
            padding: 9px 18px;
            border-radius: 999px;
            background: var(--surface-pill);
            border: 1px solid var(--border-soft);
            color: var(--roast);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.92rem;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .back-link:hover {
            background: var(--border-soft);
            color: var(--espresso);
        }

        @media (max-width: 640px) {
            body {
                padding: 16px 12px;
            }
            .legal-container {
                padding: 22px 18px;
                border-radius: 14px;
            }
            h1 {
                font-size: 1.55rem;
            }
            h3 {
                font-size: 1.08rem;
            }
        }
    </style>
</head>
<body>

    <main class="legal-container">
        <span class="cafe-tag">Información Legal</span>
        <h1>Política de Privacidad</h1>

        <p>En <strong>SebZah</strong>, valoramos la privacidad de nuestros comensales y clientes. Esta Política de Privacidad explica cómo recopilamos, utilizamos y protegemos la información que nos proporcionas al consultar nuestro menú y realizar pedidos.</p>

        <h3>Información que recopilamos</h3>
        <p>Recopilamos únicamente la información necesaria para preparar y entregarte un buen servicio, tales como: nombre, número de teléfono, correo electrónico y dirección de entrega o referencia de pedido cuando ordenas desde nuestro menú o te comunicas con nosotros.</p>

        <h3>Uso de la información</h3>
        <p>Tus datos son utilizados exclusivamente para:</p>
        <ul>
            <li>Preparar, procesar y gestionar tus pedidos de bebidas, café, panadería y alimentos del menú.</li>
            <li>Coordinar la entrega o recolección de tu orden en tiempo y forma.</li>
            <li>Atender comentarios, reservaciones o dudas sobre el estado de tu pedido.</li>
        </ul>

        <h3>Protección de datos</h3>
        <p>Nos comprometemos a no compartir, vender ni distribuir tu información personal con terceros, salvo cuando sea necesario para completar la entrega de tu pedido o cuando lo requiera la ley.</p>

        <a href="javascript:history.back()" class="back-link">« Volver atrás</a>
    </main>

</body>
</html>