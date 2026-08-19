<?php
include 'conexion.php';
include 'seguridad.php';


$sql = "DELETE FROM pagos WHERE fecha_pago < DATE_SUB(NOW(), INTERVAL 30 DAY)";

if ($conexion->query($sql) === TRUE) {
    $eliminados = $conexion->affected_rows;
    $mensaje = "Limpieza exitosa. Se eliminaron " . $eliminados . " registros antiguos.";
} else {
    $mensaje = "Error al limpiar: " . $conexion->error;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mantenimiento - Hotel Velaris</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <h2>Resultado de Limpieza</h2>
        <p><?php echo $mensaje; ?></p>
        <br>
        <a href="reporte_ingresos.php">Volver al Reporte de Ingresos</a>
    </div>
</body>
</html>