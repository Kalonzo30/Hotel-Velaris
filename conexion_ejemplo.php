<?php
$servidor = "localhost";
$usuario = "";
$password = "";
$base_datos = "hotel_velaris";

// Crear la conexión
$conexion = new mysqli($servidor, $usuario, $password, $base_datos);

// Verificar la conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
echo "¡Conexión exitosa!";
?>