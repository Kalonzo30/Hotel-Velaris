<?php
include 'seguridad.php';
include 'conexion.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $sql = "UPDATE habitaciones SET estado = 'disponible' WHERE id = $id";
    
    if ($conexion->query($sql) === TRUE) {
        echo "<h2>✅ Habitación liberada con éxito</h2>";
        echo "<a href='index.php'>Volver al Inicio</a>";
    } else {
        echo "<h2>❌ Error al actualizar</h2>";
    }
}
?>