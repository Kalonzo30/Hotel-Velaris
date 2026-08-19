<?php 
include 'seguridad.php'; 
include 'conexion.php';

$sql = "SELECT co.id, cl.nombre AS cliente, p.nombre AS producto, p.precio, co.cantidad, (p.precio * co.cantidad) AS subtotal, co.fecha_consumo 
        FROM consumos co
        JOIN reservas r ON co.reserva_id = r.id
        JOIN clientes cl ON r.cliente_id = cl.id
        JOIN productos p ON co.producto_id = p.id";

$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Consumos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <nav class="menu-navegacion" style="flex-direction: column; gap: 10px;">
            <div style="display: flex; flex-wrap: wrap; gap: 6px; justify-content: center;">
                <a href="index.php">🏠 Inicio</a>
                <a href="productos.php">📖 Ver Menú / Productos</a>
                <a href="registrar_consumo.php">➕ Registrar Consumo</a>
            </div>
        </nav>

        <h2>Historial de Consumos en Estancias</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Producto</th>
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
                        <td>{$row['producto']}</td>
                        <td>$" . number_format($row['precio'], 2) . "</td>
                        <td>{$row['cantidad']}</td>
                        <td><strong>$" . number_format($row['subtotal'], 2) . "</strong></td>
                        <td>{$row['fecha_consumo']}</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;'>No hay consumos registrados aún.</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
<?php $conexion->close(); ?>