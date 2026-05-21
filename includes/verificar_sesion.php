<?php
// includes/verificar_sesion.php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    // Si no hay sesión, regresa al index principal
    header("Location: ../index.php");
    exit;
}
?>