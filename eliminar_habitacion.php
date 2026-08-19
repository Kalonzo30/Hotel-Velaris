<?php
include 'seguridad.php';
include 'conexion.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    $conexion->query("DELETE FROM habitaciones WHERE id = $id");
}

header("Location: ver_habitaciones.php");
exit();
?>