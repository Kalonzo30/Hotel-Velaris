<?php 
include 'seguridad.php'; 
include 'conexion.php';

// Si envían el formulario para registrar un consumo
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $reserva_id = $_POST['reserva_id'];
    $producto_id = $_POST['producto_id'];
    $cantidad = $_POST['cantidad'];

    $sql_insert = "INSERT INTO consumos (reserva_id, producto_id, cantidad) VALUES ('$reserva_id', '$producto_id', '$cantidad')";
    $conexion->query($sql_insert);
    $mensaje = "✅ Consumo registrado con éxito.";
}

// Obtener reservas y productos para los select
$reservas = $conexion->query("SELECT r.id, c.nombre FROM reservas r JOIN clientes c ON r.cliente_id = c.id");
$productos = $conexion->query("SELECT * FROM productos");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Consumo</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <nav class="menu-navegacion" style="flex-direction: column; gap: 10px;">
            <div style="display: flex; flex-wrap: wrap; gap: 6px; justify-content: center;">
                <a href="index.php">🏠 Inicio</a>
                <a href="productos.php">📖 Ver Menú / Productos</a>
                <a href="ver_consumos.php">📋 Ver Historial de Consumos</a>
            </div>
        </nav>

        <h2>Registrar Consumo Extra</h2>
        <?php if(isset($mensaje)) echo "<p style='color: green;'>$mensaje</p>"; ?>

        <form action="registrar_consumo.php" method="POST">
            <label>Seleccionar Reserva (Cliente):</label>
            <select name="reserva_id" required>
                <?php while($r = $reservas->fetch_assoc()) echo "<option value='".$r['id']."'>Reserva ID: ".$r['id']." - ".$r['nombre']."</option>"; ?>
            </select>

            <label>Producto:</label>
            <select name="producto_id" required>
                <?php while($p = $productos->fetch_assoc()) echo "<option value='".$p['id']."'>".$p['nombre']." ($".$p['precio'].")</option>"; ?>
            </select>

            <label>Cantidad:</label>
            <input type="number" name="cantidad" value="1" min="1" required>

            <button type="submit" style="margin-top: 10px;">Guardar Consumo</button>
        </form>
    </div>
</body>
</html>
<?php $conexion->close(); ?>