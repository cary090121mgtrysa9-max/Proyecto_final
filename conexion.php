<?php
$server = "localhost";
$bd = "encuesta_movil";
$user = "root";
$pass = "";

try {
    $conex = new PDO(
        "mysql:host=$server;dbname=$bd;charset=utf8mb4",
        $user,
        $pass
    );

    $conex->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    exit("Error al conectar con la base de datos.");
}
?>