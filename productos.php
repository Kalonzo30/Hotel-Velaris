<?php 
include 'seguridad.php'; 
include 'conexion.php';

// Si envían el formulario para registrar un nuevo producto
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $categoria = $_POST['categoria'];

    $sql_insert = "INSERT INTO productos (nombre, precio, categoria) VALUES ('$nombre', '$precio', '$categoria')";
    $conexion->query($sql_insert);
}

// Obtener la lista de productos
$productos = $conexion->query("SELECT * FROM productos");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Alimentos y Bebidas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <nav class="menu-navegacion" style="flex-direction: column; gap: 10px;">
            <div style="display: flex; flex-wrap: wrap; gap: 6px; justify-content: center;">
                <a href="index.php">🏠 Inicio</a>
                <a href="registrar_consumo.php">➕ Registrar Consumo</a>
                <a href="ver_consumos.php">📋 Ver Historial de Consumos</a>
            </div>
        </nav>

        <h2>Catálogo de Alimentos y Bebidas</h2>

        <!-- Formulario para agregar productos -->
        <form action="productos.php" method="POST" style="margin-bottom: 20px; background: #f9f9f9; padding: 15px; border-radius: 5px;">
            <h3>Agregar Nuevo Producto</h3>
            <label>Nombre del Producto:</label>
            <input type="text" name="nombre" required placeholder="Ej. Desayuno Continental, Café, etc.">
            
            <label>Precio ($):</label>
            <input type="number" step="0.01" name="precio" required placeholder="0.00">
            
            <label>Categoría:</label>
            <select name="categoria">
                <option value="Comida">Comida</option>
                <option value="Bebida">Bebida</option>
                <option value="Snack">Snack</option>
            </select>
            
            <button type="submit" style="margin-top: 10px;">Guardar Producto</button>
        </form>

        <!-- Tabla de productos existentes -->
        <h3>Productos Disponibles</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Categoría</th>
            </tr>
            <?php 
            if ($productos && $productos->num_rows > 0) {
                while($p = $productos->fetch_assoc()) {
                    echo "<tr>
                        <td>{$p['id']}</td>
                        <td>{$p['nombre']}</td>
                        <td>$" . number_format($p['precio'], 2) . "</td>
                        <td>{$p['categoria']}</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='4' style='text-align:center;'>No hay productos registrados.</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
<?php $conexion->close(); ?>