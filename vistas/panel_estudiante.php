<?php
// vistas/panel_estudiante.php
require_once '../includes/verificar_sesion.php';
require_once '../includes/conexion.php'; // Agregamos la conexión

// Verificamos que realmente sea un estudiante (rol = 2)
if ($_SESSION['usuario_rol'] != 2) {
    die("Acceso denegado. Perfil de estudiante requerido.");
}

// Obtenemos el ID del estudiante logueado
$estudiante_id = $_SESSION['usuario_id'];

// Consultamos solo las notas que le pertenecen a este estudiante
$sql = "SELECT a.nombre as asignatura, n.parcial, n.teoria, n.practica, n.fecha_creacion 
        FROM notas n
        JOIN asignaturas a ON n.asignatura_id = a.id
        WHERE n.usuario_id = :estudiante_id
        ORDER BY n.fecha_creacion DESC";

$stmt = $conexion->prepare($sql);
$stmt->execute(['estudiante_id' => $estudiante_id]);
$mis_notas = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Notas - Estudiante</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="navbar">
    <div><strong>Estudiante:</strong> <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></div>
    <a href="../cerrar_sesion.php" class="btn-salir">Cerrar Sesión</a>
</div>

<div class="container">
    <h2>Mi Historial Académico</h2>
    <div class="card" style="text-align: left; margin-top: 20px;">
        
        <?php if (count($mis_notas) > 0): ?>
            <p>A continuación se detallan sus calificaciones registradas hasta la fecha:</p>
            <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                <tr style="background-color: #0056b3; color: white; border-bottom: 2px solid #004494;">
                    <th style="padding: 12px; text-align: left;">Asignatura</th>
                    <th style="padding: 12px; text-align: center;">Parcial</th>
                    <th style="padding: 12px; text-align: center;">Nota Teoría</th>
                    <th style="padding: 12px; text-align: center;">Nota Práctica</th>
                    <th style="padding: 12px; text-align: right;">Fecha de Registro</th>
                </tr>
                <?php foreach($mis_notas as $nota): ?>
                <tr style="border-bottom: 1px solid #dee2e6;">
                    <td style="padding: 12px;"><strong><?php echo htmlspecialchars($nota['asignatura']); ?></strong></td>
                    <td style="padding: 12px; text-align: center;"><?php echo $nota['parcial']; ?></td>
                    <td style="padding: 12px; text-align: center; color: #0056b3;"><strong><?php echo number_format($nota['teoria'], 2); ?></strong></td>
                    <td style="padding: 12px; text-align: center; color: #28a745;"><strong><?php echo number_format($nota['practica'], 2); ?></strong></td>
                    <td style="padding: 12px; text-align: right; color: #6c757d; font-size: 0.9em;"><?php echo $nota['fecha_creacion']; ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <div style="background-color: #fff3cd; color: #856404; padding: 15px; border-radius: 4px; border: 1px solid #ffeeba;">
                Aún no tiene calificaciones registradas en el sistema.
            </div>
        <?php endif; ?>

    </div>
</div>

</body>
</html>