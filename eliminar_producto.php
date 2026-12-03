<?php

$conexion = new mysqli("localhost", "root", "", "segatec2_tienda");
if ($conexion->connect_error) {
    die("Error de conexi贸n: " . $conexion->connect_error);
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM productos WHERE id = $id";
    
    if ($conexion->query($sql) === TRUE) {
        header("Location: panel.php");
        exit();
    } else {
        echo "Error al eliminar el producto: " . $conexion->error;
    }
}
?>