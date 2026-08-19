<?php 
include 'seguridad.php'; 
include 'conexion.php'; 
$resultado = $conexion->query("SELECT * FROM clientes");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Clientes</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <nav class="menu-navegacion">
            <a href="index.php">🏠 Inicio</a>
            <a href="registrar_cliente.php">➕ Registrar Nuevo Cliente</a>
        </nav>

        <h2>Listado de Clientes</h2>
        
        <table>
            <tr>
                <th>Nombre completo</th>
                <th>Identidad</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
            <?php while($row = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['nombre']; ?></td>
                <td><?php echo $row['documento']; ?></td>
                <td><?php echo $row['telefono']; ?></td>
                <td>
                    <a href="eliminar_cliente.php?id=<?php echo $row['id']; ?>" 
                       style="color: #e74c3c; font-weight: bold;" 
                       onclick="return confirm('¿Estás seguro de eliminar este cliente?');">
                       🗑️ Eliminar
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>