<?php
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

$host = "localhost";
$user = "root";
$password = "";
$database = "segatec2_tienda";

$conexion = new mysqli($host, $user, $password, $database);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$mensaje = "";
$tipo_mensaje = "";
$id_producto = $_GET['id'] ?? null;

if (!$id_producto) {
    die("Error: No se especificó ningún ID de producto.");
}

$sql_select = "SELECT nombre, precio, descripcion_larga, imagen, categoria_id FROM productos WHERE id = ?";
$stmt = $conexion->prepare($sql_select);
$stmt->bind_param("i", $id_producto);
$stmt->execute();
$resultado = $stmt->get_result();

if (!$resultado) {
    die("Error en la consulta de productos: " . $conexion->error);
}

$producto = $resultado->fetch_assoc();
$stmt->close();

if (!$producto) {
    die("Error: El producto no existe.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $descripcion_larga = $_POST['descripcion_larga'];
    $categoria_id = $_POST['categoria_id']; 
    
    $ruta_final = $producto['imagen']; 
    $primera_imagen = ""; 

    if (!empty($_FILES['imagenes']['name'][0])) {
        
        $carpeta_servidor = $_SERVER['DOCUMENT_ROOT'] . "/tienda/img/productos/" . $id_producto . "/";
        $carpeta_db = "img/productos/" . $id_producto . "/";
        if (!file_exists($carpeta_servidor)) {
            if (!mkdir($carpeta_servidor, 0777, true)) {
                $error = error_get_last();
                die("ERROR AL CREAR CARPETA: No se pudo crear " . $carpeta_servidor . " - " . $error['message']);
            }
        }

        $sql_borrar_galeria = "DELETE FROM producto_imagenes WHERE producto_id = ?";
        $stmt_borrar = $conexion->prepare($sql_borrar_galeria);
        $stmt_borrar->bind_param("i", $id_producto);
        $stmt_borrar->execute();
        $stmt_borrar->close();

        foreach($_FILES['imagenes']['tmp_name'] as $key => $tmp_name){
            if($tmp_name != "") {
                $nombre_archivo = basename($_FILES['imagenes']['name'][$key]);
                
                $ruta_fisica = $carpeta_servidor . $nombre_archivo;
                $ruta_para_bd = $carpeta_db . $nombre_archivo;

                if(move_uploaded_file($tmp_name, $ruta_fisica)){
                    $sql_img = "INSERT INTO producto_imagenes (producto_id, ruta_imagen, principal) VALUES (?, ?, 0)";
                    $stmt_img = $conexion->prepare($sql_img);
                    $stmt_img->bind_param("is", $id_producto, $ruta_para_bd);
                    $stmt_img->execute();
                    $stmt_img->close();

                    if ($primera_imagen === "") {
                        $primera_imagen = $ruta_para_bd;
                    }

                } else {
                    $error = error_get_last();
                    die("ERROR AL MOVER IMAGEN: " . $error['message']);
                }
            }
        }

        if ($primera_imagen !== "") {
            $ruta_final = $primera_imagen;
        }
    }

    $sql_update = "UPDATE productos SET nombre = ?, precio = ?, descripcion_larga = ?, categoria_id = ?, imagen = ? WHERE id = ?";
    $stmt = $conexion->prepare($sql_update);
    $stmt->bind_param("sdsisi", $nombre, $precio, $descripcion_larga, $categoria_id, $ruta_final, $id_producto);

    if ($stmt->execute()) {
        $mensaje = "¡Producto actualizado con éxito!";
        $tipo_mensaje = "success";
        
        header("Location: panel.php");
        exit();
    } else {
        $mensaje = "Error al actualizar los datos: " . $conexion->error;
        $tipo_mensaje = "error";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel - Editar Producto</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; padding: 20px; }
        .admin-container { max-width: 500px; margin: 40px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h2 { color: #333; margin-top: 0; text-align: center; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: bold; color: #555; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        .form-group textarea { height: 100px; resize: none; }
        .img-actual { display: block; max-width: 120px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
        .btn-guardar { background: #007bff; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; }
        .btn-guardar:hover { background: #0056b3; }
        .btn-regresar { display: block; text-align: center; margin-top: 15px; color: #6c757d; text-decoration: none; font-size: 14px; }
        .alerta { padding: 12px; margin-bottom: 20px; border-radius: 4px; text-align: center; font-weight: bold; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>

<div class="admin-container">
    <h2>Editar Producto</h2>

    <?php if (!empty($mensaje)): ?>
        <div class="alerta <?php echo $tipo_mensaje; ?>">
            <?php echo $mensaje; ?>
        </div>
    <?php endif; ?>

    <form action="editar_producto.php?id=<?php echo $id_producto; ?>" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Nombre del Producto</label>
            <input type="text" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>
        </div>

        <div class="form-group">
            <label>Precio ($ MXN)</label>
            <input type="number" name="precio" step="0.01" value="<?php echo htmlspecialchars($producto['precio']); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Sección / Categoría</label>
            <select name="categoria_id" required>
                <option value="">Selecciona una sección...</option>
                <?php
                $sql_cat = "SELECT * FROM categorias";
                $res_cat = $conexion->query($sql_cat);
                while($cat = $res_cat->fetch_assoc()){
                    // Comprobamos si el ID de la categoría actual coincide con el que el producto ya tiene asignado en la BD
                    $selected = ($cat['id'] == $producto['categoria_id']) ? 'selected' : '';
                    echo '<option value="'.$cat['id'].'" '.$selected.'>'.htmlspecialchars($cat['nombre']).'</option>';
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Descripción</label>
            <textarea name="descripcion_larga" required><?php echo htmlspecialchars($producto['descripcion_larga']); ?></textarea>
        </div>

        <div class="form-group">
            <label>Imagen Actual</label>
            <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" class="img-actual" alt="Foto del producto">
            
            <label>Actualizar imágenes del producto (Selecciona varias para el carrusel):</label>
            <input type="file" name="imagenes[]" multiple>
        </div>

        <button type="submit" class="btn-guardar">Guardar Cambios</button>
        <a href="panel.php" class="btn-regresar">← Volver al inicio</a>
    </form>
</div>

</body>
</html>
<?php $conexion->close(); ?>