<?php 
include 'seguridad.php'; 
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $descripcion = $_POST['descripcion'];

    $sql = "INSERT INTO servicios (nombre, precio, descripcion) VALUES ('$nombre', '$precio', '$descripcion')";
    $conexion->query($sql);
    $mensaje = "✅ Servicio agregado al catálogo con éxito.";
}

$resultado = $conexion->query("SELECT * FROM servicios");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Servicios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <nav class="menu-navegacion" style="flex-direction: column; gap: 10px;">
            <div style="display: flex; flex-wrap: wrap; gap: 6px; justify-content: center;">
                <a href="index.php">🏠 Inicio</a>
                <a href="registrar_servicio.php">➕ Asignar Servicio a Reserva</a>
                <a href="ver_servicios_reservados.php">📋 Ver Servicios Registrados</a>
            </div>
        </nav>

        <h2>Catálogo de Servicios Adicionales</h2>
        <?php if(isset($mensaje)) echo "<p style='color: green;'>$mensaje</p>"; ?>

        <form action="servicios.php" method="POST">
            <label>Nombre del Servicio (ej. Spa, Tour, etc.):</label>
            <input type="text" name="nombre" required>

            <label>Precio ($):</label>
            <input type="number" step="0.01" name="precio" required>

            <label>Descripción:</label>
            <textarea name="descripcion" rows="2"></textarea>

            <button type="submit" style="margin-top: 10px;">Guardar Servicio</button>
        </form>

        <h3 style="margin-top: 30px;">Servicios Disponibles</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Descripción</th>
            </tr>
            <?php 
            if ($resultado && $resultado->num_rows > 0) {
                while($row = $resultado->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['nombre']}</td>
                        <td>$" . number_format($row['precio'], 2) . "</td>
                        <td>{$row['descripcion']}</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='4' style='text-align:center;'>No hay servicios registrados.</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
<?php $conexion->close(); ?>