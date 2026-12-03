<?php
session_start();
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);
$conexion = new mysqli("localhost", "root", "", "segatec2_tienda");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $descripcion_larga = $_POST['descripcion_larga'];
    $categoria_id = $_POST['categoria_id']; 
    $imagen_temporal = ""; 

    $sql = "INSERT INTO productos (nombre, precio, descripcion_larga, categoria_id, imagen) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("sdsis", $nombre, $precio, $descripcion_larga, $categoria_id, $imagen_temporal);

    if ($stmt->execute()) {
        $id_nuevo = $conexion->insert_id; 
        $primera_imagen = ""; 

        if (!empty($_FILES['imagenes']['name'][0])) {
            
            $carpeta_servidor = $_SERVER['DOCUMENT_ROOT'] . "/tienda/img/productos/" . $id_nuevo . "/";
            $carpeta_db = "img/productos/" . $id_nuevo . "/";

            if (!file_exists($carpeta_servidor)) {
                if (!mkdir($carpeta_servidor, 0777, true)) {
                    $error = error_get_last();
                    die("ERROR AL CREAR CARPETA: No se pudo crear " . $carpeta_servidor . " - " . $error['message']);
                }
            }

            foreach($_FILES['imagenes']['tmp_name'] as $key => $tmp_name){
                if($tmp_name != "") {
                    $nombre_archivo = basename($_FILES['imagenes']['name'][$key]);
                    
                    $ruta_fisica = $carpeta_servidor . $nombre_archivo;
                    $ruta_para_bd = $carpeta_db . $nombre_archivo;

                    if(move_uploaded_file($tmp_name, $ruta_fisica)){
                        $sql_img = "INSERT INTO producto_imagenes (producto_id, ruta_imagen, principal) VALUES (?, ?, 0)";
                        $stmt_img = $conexion->prepare($sql_img);
                    
                        $stmt_img->bind_param("is", $id_nuevo, $ruta_para_bd);
                        $stmt_img->execute();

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
                $sql_update = "UPDATE productos SET imagen = ? WHERE id = ?";
                $stmt_update = $conexion->prepare($sql_update);
                $stmt_update->bind_param("si", $primera_imagen, $id_nuevo);
                $stmt_update->execute();
            }
        }
        header("Location: panel.php");
        exit();
    } else {
        echo "Error al guardar: " . $conexion->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Producto - SEGA</title>
    <style>
        body { font-family: 'Helvetica Neue', Arial, sans-serif; background-color: #f5f5f5; padding: 20px; }
        .form-container { max-width: 500px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #1a1a1a; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; }
        input, textarea, select { width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: inherit; }
        button { width: 100%; padding: 12px; background-color: #1a1a1a; color: white; border: none; border-radius: 4px; font-size: 16px; font-weight: bold; cursor: pointer; }
        button:hover { background-color: #333; }
        .btn-cancelar { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Agregar Nuevo Producto</h2>
    
    <form action="" method="POST" enctype="multipart/form-data">
        <label>Nombre del producto:</label>
        <input type="text" name="nombre" required placeholder="Ej. Frappuccino">

        <label>Precio (MX$):</label>
        <input type="number" step="0.01" name="precio" required placeholder="Ej. 250.00">

        <label>Sección / Categoría:</label>
        <select name="categoria_id" required>
            <option value="">Selecciona una sección...</option>
            <?php
            $sql_categorias = "SELECT * FROM categorias";
            $res_categorias = $conexion->query($sql_categorias);
            while($cat = $res_categorias->fetch_assoc()){
                echo '<option value="'.$cat['id'].'">'.htmlspecialchars($cat['nombre']).'</option>';
            }
            ?>
        </select>

        <label>Ingredientes:</label>
        <textarea name="descripcion_larga" rows="4" required placeholder="Describe las características del producto..."></textarea>

        <label>Fotos del producto:</label>
        <input type="file" name="imagenes[]" id="input-imagenes" multiple accept="image/*">

        <button type="submit">Guardar Producto en el Menú</button>
        <a href="panel.php" class="btn-cancelar">Cancelar y volver al panel</a>
    </form>
</div>

</body>
</html>