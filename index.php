<?php
include 'seguridad.php';
include 'conexion.php';

$habitaciones_mapa = $conexion->query("SELECT * FROM habitaciones ORDER BY numero ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Control - Hotel Velaris</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .mapa-habitaciones {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        .tarjeta-habitacion {
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            color: white;
            box-shadow: 0px 2px 5px rgba(0,0,0,0.1);
        }
        .tarjeta-habitacion.disponible { background-color: #27ae60; } /* Verde */
        .tarjeta-habitacion.ocupada { background-color: #c0392b; }    /* Rojo */
        .tarjeta-habitacion.mantenimiento { background-color: #f39c12; } /* Naranja */
        .tarjeta-habitacion h3 { margin: 0 0 5px 0; font-size: 20px; }
        .tarjeta-habitacion p { margin: 0; font-size: 14px; }
    </style>
</head>
<body>

    <div class="contenedor">
        <div style="text-align: center; margin-bottom: 20px;">
            <h1 style="color: #2c3e50; margin: 0;">Hotel Velaris</h1>
            <p style="color: #7f8c8d; font-size: 16px; margin: 5px 0;">Sistema de Gestión Administrativa</p>
        </div>

        <nav class="menu-navegacion" style="flex-direction: column; gap: 10px;">
            
            <div style="display: flex; flex-wrap: wrap; gap: 6px; justify-content: center;">
                <a href="ver_clientes.php">🏠 Clientes</a>
                <a href="ver_habitaciones.php">🛏️ Habitaciones</a>
                <a href="hacer_reserva.php">📅 Hacer Reserva</a>
            </div>
            
            <div style="display: flex; flex-wrap: wrap; gap: 6px; justify-content: center;">
                <a href="productos.php">🍽️ Menú / Productos</a> 
                <a href="servicios.php">🎯 Actividades y Servicios</a>
                <a href="registrar_pago.php">💳 Registro de Pago</a>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 6px; justify-content: center;">
                <a href="logout.php" style="color: #c0392b;">🚪 Cerrar Sesión</a>
            </div>
            
        </nav>

        <div style="margin-top: 40px;">
            <h2>Mapa de Habitaciones en Tiempo Real</h2>
            <div class="mapa-habitaciones">
                <?php if ($habitaciones_mapa && $habitaciones_mapa->num_rows > 0) { ?>
                    <?php while($hab = $habitaciones_mapa->fetch_assoc()) { 
                        
                        $estado_clase = strtolower($hab['estado']);
                    ?>
                        <div class="tarjeta-habitacion <?php echo $estado_clase; ?>">
                            <h3>#<?php echo $hab['numero']; ?></h3>
                            <p><?php echo $hab['tipo']; ?></p>
                            <p style="font-size: 12px; margin-top: 5px; font-weight: bold;">
                                [ <?php echo ucfirst($hab['estado']); ?> ]
                            </p>
                        </div>
                    <?php } ?>
                <?php } else { ?>
                    <p style="color: #7f8c8d; grid-column: 1 / -1;">No hay habitaciones registradas todavía. Ve a "Habitaciones" para dar de alta la primera.</p>
                <?php } ?>
            </div>
        </div>
    </div>

</body>
</html>