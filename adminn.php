
<?php
session_start();

// Permitir solamente administradores
if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] != "admin") {
    header("Location: index.php");
    exit();
}
require_once "conexion.php";

$nombre = "Administrador";
$user = "admin";
$mail = "ProAdmin@gmail.com";
$pass = password_hash("adminPro1223", PASSWORD_DEFAULT);
$rol = "admin";

$sql = "INSERT INTO usuarios (nombre, usuario, correo, contrasena, rol)
        VALUES (?, ?, ?, ?, ?)";

try {
    $consulta = $conex->prepare($sql);
    $consulta->execute([$nombre, $user, $mail, $pass, $rol]);

    echo "Administrador creado correctamente";

} catch (PDOException $e) {
    echo "No se pudo crear el administrador, bro. Puede que ya exisa o algo asi.";
}
?>
