<?php include 'seguridad.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Cliente</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <nav class="menu-navegacion">
            <a href="index.php">🏠 Inicio</a>
            <a href="ver_clientes.php">📋 Ver Clientes</a>
        </nav>
        
        <h2>Registrar Nuevo Cliente</h2>
        
        <form action="procesar_cliente.php" method="POST">
            <label>Nombre completo:</label>
            <input type="text" name="nombre" required>
            
            <label>Numero de identidad:</label>
            <input type="text" name="documento" required>

            <label>Teléfono:</label>
            <input type="text" name="telefono" required>
            
            <button type="submit">Guardar Cliente</button>
        </form>
    </div>
</body>
</html>