<?php
include 'seguridad.php';
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $numero = $conexion->real_escape_string($_POST['numero']);
    $tipo = $conexion->real_escape_string($_POST['tipo']);
    $precio = floatval($_POST['precio']);
    $estado = $conexion->real_escape_string($_POST['estado']);

    $sql = "INSERT INTO habitaciones (numero, tipo, precio, estado) VALUES ('$numero', '$tipo', '$precio', '$estado')";
    
    if ($conexion->query($sql) === TRUE) {
        header("Location: ver_habitaciones.php");
        exit();
    } else {
        echo "Error al registrar: " . $conexion->error;
    }
}
?>