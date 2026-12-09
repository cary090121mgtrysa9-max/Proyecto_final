<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
</head>
<body>

    <h1>Encuesta sobre el uso de dispositivos móviles</h1>
    <h2>Iniciar sesión</h2>
    <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>

    <form action="validar.php" method="POST">

        <label>Usuario:</label>
        <input type="text" name="nombreUsuario" required>

        <br><br>

        <label>Contraseña:</label>
        <input type="password" name="clave" required>

        <br><br>

        <button type="submit">Entrar</button>

    </form>

    <?php
    if (isset($_GET['error'])) {
        echo "<p>Usuario o contraseña incorrectos.</p>";
    }
    ?>

</body>
</html>