<?php 
include 'seguridad.php';
include 'conexion.php';

$r_id = $_POST['reserva_id']; 
$monto = $_POST['monto']; 
$metodo = $_POST['metodo'];

$sql = "INSERT INTO pagos (reserva_id, monto, metodo_pago) VALUES ('$r_id', '$monto', '$metodo')";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Procesar Pago</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor" style="text-align: center; margin-top: 50px;">
        <?php if ($conexion->query($sql) === TRUE) { ?>
            <h2>✅ ¡Pago registrado con éxito!</h2>
            <p>Se ha guardado el cobro de la reserva #<?php echo $r_id; ?> por un monto de $<?php echo $monto; ?> (<?php echo $metodo; ?>).</p>
            <br>
            <a href="registrar_pago.php">Registrar otro pago</a> | 
            <a href="index.php">Volver al Inicio</a>
        <?php } else { ?>
            <h2>❌ Error al registrar el pago</h2>
            <p><?php echo $conexion->error; ?></p>
            <br>
            <a href="registrar_pago.php">Intentar de nuevo</a>
        <?php } ?>
    </div>
</body>
</html>