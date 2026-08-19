<?php include 'seguridad.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Habitación</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <nav class="menu-navegacion">
            <a href="index.php">🏠 Inicio</a>
            <a href="ver_habitaciones.php">📋 Ver Habitaciones</a>
        </nav>
        
        <h2>Registrar Nueva Habitación</h2>
        
        <form action="procesar_habitacion.php" method="POST">
            <label>Número de Habitación:</label>
            <input type="text" name="numero" required>
            
            <label>Tipo de Habitación:</label>
            <select name="tipo" required>
                <option value="Individual">Individual</option>
                <option value="Doble">Doble</option>
                <option value="Suite">Suite</option>
            </select>
            
            <label>Precio por Noche:</label>
            <input type="number" step="0.01" name="precio" placeholder="Ej. 1500.00" required>
            
            <label>Estado:</label>
            <select name="estado" required>
                <option value="disponible">Disponible</option>
                <option value="ocupada">Ocupada</option>
                <option value="mantenimiento">Mantenimiento</option>
            </select>
            
            <button type="submit">Guardar Habitación</button>
        </form>
    </div>
</body>
</html>