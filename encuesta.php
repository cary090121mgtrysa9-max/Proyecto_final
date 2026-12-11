<?php
session_start();
require_once("conexion.php");

// Permitir solamente encuestados
if (!isset($_SESSION["id_usuario"]) || $_SESSION["rol"] != "encuestado") {
    header("Location: index.php");
    exit();
}

// Consultar las aplicaciones registradas
$sql = "SELECT id_app, nombre_app FROM aplicaciones ORDER BY nombre_app";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encuesta sobre el uso del celular</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="encuesta.css">
</head>
<body>

    <header>
        <h1>Encuesta sobre el uso del celular</h1>

        <nav>
            <a href="dashboard.php">Inicio</a>
            <a href="encuesta.php">Encuesta</a>
            <a href="cerrar.php">Cerrar sesión</a>
        </nav>
    </header>

    <div class="contenedor">

        <section class="intro-encuesta">
            <h2>¿Por qué medimos el uso del celular?</h2>
            <p>
                El teléfono mezcla estudio, trabajo, mensajes y descanso en el mismo lugar, así que es fácil
                perder la noción del tiempo real frente a la pantalla. Varias entradas cortas al día suman más
                de lo que parece.
            </p>
            <p>
                No hay respuestas buenas ni malas: cruzar tus datos básicos con las horas por aplicación ayuda
                a ver qué apps concentran la atención según edad y escolaridad. Usa un promedio de un día
                normal (por ejemplo, <strong>0.5</strong> para media hora) y recuerda que es una estimación,
                no el conteo exacto de Android o iOS.
            </p>
        </section>

        <?php if ($resultado && $resultado->num_rows > 0) { ?>

            <form action="guardar_encuesta.php" method="POST">

                <h2>Datos personales</h2>

                <label>Edad:</label>
                <input type="number" name="edad" min="1" max="100" required>

                <label>Sexo:</label>
                <select name="sexo" required>
                    <option value="">Selecciona una opción</option>
                    <option value="Masculino">Masculino</option>
                    <option value="Femenino">Femenino</option>
                    <option value="Otro">Otro</option>
                    <option value="Prefiero no decirlo">Prefiero no decirlo</option>
                </select>

                <label>Escolaridad:</label>
                <select name="escolaridad" required>
                    <option value="">Selecciona una opción</option>
                    <option value="Secundaria">Secundaria</option>
                    <option value="Preparatoria">Preparatoria</option>
                    <option value="Universidad">Universidad</option>
                    <option value="Otro">Otro</option>
                </select>

                <h2>Uso de aplicaciones</h2>

                <p>Indica cuántas horas utilizas cada aplicación al día. Puedes escribir 0 si no la utilizas.</p>

                <?php while ($app = $resultado->fetch_assoc()) { ?>

                    <div class="aplicacion">

                        <label>
                            <?php echo htmlspecialchars($app["nombre_app"]); ?>
                        </label>

                        <input
                            type="number"
                            name="horas[<?php echo $app["id_app"]; ?>]"
                            min="0"
                            max="24"
                            step="0.5"
                            value="0"
                            required
                        >

                    </div>

                <?php } ?>

                <button type="submit">Enviar encuesta</button>

            </form>

        <?php } else { ?>

            <p>No hay aplicaciones registradas en el sistema.</p>

        <?php } ?>

        <br>

        <div id="imagen"></div>

        <script>
            var entiendas = new Image();
            entiendas.src = "images/paragent iendas.jpg";
            entiendas.width = 150;

            document.getElementById("imagen").appendChild(entiendas);
        </script>
        
        <a href="dashboard.php">Regresar al inicio</a>

    </div>

</body>
</html>