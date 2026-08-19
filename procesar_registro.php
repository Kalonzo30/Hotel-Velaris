<?php
include 'conexion.php';

$usuario = $_POST['usuario'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT); // ¡Muy importante! Guardamos la contraseña encriptada

$sql = "INSERT INTO usuarios (usuario, password) VALUES ('$usuario', '$password')";
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><link rel="stylesheet" href="estilos.css"></head>
<body>
    <div class="contenedor" style="text-align: center; margin-top: 50px;">
        <?php if ($conexion->query($sql) === TRUE) {
            echo "<h2>✅ Usuario creado correctamente</h2>";
            echo "<a href='login.php'>Ir al Login</a>";
        } else { echo "<h2>❌ Error al crear usuario</h2>"; } ?>
    </div>
</body>
</html>