<?php
session_start();
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT id, nombre, password FROM usuarios WHERE email = '$email'";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows == 1) {
        $usuario = $resultado->fetch_assoc();
        if (password_verify($password, $usuario['password'])) {
            $_SESSION['usuario'] = $usuario['nombre'];
            header("Location: index.php");
        } else {
            echo "Contraseña incorrecta.";
        }
    } else {
        echo "Usuario no encontrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Hotel Velaris</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor" style="max-width: 400px; margin-top: 50px;">
        <h2>Iniciar Sesión</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit">Entrar</button>
            <div style="text-align: center; margin-top: 15px;">
                <a href="restablecer_password.php" style="color: #007bff; text-decoration: none; font-size: 14px; margin-right: 15px;">¿Olvidaste tu contraseña?</a>
                <a href="registrar_usuario.php" style="color: #28a745; text-decoration: none; font-size: 14px;">Registrar nuevo usuario</a>
            </div>
        </form>
    </div>
</body>
</html>