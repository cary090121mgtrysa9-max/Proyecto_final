<?php
require_once("conexion.php");

$sql = "SELECT * FROM aplicaciones
        WHERE nombre IN ('Instagram', 'TikTok', 'Facebook', 'X', 'Telegram', 'Twitch', 'WhatsApp', 'Threads', 'Snapchat', 'LinkedIn')";//obtener las aplicaciones que se van a mostrar
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Encuesta sobre el uso del celular</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

<header>
    <h1>Encuesta sobre el uso del celular</h1>
    <p>Registro de información sobre el uso de aplicaciones móviles</p>
</header>

<main>
    <form action="guardar_encuesta.php" method="POST">

        <h2>Datos personales</h2>

        <label>Edad:</label>
        <input type="number" name="edad" min="1" max="100" required>

        <label>Sexo:</label>
        <select name="sexo" required>
            <option value="">Selecciona una opción</option>
            <option value="Masculino">Masculino</option>
            <option value="Femenino">Femenino</option>
        </select>

        <label>Escolaridad:</label>
        <select name="escolaridad" required>
            <option value="">Selecciona tu escolaridad</option>
            <option value="Sin estudios">Sin estudios</option>
            <option value="Primaria">Primaria</option>
            <option value="Secundaria">Secundaria</option>
            <option value="Preparatoria">Preparatoria</option>
            <option value="Licenciatura">Licenciatura</option>
        </select>

        <h2>Horas de uso por aplicación</h2>
        <p>Escribe cuántas horas utilizas cada aplicación al día.</p>

        <?php
        while ($aplicacion = $resultado->fetch_assoc()) {
        ?>

            <div class="aplicacion">
                <label>
                    <?php echo htmlspecialchars($aplicacion["nombre"]); ?>
                </label>

                <input type="number"
                name="horas[<?php echo $aplicacion['id_aplicacion']; ?>]"
                min="0" max="24" step="0.5"
                placeholder="Horas"
                required>
            </div>

        <?php
        }
        ?>

        <button type="submit">Enviar encuesta</button>

    </form>
</main>

<footer>
    <p>Proyecto escolar - Uso de dispositivos móviles</p>
</footer>

</body>
</html>
