
<?php
session_start();

require_once("conexion.php");

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Recibir los datos del formulario
$usuario = $_POST["nombreUsuario"] ?? "";
$password = $_POST["clave"] ?? "";

// Buscar al usuario en la base de datos
$consulta = $conexion->prepare(
    "SELECT id_usuario, nombre, usuario, contrasena, rol
     FROM usuarios
     WHERE usuario = ?"
);

$consulta->bind_param("s", $usuario);
$consulta->execute();

$resultado = $consulta->get_result();

// Comprobar si existe el usuario
if ($fila = $resultado->fetch_assoc()) {

    // Verificar la contraseña
    if (password_verify($password, $fila["contrasena"])) {

        session_regenerate_id(true);

        // Guardar los datos en la sesión
        $_SESSION["id_usuario"] = $fila["id_usuario"];
        $_SESSION["usuario"] = $fila["usuario"];
        $_SESSION["nombre"] = $fila["nombre"];
        $_SESSION["rol"] = $fila["rol"];

        // Redirigir según el tipo de usuario
        if ($fila["rol"] == "admin") {
            header("Location: adminn.php");
            exit();
        } else {
            header("Location: dashboard.php");
            exit();
        }

    } else {
        header("Location: index.php?error=1");
        exit();
    }

} else {
    header("Location: index.php?error=1");
    exit();
}

$consulta->close();
$conexion->close();
?>
