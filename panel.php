<?php
session_start();

if (!isset($_SESSION['admin_logueado']) || $_SESSION['admin_logueado'] !== true) {
    header("Location: login.php");
    exit();
}

ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

$conexion = new mysqli("localhost", "root", "", "segatec2_tienda");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Actualizamos la consulta para que traiga el nombre de la categoría con un LEFT JOIN
$consulta_sql = "SELECT p.*, c.nombre AS nombre_categoria FROM productos p LEFT JOIN categorias c ON p.categoria_id = c.id ORDER BY p.id DESC";
$resultado = $conexion->query($consulta_sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - SebZha</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-cafe: #f6f1ea;
            --surface-card: #fffdf9;
            --surface-header: #efe7dc;
            --espresso: #2c1d14;
            --roast: #5a3b28;
            --caramel: #b86b35;
            --caramel-hover: #9d5726;
            --text-muted: #6e5d52;
            --border-soft: #e2d6c6;
            --edit-bg: #eef5ec;
            --edit-color: #2f6b2e;
            --edit-border: #c5dcc0;
            --danger: #b83227;
            --danger-bg: #fdf1f0;
            --danger-border: #e3c2be;
            --shadow-soft: 0 12px 30px rgba(44, 29, 20, 0.07);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-cafe);
            background-image: radial-gradient(circle at top right, rgba(184, 107, 53, 0.08), transparent 45%);
            color: var(--espresso);
            margin: 0;
            padding: 32px 20px;
            box-sizing: border-box;
        }

        .panel-container {
            max-width: 1120px;
            margin: 0 auto;
            background: var(--surface-card);
            padding: 32px;
            border-radius: 18px;
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-soft);
            box-sizing: border-box;
        }

        .panel-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding-bottom: 20px;
            margin-bottom: 24px;
            border-bottom: 1px solid var(--border-soft);
        }

        .header-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .cafe-tag {
            display: inline-block;
            font-size: 0.76rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--caramel);
            background: rgba(184, 107, 53, 0.12);
            padding: 4px 12px;
            border-radius: 999px;
            margin-bottom: 8px;
        }

        h1 {
            font-family: 'Fraunces', serif;
            color: var(--espresso);
            font-size: 1.9rem;
            font-weight: 700;
            margin: 0;
            line-height: 1.2;
        }

        .btn-nuevo {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 12px 20px;
            background-color: var(--caramel);
            color: #fffdf9;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.94rem;
            transition: background 0.2s ease, transform 0.12s ease;
        }

        .btn-nuevo:hover {
            background-color: var(--caramel-hover);
        }

        .btn-nuevo:active {
            transform: scale(0.99);
        }

        .btn-cerrar-sesion {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 18px;
            background-color: var(--danger-bg);
            color: var(--danger);
            border: 1px solid var(--danger-border);
            text-decoration: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.94rem;
            transition: background 0.2s ease, border-color 0.2s ease, transform 0.12s ease;
        }

        .btn-cerrar-sesion:hover {
            background-color: #fae1df;
            border-color: var(--danger);
        }

        .btn-cerrar-sesion:active {
            transform: scale(0.99);
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            border: 1px solid var(--border-soft);
            border-radius: 12px;
            background: var(--surface-card);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }

        th, td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid var(--border-soft);
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background-color: rgba(239, 231, 220, 0.45);
        }

        th {
            background-color: var(--surface-header);
            color: var(--roast);
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-weight: 700;
        }

        td:last-child {
            white-space: nowrap;
        }

        .img-preview {
            width: 62px;
            height: 62px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid var(--border-soft);
            background: var(--surface-header);
            display: block;
        }

        .product-name {
            font-weight: 700;
            color: var(--espresso);
        }

        .price-cell {
            font-weight: 700;
            color: var(--roast);
            white-space: nowrap;
        }

        .badge-categoria {
            display: inline-block;
            background-color: var(--surface-header);
            border: 1px solid var(--border-soft);
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--roast);
        }

        .btn-editar {
            display: inline-block;
            background-color: var(--edit-bg);
            color: var(--edit-color);
            border: 1px solid var(--edit-border);
            padding: 7px 13px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.86rem;
            font-weight: 600;
            margin-right: 6px;
            transition: background 0.2s ease, border-color 0.2s ease;
        }

        .btn-editar:hover {
            background-color: #dfeedb;
            border-color: #9ec598;
        }

        .btn-eliminar {
            display: inline-block;
            background-color: var(--danger-bg);
            color: var(--danger);
            border: 1px solid var(--danger-border);
            padding: 7px 13px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.86rem;
            font-weight: 600;
            transition: background 0.2s ease, border-color 0.2s ease;
        }

        .btn-eliminar:hover {
            background-color: #fae1df;
            border-color: var(--danger);
        }

        @media (max-width: 768px) {
            body {
                padding: 16px 12px;
            }
            .panel-container {
                padding: 20px 16px;
                border-radius: 14px;
            }
            h1 {
                font-size: 1.55rem;
            }
            .header-actions {
                width: 100%;
            }
            .btn-nuevo,
            .btn-cerrar-sesion {
                flex: 1 1 auto;
                justify-content: center;
                box-sizing: border-box;
            }
        }
    </style>
</head>
<body>

<div class="panel-container">
    <div class="panel-header">
        <div>
            <span class="cafe-tag">Cafetería SebZah</span>
            <h1>Administración de Menú</h1>
        </div>
        <div class="header-actions">
            <a href="agregar_producto.php" class="btn-nuevo">+ Agregar Nuevo Producto</a>
            <a href="login.php" class="btn-cerrar-sesion">Cerrar sesión</a>
        </div>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Imagen</th>
                    <th>Nombre del Producto</th>
                    <th>Sección</th> 
                    <th>Precio</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($producto = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $producto['id']; ?></td>
                    <td>
                        <img src="<?php echo $producto['imagen']; ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>" class="img-preview" onerror="this.src='/img/placeholder.jpg';">
                    </td>
                    <td class="product-name"><?php echo $producto['nombre']; ?></td>
                    <td>
                        <span class="badge-categoria">
                            <?php echo $producto['nombre_categoria'] ? htmlspecialchars($producto['nombre_categoria']) : 'Sin asignar'; ?>
                        </span>
                    </td>
                    <td class="price-cell">MX$<?php echo number_format($producto['precio'], 2); ?></td>
                    <td>
                        <a href="editar_producto.php?id=<?php echo $producto['id']; ?>" class="btn-editar">Editar</a>
                        <a href="eliminar_producto.php?id=<?php echo $producto['id']; ?>" class="btn-eliminar" onclick="return confirm('¿Seguro que deseas eliminar este producto? Esta acción no se puede deshacer.');">Eliminar</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>