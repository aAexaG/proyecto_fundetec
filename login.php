<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="logo">
           <img src="img/image.jpg" alt="logo">
        </div>
    <h2>Login</h2>
    <form action="validar.php" method="POST">
        <label for="usuario">Usuario:</label>
        <input type="text" name="usuario" required><br><br>

        <label for="clave">Contraseña:</label>
        <input type="password" name="clave" required><br><br>

        <input type="submit" value="Ingresar">
    </form>
</body>
</html>
