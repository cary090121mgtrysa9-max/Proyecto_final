<?php
require_once "conexion.php";


session_start();


// Verificar que sea el administrador
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}


// Verificar el ID
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id'])) {


    $id = filter_var($_POST['id'], FILTER_VALIDATE_INT);


    if (!$id || $id <= 0) {
        header("Location: aplicaciones.php?error=id");
        exit();
    }


    $sql = "DELETE FROM aplicaciones WHERE id = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id);


    if ($stmt->execute()) {
        header("Location: aplicaciones.php?mensaje=eliminada");
    } else {
        header("Location: aplicaciones.php?error=eliminar");
    }


    $stmt->close();
    exit();
}


header("Location: aplicaciones.php");
exit();
?>