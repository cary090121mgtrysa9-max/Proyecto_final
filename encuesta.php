<?php
session_start();
require_once("conexion.php");

// Permitir solamente encuestados
if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] != "encuestado") {
    header("Location: index.php");
    exit();
}

// Consultar las aplicaciones
$sql = "SELECT id_aplicacion, nombre FROM aplicaciones
        WHERE nombre IN ('Instagram', 'TikTok', 'Facebook', 'X', 'Telegram', 'Twitch', 'WhatsApp', 'Threads', 'Snapchat', 'LinkedIn')";

$resultado = $conexion->query($sql);

if (!$resultado) {
    die("Error al consultar las aplicaciones.");
}

$aplicaciones = array();

while ($fila = $resultado->fetch_assoc()) {
    $aplicaciones[] = $fila;
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Encuesta de uso móvil</title>
</head>
<body>

<header>
    <h1>Encuesta sobre el uso de dispositivos móviles</h1>

    <nav>
        <a href="dashboard.php">Inicio</a>
        <a href="encuesta.php">Encuesta</a>
        <a href="cerrar.php">Cerrar sesión</a>
    </nav>
</header>

<main>

    <h2>Datos personales</h2>

    <p>
        Hola, <?php echo htmlspecialchars($_SESSION["nombre"]); ?>.
        Contesta las siguientes preguntas.
    </p>

    <form action="guardar_encuesta.php" method="POST">

        <fieldset>
            <legend>Información general</legend>

            <label>Edad:</label>
            <input type="number" name="edad" min="1" max="100" required>

            <br><br>

            <label>Sexo:</label>
            <select name="sexo" required>
                <option value="">Selecciona una opción</option>
                <option value="Masculino">Masculino</option>
                <option value="Femenino">Femenino</option>
            </select>

            <br><br>

            <label>Escolaridad:</label>
            <select name="escolaridad" required>
                <option value="">Selecciona tu escolaridad</option>
                <option value="Sin estudios">Sin estudios</option>
                <option value="Primaria">Primaria</option>
                <option value="Secundaria">Secundaria</option>
                <option value="Preparatoria">Preparatoria</option>
                <option value="Licenciatura">Licenciatura</option>
            </select>
        </fieldset>

        <fieldset>
            <legend>Horas de uso por aplicación</legend>

            <p>Escribe cuántas horas al día utilizas cada aplicación. Si no la utilizas, escribe 0.</p>

            <?php foreach ($aplicaciones as $app) { ?>

                <label>
                    <?php echo htmlspecialchars($app["nombre"]); ?>:
                </label>

                <input type="number"
                       name="horas[<?php echo $app["id_aplicacion"]; ?>]"
                       min="0" max="24" step="0.5"
                       placeholder="Horas"
                       required>

                <br><br>

            <?php } ?>

        </fieldset>

        <button type="submit">Enviar encuesta</button>

    </form>

</main>

<footer>
    <p>Proyecto final - Especialidad de Programación</p>
    <p>Encuesta sobre el uso de dispositivos móviles</p>
</footer>

</body>
</html>
