<?php
include 'seguridad.php';
include 'conexion.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    $conexion->query("DELETE FROM clientes WHERE id = $id");
}

header("Location: ver_clientes.php");
exit();
?>