<?php
include 'conexion.php';
include 'seguridad.php';

$sql = "SELECT p.id, c.nombre AS cliente, p.monto, p.metodo_pago, p.fecha_pago 
        FROM pagos p
        JOIN reservas r ON p.reserva_id = r.id
        JOIN clientes c ON r.cliente_id = c.id";

$resultado = $conexion->query($sql);
$total = $conexion->query("SELECT SUM(monto) AS total_ingresos FROM pagos")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ingresos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="contenedor">
    <nav class="menu-navegacion">
        <a href="index.php">🏠 Inicio</a>
        <a href="registrar_pago.php">💳 Registrar otro pago</a>
        <a href="ver_reservas.php">📋 Ver reservas</a>
    </nav>
    <div style="margin: 15px 0; padding: 15px; background: #fff3cd; border: 1px solid #ffeeba; border-radius: 5px;">
        <p><strong>Mantenimiento:</strong> ¿Deseas purgar registros financieros de hace más de 30 días?</p>
        <a href="limpiar_pagos.php" style="color: #d63031; font-weight: bold; text-decoration: underline;">[ Ejecutar Limpieza de Datos ]</a>
    </div>
    <h2>Reporte de Ingresos del Hotel</h2>
    <table>
        <tr>
            <th>ID Pago</th><th>Cliente</th><th>Monto</th><th>Método</th><th>Fecha</th>
        </tr>
        <?php 
        if ($resultado->num_rows > 0) {
            while($row = $resultado->fetch_assoc()) { 
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['cliente']}</td>
                    <td>$" . number_format($row['monto'], 2) . "</td>
                    <td>{$row['metodo_pago']}</td>
                    <td>{$row['fecha_pago']}</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='5' style='text-align:center;'>No hay pagos registrados aún.</td></tr>";
        }
        ?>
    </table>

    <h3>Total Acumulado: $<?php echo $total['total_ingresos'] ?? 0; ?></h3>
</div>

</body>
</html>
<?php $conexion->close(); ?>