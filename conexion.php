<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$base_datos = "hotel_velaris";

// Crear la conexión
$conexion = new mysqli($servidor, $usuario, $password, $base_datos);

mysqli_report(MYSQLI_REPORT_OFF);

// Verificar la conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

?>