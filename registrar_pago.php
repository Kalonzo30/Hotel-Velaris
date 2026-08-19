<?php 
include 'seguridad.php'; 
include 'conexion.php';
$reservas = $conexion->query("SELECT r.id, c.nombre FROM reservas r JOIN clientes c ON r.cliente_id = c.id");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Pago</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <nav class="menu-navegacion"><a href="index.php">🏠 Inicio</a><a href="reporte_ingresos.php">💰 Reporte Financiero</a></nav>
        <h2>Registrar Pago</h2>
        <form action="procesar_pago.php" method="POST">
            <label>Reserva:</label>
            <select name="reserva_id">
                <?php while($r = $reservas->fetch_assoc()) echo "<option value='".$r['id']."'>#".$r['id']." - ".$r['nombre']."</option>"; ?>
            </select>
            <label>Monto:</label>
            <input type="number" step="0.01" name="monto" required>
            <label>Método:</label>
            <select name="metodo">
                <option value="Efectivo">Efectivo</option>
                <option value="Tarjeta">Tarjeta</option>
            </select>
            <button type="submit">Registrar</button>
        </form>
    </div>
</body>
</html>