<?php
// vistas/gestionar_notas.php
require_once '../includes/verificar_sesion.php';
require_once '../includes/conexion.php';

if ($_SESSION['usuario_rol'] != 1) {
    die("Acceso denegado. Solo docentes.");
}

$mensaje = '';

// Procesar el guardado de notas
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $asignatura_id = $_POST['asignatura_id'];
    $usuario_id = $_POST['estudiante_id'];
    $parcial = $_POST['parcial'];
    $teoria = $_POST['teoria'];
    $practica = $_POST['practica'];
    
    $creador_id = $_SESSION['usuario_id'];
    $fecha = obtenerFechaActual();
    $hora = obtenerHoraActual();

    try {
        $sql = "INSERT INTO notas (asignatura_id, usuario_id, parcial, teoria, practica, usuario_id_creacion, fecha_creacion, hora_creacion) 
                VALUES (:asignatura, :estudiante, :parcial, :teoria, :practica, :creador, :fecha, :hora)";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            'asignatura' => $asignatura_id,
            'estudiante' => $usuario_id,
            'parcial' => $parcial,
            'teoria' => $teoria,
            'practica' => $practica,
            'creador' => $creador_id,
            'fecha' => $fecha,
            'hora' => $hora
        ]);
        $mensaje = "Calificaciones guardadas exitosamente.";
    } catch (\PDOException $e) {
        $mensaje = "Error al guardar notas: " . $e->getMessage();
    }
}

// Obtener datos para los combobox (solo mostramos estudiantes y asignaturas que ya están vinculados)
$asignaciones = $conexion->query("
    SELECT ae.asignatura_id, ae.usuario_id, a.nombre as asignatura, u.nombre as estudiante 
    FROM asignaturas_estudiante ae
    JOIN asignaturas a ON ae.asignatura_id = a.id
    JOIN usuarios u ON ae.usuario_id = u.id
")->fetchAll();

// Obtener historial de notas para la tabla
$historial_notas = $conexion->query("
    SELECT n.id, u.nombre as estudiante, a.nombre as asignatura, n.parcial, n.teoria, n.practica, n.fecha_creacion 
    FROM notas n
    JOIN usuarios u ON n.usuario_id = u.id
    JOIN asignaturas a ON n.asignatura_id = a.id
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Notas</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        select, input[type="number"] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; margin-bottom: 15px; box-sizing: border-box; }
        .grid-notas { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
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
    <h2>Registro de Calificaciones</h2>
    
    <?php if($mensaje): ?> 
        <div style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
            <?php echo $mensaje; ?>
        </div> 
    <?php endif; ?>
    
    <div class="menu-grid" style="align-items: flex-start;">
        <div class="card" style="text-align: left; flex: 1;">
            <h3>Ingresar Calificación</h3>
            <form method="POST" action="gestionar_notas.php">
                
                <div class="form-group">
                    <label>Seleccionar Asignación (Estudiante - Materia):</label>
                    <select name="asignatura_id" id="asignacion_select" onchange="actualizarEstudiante()" required>
                        <option value="">-- Seleccione a quién calificar --</option>
                        <?php foreach($asignaciones as $asig): ?>
                            <option value="<?php echo $asig['asignatura_id']; ?>" data-estudiante="<?php echo $asig['usuario_id']; ?>">
                                <?php echo htmlspecialchars($asig['estudiante']) . " - " . htmlspecialchars($asig['asignatura']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="hidden" name="estudiante_id" id="estudiante_id" value="">
                </div>

                <div class="form-group">
                    <label>Parcial:</label>
                    <select name="parcial" required>
                        <option value="1">1er Parcial</option>
                        <option value="2">2do Parcial</option>
                        <option value="3">Mejoramiento</option>
                    </select>
                </div>

                <div class="grid-notas">
                    <div class="form-group">
                        <label>Nota Teoría (/10):</label>
                        <input type="number" step="0.01" min="0" max="10" name="teoria" required placeholder="Ej. 8.50">
                    </div>
                    <div class="form-group">
                        <label>Nota Práctica (/10):</label>
                        <input type="number" step="0.01" min="0" max="10" name="practica" required placeholder="Ej. 9.00">
                    </div>
                </div>
                
                <button type="submit" class="btn" style="background-color: #28a745;">Guardar Calificaciones</button>
            </form>
        </div>

        <div class="card" style="text-align: left; flex: 2;">
            <h3>Historial de Registros</h3>
            <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                <tr style="background-color: #e9ecef; border-bottom: 2px solid #dee2e6;">
                    <th style="padding: 12px; text-align: left;">Estudiante</th>
                    <th style="padding: 12px; text-align: left;">Materia</th>
                    <th style="padding: 12px; text-align: center;">Parcial</th>
                    <th style="padding: 12px; text-align: right;">Teoría</th>
                    <th style="padding: 12px; text-align: right;">Práctica</th>
                </tr>
                <?php foreach($historial_notas as $nota): ?>
                <tr style="border-bottom: 1px solid #dee2e6;">
                    <td style="padding: 12px;"><strong><?php echo htmlspecialchars($nota['estudiante']); ?></strong></td>
                    <td style="padding: 12px;"><?php echo htmlspecialchars($nota['asignatura']); ?></td>
                    <td style="padding: 12px; text-align: center;"><?php echo $nota['parcial']; ?></td>
                    <td style="padding: 12px; text-align: right; color: #0056b3;"><strong><?php echo number_format($nota['teoria'], 2); ?></strong></td>
                    <td style="padding: 12px; text-align: right; color: #28a745;"><strong><?php echo number_format($nota['practica'], 2); ?></strong></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</div>

<script>
    // Un pequeño script de Javascript para que al elegir la asignación, también enviemos el ID correcto del estudiante
    function actualizarEstudiante() {
        var select = document.getElementById("asignacion_select");
        var selectedOption = select.options[select.selectedIndex];
        var estudianteId = selectedOption.getAttribute("data-estudiante");
        document.getElementById("estudiante_id").value = estudianteId;
    }
</script>

</body>
</html>