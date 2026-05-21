<?php
// vistas/panel_docente.php
require_once '../includes/verificar_sesion.php';

if ($_SESSION['usuario_rol'] != 1) {
    die("Acceso denegado. Perfil de docente requerido.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Docente</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="navbar">
    <div><strong>Panel Docente:</strong> <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></div>
    <a href="../cerrar_sesion.php" class="btn-salir">Cerrar Sesión</a>
</div>

<div class="container">
    <h2>Tablero Principal</h2>
    <p>Seleccione el módulo que desea gestionar:</p>

    <div class="menu-grid">
        <div class="card">
            <h3>Registros</h3>
            <p>Ingresar estudiantes, lugares y asignaturas al sistema.</p>
            <a href="gestionar_estudiantes.php">Gestionar Estudiantes</a>
        </div>
        <div class="card">
            <h3>Asignaciones</h3>
            <p>Vincular estudiantes con sus respectivos lugares y asignaturas.</p>
            <a href="gestionar_asignaciones.php">Gestionar Asignaciones</a>
        </div>
        <div class="card">
            <h3>Calificaciones</h3>
            <p>Ingresar notas de teoría y práctica por estudiante.</p>
            <a href="gestionar_notas.php">Gestionar Notas</a>
        </div>
    </div>
</div>

</body>
</html>