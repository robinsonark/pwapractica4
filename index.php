<?php
// index.php
session_start();
require_once 'includes/conexion.php';

// Si el usuario ya tiene una sesión activa, lo redirigimos para que no vea el login de nuevo
if (isset($_SESSION['usuario_id'])) {
    if ($_SESSION['usuario_rol'] == 1) {
        header("Location: vistas/panel_docente.php");
    } else {
        header("Location: vistas/panel_estudiante.php");
    }
    exit;
}

$mensaje_error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $contrasena = trim($_POST['contrasena']);

    $stmt = $conexion->prepare("SELECT id, nombre, rol, contrasena FROM usuarios WHERE email = :email LIMIT 1");
    $stmt->execute(['email' => $email]);
    $usuario = $stmt->fetch();

    if ($usuario && $usuario['contrasena'] === $contrasena) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nombre'] = $usuario['nombre'];
        $_SESSION['usuario_rol'] = $usuario['rol'];

        if ($usuario['rol'] == 1) {
            header("Location: vistas/panel_docente.php");
        } else {
            header("Location: vistas/panel_estudiante.php");
        }
        exit;
    } else {
        $mensaje_error = "Credenciales incorrectas. Verifique su correo o contraseña.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso - Sistema Web</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body style="justify-content: flex-start;">

<div class="login-container">
    <h2>Sistema de Calificaciones</h2>
    <p>Ingrese sus credenciales</p>

    <?php if ($mensaje_error): ?>
        <div class="error"><?php echo htmlspecialchars($mensaje_error); ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php">
        <div class="form-group">
            <label for="email">Correo Electrónico:</label>
            <input type="email" id="email" name="email" required placeholder="ejemplo@correo.com">
        </div>
        <div class="form-group">
            <label for="contrasena">Contraseña:</label>
            <input type="password" id="contrasena" name="contrasena" required placeholder="********">
        </div>
        <button type="submit" class="btn">Ingresar al Sistema</button>
    </form>
</div>

</body>
</html>