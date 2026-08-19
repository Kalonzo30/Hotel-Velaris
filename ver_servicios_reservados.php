<?php 
include 'seguridad.php'; 
include 'conexion.php';

$sql = "SELECT sr.id, cl.nombre AS cliente, s.nombre AS servicio, s.precio, sr.cantidad, (s.precio * sr.cantidad) AS subtotal, sr.fecha_uso 
        FROM servicios_reservados sr
        JOIN reservas r ON sr.reserva_id = r.id
        JOIN clientes cl ON r.cliente_id = cl.id
        JOIN servicios s ON sr.servicio_id = s.id";

$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Servicios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <nav class="menu-navegacion" style="flex-direction: column; gap: 10px;">
            <div style="display: flex; flex-wrap: wrap; gap: 6px; justify-content: center;">
                <a href="index.php">🏠 Inicio</a>
                <a href="registrar_servicio.php">➕ Registrar Otro Servicio</a>
            </div>
        </nav>

        <h2>Historial de Servicios Utilizados</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Servicio</th>
                <th>Precio Unit.</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
                <th>Fecha</th>
            </tr>
            <?php 
            if ($resultado && $resultado->num_rows > 0) {
                while($row = $resultado->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['cliente']}</td>
                        <td>{$row['servicio']}</td>
                        <td>$" . number_format($row['precio'], 2) . "</td>
                        <td>{$row['cantidad']}</td>
                        <td><strong>$" . number_format($row['subtotal'], 2) . "</strong></td>
                        <td>{$row['fecha_uso']}</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;'>No hay servicios registrados aún.</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
<?php $conexion->close(); ?>