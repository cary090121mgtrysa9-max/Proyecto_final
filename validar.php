
<?php
session_start();

require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user = $_POST['nombreUsuario'] ?? '';
    $clave = $_POST['clave'] ?? '';

    if ($nombreUsuario == "" || $clave == "") {
        header("Location: index.php?error=1");
        exit;
    }

    $consulta = $conex->prepare(
        "SELECT * FROM usuarios WHERE usuario = ?"
    );

    $consulta->execute([$User]);

    $datos = $consulta->fetch(PDO::FETCH_ASSOC);
   
    if ($datos && password_verify($clave, $datos['contrasena'])) {

        session_regenerate_id(true);

        $_SESSION['id_usuario'] = $datos['id_usuario'];
        $_SESSION['nombre'] = $datos['nombre'];
        $_SESSION['rol'] = $datos['rol'];

        if ($datos['rol'] == 'admin') {
            header("Location: dashboard.php");
            exit;
        } else {
            header("Location: encuesta.php");
            exit;
        }

    } else {
        header("Location: index.php?error=1");
        exit;
    }

} else {
    header("Location: index.php");
    exit;
}
?>
