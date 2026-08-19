<?php 
include 'seguridad.php'; 
include 'conexion.php';

$c_id = $_POST['cliente_id'];
$h_id = $_POST['habitacion_id'];
$fi = $_POST['fecha_inicio'];
$ff = $_POST['fecha_fin'];

$sql = "INSERT INTO reservas (cliente_id, habitacion_id, fecha_inicio, fecha_fin) VALUES ('$c_id', '$h_id', '$fi', '$ff')";
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><link rel="stylesheet" href="estilos.css"></head>
<body>
    <div class="contenedor" style="text-align: center; margin-top: 50px;">
        <?php if ($conexion->query($sql) === TRUE) {
            $conexion->query("UPDATE habitaciones SET estado='ocupada' WHERE id=$h_id");
            echo "<h2>✅ Reserva confirmada</h2><a href='index.php'>Volver al Inicio</a>";
        } else { echo "<h2>❌ Error al reservar</h2>"; } ?>
    </div>
</body>
</html>