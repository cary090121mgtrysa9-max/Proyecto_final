<?php
require_once "conexion.php";

$nombre = "Administrador";
$user = "admin";
$mail = "ProAdmin@gmail.com";
$pass = password_hash("adminPro1223", PASSWORD_DEFAULT);
$rol = "admin";

$buscar = $conexion->prepare(
    "SELECT id_usuario FROM usuarios WHERE usuario = ?"
);

$buscar->bind_param("s", $user);
$buscar->execute();

$resultado = $buscar->get_result();

if ($resultado->num_rows > 0) {
    exit("El administrador ya existe.");
}

$sql = "INSERT INTO usuarios (nombre, usuario, correo, contrasena, rol)
        VALUES (?, ?, ?, ?, ?)";

$consulta = $conexion->prepare($sql);
$consulta->bind_param(
    "sssss",
    $nombre,
    $user,
    $mail,
    $pass,
    $rol
);

if ($consulta->execute()) {
    echo "Administrador creado correctamente.";
} else {
    echo "No se pudo crear el administrador.";
}

$buscar->close();
$consulta->close();
$conexion->close();
?>
