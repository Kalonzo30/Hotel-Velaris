<?php 
include 'seguridad.php'; 
include 'conexion.php';
$clientes = $conexion->query("SELECT * FROM clientes");
$habitaciones = $conexion->query("SELECT * FROM habitaciones WHERE estado = 'disponible'");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Reserva</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <nav class="menu-navegacion"><a href="index.php">🏠 Inicio</a><a href="ver_reservas.php">📋 Ver Reservas</a></nav>
        <h2>Realizar Reserva</h2>
        <form action="procesar_reserva.php" method="POST">
            <label>Cliente:</label>
            <select name="cliente_id">
                <?php while($c = $clientes->fetch_assoc()) echo "<option value='".$c['id']."'>".$c['nombre']."</option>"; ?>
            </select>
            <label>Habitación:</label>
            <select name="habitacion_id">
                <?php while($h = $habitaciones->fetch_assoc()) echo "<option value='".$h['id']."'>#".$h['numero']."</option>"; ?>
            </select>
            <label>Fecha Inicio:</label>
            <input type="date" name="fecha_inicio" required>
            <label>Fecha Fin:</label>
            <input type="date" name="fecha_fin" required>
            <button type="submit">Confirmar Reserva</button>
        </form>
    </div>
</body>
</html>