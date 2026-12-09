
<?php
session_start();
require_once("conexion.php");

if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] != "admin") {
    header("Location: index.php");
    exit();
}

if (!isset($_GET["id"])) {
    header("Location: aplicaciones.php");
    exit();
}

$id = intval($_GET["id"]);
$error = "";

$consulta = $conexion->prepare("SELECT * FROM aplicaciones WHERE id_app = ?");
$consulta->bind_param("i", $id);
$consulta->execute();
$resultado = $consulta->get_result();

if ($resultado->num_rows == 0) {
    header("Location: aplicaciones.php");
    exit();
}

$app = $resultado->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST["nombre_app"]);
    $tipo = $_POST["tipo_app"];

    if ($nombre == "") {
        $error = "Escribe el nombre de la aplicación.";
    } elseif (!in_array($tipo, array("productiva", "no productiva"))) {
        $error = "Selecciona un tipo válido.";
    } else {
        $actualizar = $conexion->prepare(
            "UPDATE aplicaciones SET nombre_app = ?, tipo_app = ? WHERE id_app = ?"
        );
        $actualizar->bind_param("ssi", $nombre, $tipo, $id);

        if ($actualizar->execute()) {
            header("Location: aplicaciones.php");
            exit();
        } else {
            $error = "No se pudo actualizar.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar aplicación</title>
</head>
<body>
    <h1>Editar aplicación</h1>

    <p><?php echo htmlspecialchars($error); ?></p>

    <form method="POST">
        <label>Nombre:</label>
        <input type="text" name="nombre_app"
        value="<?php echo htmlspecialchars($app["nombre_app"]); ?>" required>

        <br><br>

        <label>Tipo:</label>
        <select name="tipo_app">
            <option value="productiva"
            <?php if ($app["tipo_app"] == "productiva") echo "selected"; ?>>
                Productiva
            </option>

            <option value="no productiva"
            <?php if ($app["tipo_app"] == "no productiva") echo "selected"; ?>>
                No productiva
            </option>
        </select>

        <br><br>

        <button type="submit">Guardar cambios</button>
    </form>

    <a href="aplicaciones.php">Regresar</a>
</body>
</html>
