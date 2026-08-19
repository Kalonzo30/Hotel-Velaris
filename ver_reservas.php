<?php
include 'conexion.php';
include 'seguridad.php';

$sql = "SELECT r.id, c.nombre AS cliente, h.numero AS habitacion, r.fecha_inicio, r.fecha_fin 
        FROM reservas r 
        JOIN clientes c ON r.cliente_id = c.id 
        JOIN habitaciones h ON r.habitacion_id = h.id";

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ver Reservas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="contenedor">
    <nav class="menu-navegacion">
        <a href="index.php">🏠 Inicio</a>
        <a href="hacer_reserva.php">📅 Hacer Reserva</a>
        <a href="registrar_pago.php">💳 Registrar Pago</a>
        <a href="reporte_ingresos.php">💰 Reporte Financiero</a>
    </nav>

    <h2>Listado de Reservas</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Habitación</th>
            <th>Inicio</th>
            <th>Fin</th>
        </tr>
        <?php 
        if ($resultado && $resultado->num_rows > 0) {
            while($row = $resultado->fetch_assoc()) { 
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['cliente']}</td>
                    <td>{$row['habitacion']}</td>
                    <td>{$row['fecha_inicio']}</td>
                    <td>{$row['fecha_fin']}</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='5' style='text-align:center;'>No hay reservas registradas.</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>
<?php $conexion->close(); ?>