<?php
// includes/conexion.php

$host = 'localhost';
$db   = '01_calif';
$user = 'root';
$pass = ''; 

try {
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
    $opciones = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $conexion = new PDO($dsn, $user, $pass, $opciones);
    
} catch (\PDOException $e) {
    die("Error crítico de conexión a la base de datos: " . $e->getMessage());
}

// Funciones globales para cumplir con la auditoría requerida por el profesor
function obtenerFechaActual() {
    return date('Y-m-d');
}

function obtenerHoraActual() {
    return date('H:i:s');
}
?>