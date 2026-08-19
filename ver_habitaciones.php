<?php 
include 'seguridad.php'; 
include 'conexion.php'; 
$resultado = $conexion->query("SELECT * FROM habitaciones");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Habitaciones</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <nav class="menu-navegacion">
            <a href="index.php">🏠 Inicio</a>
            <a href="registrar_habitacion.php">➕ Registrar Nueva Habitación</a>
        </nav>

        <h2>Listado de Habitaciones</h2>
        
        <table>
            <tr>
                <th>Número</th>
                <th>Tipo</th>
                <th>Precio</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
            <?php while($row = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['numero']; ?></td>
                <td><?php echo $row['tipo']; ?></td>
                <td>$<?php echo number_format($row['precio'], 2); ?></td>
                <td><?php echo $row['estado']; ?></td>
                <td>
                    <a href="eliminar_habitacion.php?id=<?php echo $row['id']; ?>" 
                       style="color: #e74c3c; font-weight: bold;" 
                       onclick="return confirm('¿Estás seguro de eliminar esta habitación?');">
                       🗑️ Eliminar
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>