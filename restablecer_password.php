<?php

include 'conexion.php';

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario_id = $_POST['usuario_id'];
    $nueva_password = $_POST['nueva_password'];

    if (!empty($usuario_id) && !empty($nueva_password)) {
        
        $password_encriptada = password_hash($nueva_password, PASSWORD_DEFAULT);

        $sql = "UPDATE usuarios SET password = ? WHERE id = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("si", $password_encriptada, $usuario_id);

        if ($stmt->execute()) {
            $mensaje = "¡Contraseña actualizada y encriptada correctamente!";
        } else {
            $mensaje = "Error al actualizar la contraseña: " . $conexion->error;
        }
        $stmt->close();
    } else {
        $mensaje = "Por favor, completa todos los campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Restablecer Contraseña - Hotel Velaris</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; padding: 50px; }
        .container { max-width: 400px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); margin: auto; }
        h2 { text-align: center; color: #333; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; background-color: #007bff; color: white; padding: 10px; border: none; border-radius: 4px; margin-top: 15px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #0056b3; }
        .mensaje { text-align: center; margin-top: 15px; color: green; font-weight: bold; }
        .volver { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <h2>Restablecer Contraseña</h2>
    <form action="restablecer_password.php" method="POST">
        <label for="usuario_id">Seleccionar Usuario:</label>
        <select name="usuario_id" required>
            <option value="">-- Seleccione un usuario --</option>
            <?php
            // Ajustamos la consulta para que use 'email' en lugar de 'usuario'
            $resultado = $conexion->query("SELECT id, email FROM usuarios");
            
            if ($resultado) {
                while ($row = $resultado->fetch_assoc()) {
                    // Ahora mostraremos el email en el menú desplegable
                    echo "<option value='".$row['id']."'>".$row['email']."</option>";
                }
            }
            ?>
        </select>

        <label for="nueva_password">Nueva Contraseña:</label>
        <input type="password" name="nueva_password" required placeholder="Ingresa la nueva contraseña">

        <button type="submit">Actualizar y Encriptar</button>
    </form>

    <?php if (!empty($mensaje)) { echo "<p class='mensaje'>$mensaje</p>"; } ?>
    
    <a href="login.php" class="volver">Volver al inicio de sesión</a>
</div>

</body>
</html>