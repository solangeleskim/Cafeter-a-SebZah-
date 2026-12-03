<?php
session_start();
$conexion = new mysqli("localhost", "root", "", "segatec2_tienda");
if (isset($_GET['eliminar'])) {
    $index = $_GET['eliminar'];
    if (isset($_SESSION['carrito'][$index])) {
        unset($_SESSION['carrito'][$index]);
        $_SESSION['carrito'] = array_values($_SESSION['carrito']);
        header('Location: carrito.php');
        exit();
    }
}

if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
    $carrito_valido = []; 
    
    foreach ($_SESSION['carrito'] as $id) {
        $query_verificacion = $conexion->query("SELECT id FROM productos WHERE id = '$id'");
        
        if ($query_verificacion && $query_verificacion->num_rows > 0) {
            $carrito_valido[] = $id;
        }
    }
    $_SESSION['carrito'] = $carrito_valido;
}

$total = 0; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MI PEDIDO — Cafetería</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">
    <style>
        :root {
            --bg-cafe: #f6f1ea;
            --surface-card: #fffdf9;
            --surface-sidebar: #efe7dc;
            --espresso: #2c1d14;
            --roast: #5a3b28;
            --caramel: #b86b35;
            --caramel-hover: #9d5726;
            --text-muted: #6e5d52;
            --border-soft: #e2d6c6;
            --danger: #b83227;
            --danger-bg: #fdf1f0;
            --shadow-soft: 0 10px 28px rgba(44, 29, 20, 0.06);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            padding: 0;
            background: var(--bg-cafe);
            background-image: radial-gradient(circle at top right, rgba(184, 107, 53, 0.08), transparent 45%);
            color: var(--espresso);
            line-height: 1.5;
        }

        .cart-wrapper {
            display: flex;
            gap: 28px;
            max-width: 1120px;
            margin: 36px auto;
            padding: 0 20px;
            align-items: flex-start;
        }

        .cart-main {
            flex: 3;
            background: var(--surface-card);
            padding: 28px 30px;
            border-radius: 16px;
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-soft);
            box-sizing: border-box;
            width: 100%;
        }

        .cart-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: baseline;
            gap: 12px;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--border-soft);
        }

        .cart-main h1 {
            font-family: 'Fraunces', serif;
            margin: 0;
            font-size: 1.9rem;
            font-weight: 700;
            color: var(--espresso);
            letter-spacing: -0.01em;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            color: var(--roast);
            font-weight: 600;
            font-size: 0.92rem;
            padding: 7px 14px;
            border-radius: 999px;
            background: var(--surface-sidebar);
            transition: background 0.2s ease, color 0.2s ease;
        }

        .back-link:hover {
            background: var(--border-soft);
            color: var(--espresso);
        }

        .empty-cart {
            margin-top: 28px;
            padding: 36px 24px;
            text-align: center;
            background: var(--bg-cafe);
            border: 1px dashed var(--border-soft);
            border-radius: 12px;
            color: var(--text-muted);
            font-size: 1rem;
        }

        .cart-items-container {
            margin-top: 22px;
        }

        .product-card-cart {
            display: flex;
            background: var(--surface-card);
            border: 1px solid var(--border-soft);
            padding: 16px 18px;
            margin-bottom: 14px;
            border-radius: 12px;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .product-card-cart:hover {
            border-color: #cbb8a2;
            box-shadow: 0 4px 14px rgba(44, 29, 20, 0.05);
        }

        .product-card-cart-inner {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1;
            min-width: 0;
        }

        .product-img {
            width: 84px;
            height: 84px;
            object-fit: cover;
            border-radius: 10px;
            flex-shrink: 0;
            border: 1px solid var(--border-soft);
            background: var(--surface-sidebar);
        }

        .product-info {
            flex: 1;
            min-width: 0;
        }

        .product-info h3 {
            margin: 0;
            font-family: 'Fraunces', serif;
            font-size: 1.12rem;
            font-weight: 600;
            color: var(--espresso);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .product-price {
            margin: 5px 0 6px;
            color: var(--roast);
            font-weight: 700;
            font-size: 0.98rem;
        }

        .product-detail-link {
            font-size: 0.85rem;
            color: var(--caramel);
            font-weight: 600;
            text-decoration: none;
        }

        .product-detail-link:hover {
            text-decoration: underline;
            color: var(--caramel-hover);
        }

        .cart-sidebar {
            flex: 1;
            background: var(--surface-sidebar);
            padding: 24px;
            border-radius: 16px;
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-soft);
            box-sizing: border-box;
            width: 100%;
            position: sticky;
            top: 24px;
        }

        .cart-sidebar h3 {
            margin: 0;
            font-size: 0.92rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
            font-weight: 700;
        }

        .subtotal-amount {
            margin: 10px 0 20px;
            font-family: 'Fraunces', serif;
            font-size: 1.85rem;
            font-weight: 700;
            color: var(--espresso);
        }

        .btn-chekout {
            display: block;
            background: var(--caramel);
            border: 1px solid var(--caramel);
            padding: 13px 16px;
            width: 100%;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 700;
            font-size: 0.98rem;
            text-align: center;
            text-decoration: none;
            color: #fffdf9;
            box-sizing: border-box;
            transition: background 0.2s ease, transform 0.12s ease;
        }

        .btn-chekout:hover {
            background: var(--caramel-hover);
            border-color: var(--caramel-hover);
        }

        .btn-chekout:active {
            transform: scale(0.99);
        }

        .btn-contact { 
            display: block; 
            background: var(--roast); 
            padding: 12px; 
            width: 100%; 
            border-radius: 10px; 
            cursor: pointer; 
            font-weight: 600; 
            text-align: center; 
            text-decoration: none; 
            color: #fffdf9; 
            box-sizing: border-box; 
        }

        .btn-eliminar { 
            background: transparent; 
            color: var(--danger);
            border: 1px solid #e3c2be; 
            padding: 8px 14px; 
            cursor: pointer; 
            border-radius: 8px; 
            font-size: 0.9rem; 
            font-weight: 600;
            transition: all 0.2s ease; 
            -webkit-appearance: none; 
            appearance: none;
            text-align: center;
        }

        .btn-eliminar:hover { 
            background: var(--danger-bg); 
            border-color: var(--danger); 
        }
       
        @media (max-width: 768px) {
            .cart-wrapper {
                flex-direction: column;
                padding: 0 12px;
                margin: 16px auto;
                gap: 16px;
            }
            .cart-sidebar {
                order: -1;
                position: static;
                padding: 20px;
            } 
            .cart-main {
                padding: 20px 16px;
                border-radius: 14px;
            }
            .cart-main h1 {
                font-size: 1.55rem;
            }
            .product-card-cart {
                flex-direction: column;
                align-items: stretch;
                text-align: left;
                padding: 14px;
            }
            .product-card-cart-inner {
                display: flex;
                width: 100%;
                gap: 12px;
                align-items: center;
            }
            .product-img {
                width: 72px;
                height: 72px;
            }
            .product-card-cart form {
                width: 100%;
                margin-top: 12px;
                display: block;
                box-sizing: border-box;
            }
            .btn-eliminar {
                width: 100%;
                padding: 11px;
                font-weight: 700;
                font-size: 0.95rem;
            } 
        }
    </style>
</head>
<body>
    <div class="cart-wrapper">
        <div class="cart-main">
            <div class="cart-header">
                <h1>Mi Pedido</h1>
                <a href="index.php" class="back-link">← Volver al menú</a>
            </div>
               
            <?php if (empty($_SESSION['carrito'])): ?>
                <p class="empty-cart">Tu carrito está vacío.</p>
            <?php else: ?>
                <div class="cart-items-container">
                    <?php 
                    $total = 0; 
                    foreach ($_SESSION['carrito'] as $index => $id): 
                        $query = $conexion->query("SELECT * FROM productos WHERE id = '$id'");
                        $item = $query->fetch_assoc();
                        
                        if ($item):
                            $total += $item['precio'];
                    ?>
                        <div class="product-card-cart">
                            <div class="product-card-cart-inner">
                                <img src="<?php echo $item['imagen']; ?>" alt="<?php echo htmlspecialchars($item['nombre']); ?>" class="product-img">
                                <div class="product-info">
                                    <h3><?php echo $item['nombre']; ?></h3>
                                    <p class="product-price">MX$<?php echo number_format($item['precio'], 2); ?></p>
                                    <a href="producto.php?id=<?php echo $id; ?>" class="product-detail-link">Ver detalles</a>
                                </div>
                            </div>
                            <form action="carrito.php" method="GET">
                                <input type="hidden" name="eliminar" value="<?php echo $index; ?>">
                                <button type="submit" class="btn-eliminar">Eliminar</button>
                            </form>
                        </div>
                    <?php endif; endforeach; ?>
                </div>
            <?php endif; ?>
            
            <?php
            $_SESSION['total_a_pagar'] = isset($total) ? $total : 0;
            ?>
        </div>

        <aside class="cart-sidebar">
            <h3>Subtotal (<?php echo empty($_SESSION['carrito']) ? 0 : count($_SESSION['carrito']); ?> productos)</h3>
            <h2 class="subtotal-amount">MX$<?php echo number_format(isset($total) ? $total : 0, 2); ?></h2>
            <a href="chekout.php" class="btn-chekout">Proceder al pago</a>
        </aside>
    </div>
</body>
</html>