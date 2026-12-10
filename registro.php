
<?php
require_once "conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $usuario = trim($_POST["usuario"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $contrasena = $_POST["contrasena"] ?? "";
    $confirmar = $_POST["confirmar"] ?? "";

    if ($nombre == "" || $usuario == "" || $correo == "" || $contrasena == "") {
        $mensaje = "Todos los campos son obligatorios.";

    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "El correo no es decente.";

    } elseif (strlen($contrasena) < 8) {
        $mensaje = "Deben ser al menos 8 caracteres.";

    } elseif ($contrasena != $confirmar) {
        $mensaje = "Las contraseñas no coinciden.";

    } else {

        $buscar = $conexion->prepare(
            "SELECT id_usuario FROM usuarios WHERE usuario = ?"
        );

        $buscar->bind_param("s", $usuario);
        $buscar->execute();

        $resultado = $buscar->get_result();

        if ($resultado->num_rows > 0) {
            $mensaje = "Ese nombre de usuario ya está registrado, bro.";

        } else {

            $pass = password_hash($contrasena, PASSWORD_DEFAULT);
            $rol = "encuestado";

            $sql = "INSERT INTO usuarios
                    (nombre, usuario, correo, contrasena, rol)
                    VALUES (?, ?, ?, ?, ?)";

            $consulta = $conexion->prepare($sql);
            $consulta->bind_param(
                "sssss",
                $nombre,
                $usuario,
                $correo,
                $pass,
                $rol
            );

            if ($consulta->execute()) {
                $mensaje = "¡Registro, exitoso! Ya puedes iniciar sesión.";
            } else {
                $mensaje = "No se pudo completar el registro =(";
            }

            $consulta->close();
        }

        $buscar->close();
    }
}

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Registro de usuario</title>
</head>
<body>

<header>
    <h1>Encuesta sobre el uso de dispositivos móviles</h1>
</header>

<main>
    <h2>Crear cuenta</h2>

    <form action="registro.php" method="POST">

        <label for="nombre">Nombre completo:</label>
        <input type="text" id="nombre" name="nombre" required>

        <br><br>

        <label for="usuario">Nombre de usuario:</label>
        <input type="text" id="usuario" name="usuario" required>

        <br><br>

        <label for="correo">Correo electrónico:</label>
        <input type="email" id="correo" name="correo" required>

        <br><br>

        <label for="contrasena">Contraseña:</label>
        <input type="password" id="contrasena" name="contrasena"
               minlength="8" required>

        <br><br>

        <label for="confirmar">Confirmar contraseña:</label>
        <input type="password" id="confirmar" name="confirmar" required>

        <br><br>

        <button type="submit">Registrarme</button>
        <div id="imagen"></div>

        <script>
            var vea = new Image();
            vea.src = "images/veA.jpeg";
            vea.width = 150;

            document.getElementById("imagen").appendChild(vea);
        </script>

    </form>

    <p><?php echo htmlspecialchars($mensaje); ?></p>

    <a href="index.php">Volver al inicio de sesión</a>
</main>

<footer>
    <p>Proyecto final - Realiza esta encuesta sobre dispositivos móviles</p>
</footer>

</body>
</html>