<?php
// vistas/gestionar_asignaciones.php
require_once '../includes/verificar_sesion.php';
require_once '../includes/conexion.php';

if ($_SESSION['usuario_rol'] != 1) {
    die("Acceso denegado.");
}

$mensaje = '';

// Si se envía el formulario, guardamos la asignación
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $lugar_id = $_POST['lugar_id'];
    $asignatura_id = $_POST['asignatura_id'];
    $usuario_id = $_POST['estudiante_id']; // El ID del estudiante
    
    $creador_id = $_SESSION['usuario_id'];
    $fecha = obtenerFechaActual();
    $hora = obtenerHoraActual();

    try {
        $sql = "INSERT INTO asignaturas_estudiante (lugar_id, asignatura_id, usuario_id, usuario_id_creacion, fecha_creacion, hora_creacion) 
                VALUES (:lugar, :asignatura, :estudiante, :creador, :fecha, :hora)";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            'lugar' => $lugar_id,
            'asignatura' => $asignatura_id,
            'estudiante' => $usuario_id,
            'creador' => $creador_id,
            'fecha' => $fecha,
            'hora' => $hora
        ]);
        $mensaje = "Estudiante asignado correctamente.";
    } catch (\PDOException $e) {
        $mensaje = "Error al asignar: " . $e->getMessage();
    }
}

// Consultas para llenar los menús desplegables (Combobox)
$lugares = $conexion->query("SELECT id, nombre FROM lugares")->fetchAll();
$asignaturas = $conexion->query("SELECT id, nombre FROM asignaturas")->fetchAll();
$estudiantes = $conexion->query("SELECT id, nombre FROM usuarios WHERE rol = 2")->fetchAll();

// Consulta con JOIN para mostrar las asignaciones actuales en la tabla
$sql_tabla = "SELECT ae.id, l.nombre as lugar, a.nombre as asignatura, u.nombre as estudiante, ae.fecha_creacion 
              FROM asignaturas_estudiante ae
              JOIN lugares l ON ae.lugar_id = l.id
              JOIN asignaturas a ON ae.asignatura_id = a.id
              JOIN usuarios u ON ae.usuario_id = u.id";
$asignaciones = $conexion->query($sql_tabla)->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Asignaciones</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; margin-bottom: 15px; }
    </style>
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
    <h2>Vincular Estudiantes a Materias</h2>
    
    <?php if($mensaje): ?> 
        <div style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
            <?php echo $mensaje; ?>
        </div> 
    <?php endif; ?>
    
    <div class="menu-grid" style="align-items: flex-start;">
        <div class="card" style="text-align: left; flex: 1;">
            <h3>Nueva Asignación</h3>
            <form method="POST" action="gestionar_asignaciones.php">
                <div class="form-group">
                    <label>Lugar Educativo:</label>
                    <select name="lugar_id" required>
                        <option value="">-- Seleccione un Lugar --</option>
                        <?php foreach($lugares as $l): ?>
                            <option value="<?php echo $l['id']; ?>"><?php echo htmlspecialchars($l['nombre']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Asignatura:</label>
                    <select name="asignatura_id" required>
                        <option value="">-- Seleccione una Asignatura --</option>
                        <?php foreach($asignaturas as $a): ?>
                            <option value="<?php echo $a['id']; ?>"><?php echo htmlspecialchars($a['nombre']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Estudiante:</label>
                    <select name="estudiante_id" required>
                        <option value="">-- Seleccione un Estudiante --</option>
                        <?php foreach($estudiantes as $e): ?>
                            <option value="<?php echo $e['id']; ?>"><?php echo htmlspecialchars($e['nombre']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <button type="submit" class="btn" style="background-color: #28a745;">Guardar Asignación</button>
            </form>
        </div>

        <div class="card" style="text-align: left; flex: 2;">
            <h3>Asignaciones Registradas</h3>
            <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                <tr style="background-color: #e9ecef; border-bottom: 2px solid #dee2e6;">
                    <th style="padding: 12px; text-align: left;">Estudiante</th>
                    <th style="padding: 12px; text-align: left;">Asignatura</th>
                    <th style="padding: 12px; text-align: left;">Lugar</th>
                    <th style="padding: 12px; text-align: left;">Fecha</th>
                </tr>
                <?php foreach($asignaciones as $asig): ?>
                <tr style="border-bottom: 1px solid #dee2e6;">
                    <td style="padding: 12px;"><strong><?php echo htmlspecialchars($asig['estudiante']); ?></strong></td>
                    <td style="padding: 12px;"><?php echo htmlspecialchars($asig['asignatura']); ?></td>
                    <td style="padding: 12px;"><?php echo htmlspecialchars($asig['lugar']); ?></td>
                    <td style="padding: 12px; color: #6c757d;"><?php echo $asig['fecha_creacion']; ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</div>

</body>
</html>