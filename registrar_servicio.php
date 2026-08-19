<?php 
include 'seguridad.php'; 
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $reserva_id = $_POST['reserva_id'];
    $servicio_id = $_POST['servicio_id'];
    $cantidad = $_POST['cantidad'];

    $sql = "INSERT INTO servicios_reservados (reserva_id, servicio_id, cantidad) VALUES ('$reserva_id', '$servicio_id', '$cantidad')";
    $conexion->query($sql);
    $mensaje = "✅ Servicio asignado a la reserva correctamente.";
}

$reservas = $conexion->query("SELECT r.id, c.nombre FROM reservas r JOIN clientes c ON r.cliente_id = c.id");
$servicios = $conexion->query("SELECT * FROM servicios");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignar Servicio</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <nav class="menu-navegacion" style="flex-direction: column; gap: 10px;">
            <div style="display: flex; flex-wrap: wrap; gap: 6px; justify-content: center;">
                <a href="index.php">🏠 Inicio</a>
                <a href="servicios.php">⚙️ Catálogo de Servicios</a>
                <a href="ver_servicios_reservados.php">📋 Ver Servicios Registrados</a>
            </div>
        </nav>

        <h2>Asignar Servicio a una Reserva</h2>
        <?php if(isset($mensaje)) echo "<p style='color: green;'>$mensaje</p>"; ?>

        <form action="registrar_servicio.php" method="POST">
            <label>Seleccionar Reserva (Cliente):</label>
            <select name="reserva_id" required>
                <?php while($r = $reservas->fetch_assoc()) echo "<option value='".$r['id']."'>Reserva ID: ".$r['id']." - ".$r['nombre']."</option>"; ?>
            </select>

            <label>Servicio:</label>
            <select name="servicio_id" required>
                <?php while($s = $servicios->fetch_assoc()) echo "<option value='".$s['id']."'>".$s['nombre']." ($".$s['precio'].")</option>"; ?>
            </select>

            <label>Cantidad / Veces:</label>
            <input type="number" name="cantidad" value="1" min="1" required>

            <button type="submit" style="margin-top: 10px;">Registrar Servicio</button>
        </form>
    </div>
</body>
</html>
<?php $conexion->close(); ?>