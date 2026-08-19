<?php

include 'conexion.php';

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password_plana = $_POST['password'];
    $rol = $_POST['rol'];

    if (!empty($nombre) && !empty($email) && !empty($password_plana) && !empty($rol)) {
        
        $password_encriptada = password_hash($password_plana, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (nombre, email, password, rol) VALUES (?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssss", $nombre, $email, $password_encriptada, $rol);

        if ($stmt->execute()) {
            $mensaje = "¡Usuario registrado y contraseña encriptada con éxito!";
        } else {
            $mensaje = "Error al registrar el usuario: " . $conexion->error;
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
    <title>Registrar Nuevo Usuario - Hotel Velaris</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; padding: 50px; }
        .container { max-width: 400px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); margin: auto; }
        h2 { text-align: center; color: #333; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; background-color: #28a745; color: white; padding: 10px; border: none; border-radius: 4px; margin-top: 15px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #218838; }
        .mensaje { text-align: center; margin-top: 15px; color: green; font-weight: bold; }
        .volver { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <h2>Registrar Usuario</h2>
    <form action="registrar_usuario.php" method="POST">
        <label for="nombre">Nombre Completo:</label>
        <input type="text" name="nombre" required placeholder="Ej. Juan Pérez">

        <label for="email">Correo Electrónico:</label>
        <input type="email" name="email" required placeholder="correo@hotelvelaris.com">

        <label for="password">Contraseña:</label>
        <input type="password" name="password" required placeholder="Contraseña segura">

        <label for="rol">Rol de Usuario:</label>
        <select name="rol" required>
            <option value="">-- Seleccione un rol --</option>
            <option value="Administrador">Administrador</option>
            <option value="Recepcionista">Recepcionista</option>
        </select>

        <button type="submit">Registrar Usuario</button>
    </form>

    <?php if (!empty($mensaje)) { echo "<p class='mensaje'>$mensaje</p>"; } ?>
    
    <a href="login.php" class="volver">Volver al inicio de sesión</a>
</div>

</body>
</html>