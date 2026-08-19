<?php
include 'seguridad.php';
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $documento = $conexion->real_escape_string($_POST['documento']);
    $telefono = $conexion->real_escape_string($_POST['telefono']);

    $sql = "INSERT INTO clientes (nombre, documento, telefono) VALUES ('$nombre', '$documento', '$telefono')";
    
    if ($conexion->query($sql) === TRUE) {
        header("Location: ver_clientes.php");
        exit();
    } else {
        echo "Error al registrar el cliente: " . $conexion->error;
    }
}
?>