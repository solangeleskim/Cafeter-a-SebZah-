<?php
$conexion = new mysqli("localhost", "root", "", "segatec2_tienda");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sql = "SELECT * FROM productos WHERE id = $id";
$resultado = $conexion->query($sql);

if ($resultado && $resultado->num_rows > 0) {
    $producto = $resultado->fetch_assoc();
} else {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $producto['nombre']; ?> Cafeteria SebZha</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css"> 
    <style>
        :root {
            --bg-cafe: #f6f1ea;
            --surface-card: #fffdf9;
            --surface-pill: #efe7dc;
            --espresso: #2c1d14;
            --roast: #5a3b28;
            --caramel: #b86b35;
            --caramel-hover: #9d5726;
            --text-muted: #6e5d52;
            --border-soft: #e2d6c6;
            --shadow-soft: 0 12px 30px rgba(44, 29, 20, 0.07);
        }

        body {
            margin: 0;
            padding: 0;
            background: var(--bg-cafe);
            background-image: radial-gradient(circle at top right, rgba(184, 107, 53, 0.08), transparent 45%);
            color: var(--espresso);
            font-family: 'Plus Jakarta Sans', sans-serif;
            line-height: 1.6;
        }

        .detail-container {
            max-width: 1120px;
            margin: 36px auto;
            padding: 0 20px;
            box-sizing: border-box;
        }

        .detail-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 24px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 999px;
            background: var(--surface-pill);
            color: var(--roast);
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            border: 1px solid var(--border-soft);
            transition: background 0.2s ease, color 0.2s ease;
        }

        .btn-back:hover {
            background: var(--border-soft);
            color: var(--espresso);
        }

        .product-detail {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 36px;
            background: var(--surface-card);
            border: 1px solid var(--border-soft);
            border-radius: 18px;
            padding: 32px;
            box-shadow: var(--shadow-soft);
            align-items: start;
        }

        .product-detail__img {
            width: 100%;
            min-width: 0;
        }

        .product-carousel {
            display: flex;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            border-radius: 14px;
            border: 1px solid var(--border-soft);
            background: var(--surface-pill);
            scrollbar-width: thin;
            scrollbar-color: var(--caramel) var(--surface-pill);
        }

        .product-carousel img {
            min-width: 100%;
            max-height: 400px;
            scroll-snap-align: start;
            object-fit: contain;
            display: block;
        }

        .carousel-hint {
            margin: 10px 0 0;
            font-size: 0.82rem;
            color: var(--text-muted);
            text-align: center;
        }

        .product-detail__info {
            min-width: 0;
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

        .product-detail__info h1 {
            font-family: 'Fraunces', serif;
            font-size: 2.05rem;
            font-weight: 700;
            margin: 0;
            color: var(--espresso);
            line-height: 1.2;
        }

        .product-detail__price {
            font-family: 'Fraunces', serif;
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--roast);
            margin: 16px 0 24px;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--border-soft);
        }

        .product-detail__description {
            background: var(--bg-cafe);
            border: 1px solid var(--border-soft);
            border-radius: 12px;
            padding: 20px;
        }

        .product-detail__description h3 {
            margin: 0 0 10px;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--roast);
            font-weight: 700;
        }

        .product-detail__description p {
            margin: 0;
            color: var(--espresso);
            font-size: 0.98rem;
        }

        @media (max-width: 768px) {
            .detail-container {
                margin: 18px auto;
                padding: 0 12px;
            }
            .product-detail {
                grid-template-columns: 1fr;
                gap: 24px;
                padding: 20px 16px;
                border-radius: 14px;
            }
            .product-detail__info h1 {
                font-size: 1.6rem;
            }
            .product-detail__price {
                font-size: 1.4rem;
                margin: 12px 0 18px;
            }
            .product-carousel img {
                max-height: 300px;
            }
        }
    </style>
</head>
<body>

    <div class="detail-container">
        <div class="detail-nav">
            <a href="index.php" class="btn-back">← Volver al Menú</a>
            <a href="carrito.php" class="btn-back">← Volver al Pedido</a>
        </div>

        <section class="product-detail">
            <div class="product-detail__img">
                <div class="product-carousel">
                    <?php
                    $id_prod_detalle = $producto['id'];
                    $query_carrusel = "SELECT ruta_imagen FROM producto_imagenes WHERE producto_id = '$id_prod_detalle'";
                    $resultado_carrusel = mysqli_query($conexion, $query_carrusel);

                    if ($resultado_carrusel && mysqli_num_rows($resultado_carrusel) > 0): 
                        while ($fila_img = mysqli_fetch_assoc($resultado_carrusel)): 
                    ?>
                        <img src="<?php echo $fila_img['ruta_imagen']; ?>" alt="<?php echo $producto['nombre']; ?>">
                    <?php 
                        endwhile; 
                    else: 
                    ?>
                        <img src="tienda/img/placeholder.jpg" alt="Sin imagen">
                    <?php endif; ?>
                </div>
            </div>

            <div class="product-detail__info">
                <span class="cafe-tag">Cafeteria SebZha</span>
                <h1><?php echo $producto['nombre']; ?></h1>
                
                <p class="product-detail__price">MX$<?php echo number_format($producto['precio'], 2); ?></p>
                
                <div class="product-detail__description">
                    <h3>Ingredientes</h3>
                    <p><?php echo $producto['descripcion_larga']; ?></p>
                </div>
            </div>
        </section>
    </div>

</body>
</html>