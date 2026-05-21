<?php
// vistas/gestionar_estudiantes.php
require_once '../includes/verificar_sesion.php';
require_once '../includes/conexion.php'; // Necesitamos la conexión a la BD

// Verificamos que sea docente
if ($_SESSION['usuario_rol'] != 1) {
    die("Acceso denegado. Solo los docentes pueden gestionar estudiantes.");
}

$mensaje = '';

// Procesar el formulario cuando el docente hace clic en "Guardar Estudiante"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $contrasena = '12345'; // Clave por defecto para los estudiantes nuevos
    $rol = 2; // Forzamos el rol 2 (Estudiante)
    
    // Datos de auditoría requeridos por el deber
    $creador_id = $_SESSION['usuario_id'];
    $fecha = obtenerFechaActual();
    $hora = obtenerHoraActual();

    try {
        // Hacemos el INSERT en la base de datos
        $sql = "INSERT INTO usuarios (nombre, email, rol, contrasena, usuario_id_creacion, fecha_creacion, hora_creacion) 
                VALUES (:nombre, :email, :rol, :contrasena, :creador_id, :fecha, :hora)";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            'nombre' => $nombre,
            'email' => $email,
            'rol' => $rol,
            'contrasena' => $contrasena,
            'creador_id' => $creador_id,
            'fecha' => $fecha,
            'hora' => $hora
        ]);
        $mensaje = "Estudiante registrado con éxito.";
    } catch (\PDOException $e) {
        $mensaje = "Error al registrar: " . $e->getMessage();
    }
}

// Obtener la lista de estudiantes para mostrarla en la tabla
$stmt = $conexion->query("SELECT id, nombre, email, fecha_creacion FROM usuarios WHERE rol = 2");
$estudiantes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Estudiantes</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="navbar">
    <div><strong>Panel Docente:</strong> <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></div>
    <div>
        <a href="panel_docente.php" class="btn-salir" style="background-color: #17a2b8; margin-right: 10px;">Volver al Tablero</a>
        <a href="../cerrar_sesion.php" class="btn-salir">Cerrar Sesión</a>
    </div>
</div>

<div class="container">
    <h2>Registro de Estudiantes</h2>
    
    <?php if($mensaje): ?> 
        <div style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
            <?php echo $mensaje; ?>
        </div> 
    <?php endif; ?>
    
    <div class="menu-grid" style="align-items: flex-start;">
        <div class="card" style="text-align: left;">
            <h3>Nuevo Estudiante</h3>
            <form method="POST" action="gestionar_estudiantes.php">
                <div class="form-group">
                    <label>Apellidos y Nombres:</label>
                    <input type="text" name="nombre" required placeholder="Ej. Pérez Juan">
                </div>
                <div class="form-group">
                    <label>Correo Electrónico:</label>
                    <input type="email" name="email" required placeholder="estudiante@correo.com">
                </div>
                <button type="submit" class="btn" style="background-color: #28a745;">Guardar Estudiante</button>
            </form>
        </div>

        <div class="card" style="text-align: left; flex: 2;">
            <h3>Lista Actual</h3>
            <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                <tr style="background-color: #e9ecef; border-bottom: 2px solid #dee2e6;">
                    <th style="padding: 12px; text-align: left;">ID</th>
                    <th style="padding: 12px; text-align: left;">Nombre</th>
                    <th style="padding: 12px; text-align: left;">Email</th>
                    <th style="padding: 12px; text-align: left;">Fecha Ingreso</th>
                </tr>
                <?php foreach($estudiantes as $est): ?>
                <tr style="border-bottom: 1px solid #dee2e6;">
                    <td style="padding: 12px;"><?php echo $est['id']; ?></td>
                    <td style="padding: 12px;"><?php echo htmlspecialchars($est['nombre']); ?></td>
                    <td style="padding: 12px;"><?php echo htmlspecialchars($est['email']); ?></td>
                    <td style="padding: 12px; color: #6c757d;"><?php echo $est['fecha_creacion'] ?? 'N/A'; ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</div>

</body>
</html>