<?php
session_start();

// Verificar que el usuario haya iniciado
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

$mensaje = "";
$error = "";
// Hubo un error aqui antes
// Lista de aplicaciones disponibles
$aplicaciones = array(
    "WhatsApp",
    "TikTok",
    "Instagram",
    "Facebook",
    "YouTube",
    "Spotify",
    "Google",
    "Netflix",
    "Telegram",
    "Videojuegos"
);

// Revisar si se enviaron los datos del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $edad = isset($_POST["edad"]) ? $_POST["edad"] : "";
    $aplicacion = isset($_POST["aplicacion"]) ? $_POST["aplicacion"] : array();
    $horas = isset($_POST["horas"]) ? $_POST["horas"] : array();

    // Validar que la edad sea un número válido
    if ($edad == "" || !is_numeric($edad) || $edad < 1 || $edad > 100) {
        $error = "Escribe una edad válida.";
    } elseif (count($aplicacion) == 0) {
        $error = "Debes seleccionar al menos una aplicación.";
    } else {

        // Revisar que las horas correspondan a las apps
        foreach ($aplicacion as $app) {
            if (!isset($horas[$app]) || !is_numeric($horas[$app]) ||
                $horas[$app] < 0 || $horas[$app] > 24) {
                $error = "Revisa las horas de uso de tus aplicaciones.";
                break;
            }
        }

        if ($error == "") {
            $mensaje = "Los datos de tu encuesta fueron recibidos correctamente.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encuesta de uso móvil</title>
</head>
<body>

<header>
    <h1>Encuesta sobre el uso de dispositivos móviles</h1>

    <nav>
        <a href="dashboard.php">Inicio</a>
        <a href="encuesta.php">Encuesta</a>
        <a href="logout.php">Cerrar sesión</a>
    </nav>
</header>

<main>

    <section>
        <h2>Datos personales</h2>

        <p>
            Hola, <?php echo htmlspecialchars($_SESSION["nombre"]); ?>.
            Contesta las siguientes preguntas sobre el uso de tu celular.
        </p>

        <?php if ($mensaje != "") { ?>
            <p><?php echo $mensaje; ?></p>
        <?php } ?>

        <?php if ($error != "") { ?>
            <p><?php echo $error; ?></p>
        <?php } ?>

        <form action="encuesta.php" method="POST" id="formEncuesta">

            <fieldset>
                <legend>Información general</legend>

                <label for="edad">¿Cuántos años tienes?</label>
                <input type="number" name="edad" id="edad"
                       min="1" max="100" required>
            </fieldset>

            <fieldset>
                <legend>Aplicaciones que utilizas</legend>

                <p>Selecciona las aplicaciones que utilizas:</p>

                <?php foreach ($aplicaciones as $app) { ?>

                    <label>
                        <input type="checkbox"
                               name="aplicacion[]"
                               value="<?php echo htmlspecialchars($app); ?>">
                        <?php echo htmlspecialchars($app); ?>
                    </label>

                    <br>

                <?php } ?>

            </fieldset>

            <fieldset>
                <legend>Tiempo de uso</legend>

                <p>Escribe cuántas horas al día utilizas cada aplicación seleccionada:</p>

                <?php foreach ($aplicaciones as $app) { ?>

                    <label for="horas_<?php echo htmlspecialchars($app); ?>">
                        <?php echo htmlspecialchars($app); ?>:
                    </label>

                    <input type="number"
                           name="horas[<?php echo htmlspecialchars($app); ?>]"
                           id="horas_<?php echo htmlspecialchars($app); ?>"
                           min="0" max="24" step="0.5"
                           placeholder="Horas al día">

                    <br>

                <?php } ?>

            </fieldset>

            <button type="submit">Enviar encuesta</button>

        </form>

    </section>

</main>

<footer>
    <p>Proyecto final - Especialidad de Programación</p>
    <p>Encuesta sobre el uso de dispositivos móviles</p>
</footer>

<script>
    // Se agregó una validación para evitar enviar una edad vacía o incorrecta
    const formulario = document.getElementById("formEncuesta");

    formulario.addEventListener("submit", function(event) {

        const edad = document.getElementById("edad").value;

        if (edad < 1 || edad > 100 || edad == "") {
            alert("Por favor, escribe una edad válida.");
            event.preventDefault();
            return;
        }

        // Verificar que se haya seleccionado al menos una app jeje
        const seleccionadas = document.querySelectorAll(
            'input[name="aplicacion[]"]:checked'
        );

        if (seleccionadas.length == 0) {
            alert("Selecciona al menos una aplicación.");
            event.preventDefault();
            return;
        }

        alert("Se enviará tu encuesta.");

    });
</script>

</body>
</html>
