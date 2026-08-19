<?php
include 'seguridad.php';
include 'conexion.php';

if (isset($_GET['id']) && isset($_GET['estado'])) {
    $id = intval($_GET['id']);
    $estado = $conexion->real_escape_string($_GET['estado']);

    // Actualizamos el estado en la base de datos
    $conexion->query("UPDATE habitaciones SET estado = '$estado' WHERE id = $id");
}

header("Location: ver_habitaciones.php");
exit();
?>