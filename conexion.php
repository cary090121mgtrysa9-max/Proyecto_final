<?php
$server = "localhost";
$bd = "encuesta_movil";
$user = "root";
$pass = "";

$conexion = new mysqli($server, $user, $pass, $bd);

if ($conexion->connect_error) {
    die("Error al conectar con la base de datos.");
}

$conexion->set_charset("utf8mb4");
?>
