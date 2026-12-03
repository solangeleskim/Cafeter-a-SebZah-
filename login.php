<?php
session_start();

if (isset($_SESSION['admin_logueado']) && $_SESSION['admin_logueado'] === true) {
    header("Location: panel.php");
    exit();
}

$error = "";

//ACCESO
$usuario_correcto = "admin";
$password_correcta = "cafeseguro2026"; 
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario_input = $_POST['usuario'];
    $password_input = $_POST['password'];

    if ($usuario_input === $usuario_correcto && $password_input === $password_correcta) {
        $_SESSION['admin_logueado'] = true;
        
        header("Location: panel.php");
        exit();
    } else {
        $error = "Usuario o contrase帽a incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Administraci贸n</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); width: 300px; }
        h2 { margin-bottom: 20px; text-align: center; color: #333; }
        input[type="text"], input[type="password"] { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #007BFF; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #0056b3; }
        .error { color: red; font-size: 14px; text-align: center; margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Iniciar Sesi贸n</h2>
    <?php if (!empty($error)): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    <form action="login.php" method="POST">
        <label>Usuario</label>
        <input type="text" name="usuario" required>
        
        <label>Contrase帽a</label>
        <input type="password" name="password" required>
        
        <button type="submit">Ingresar</button>
    </form>
</div>

</body>
</html>