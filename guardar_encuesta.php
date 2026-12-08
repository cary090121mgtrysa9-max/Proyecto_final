<?php
require_once("conexion.php");

// Activar los errores de MySQL para poder detectar problemas
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Recibir los datos del formulario
$edad = isset($_POST["edad"]) ? $_POST["edad"] : "";
$sexo = isset($_POST["sexo"]) ? $_POST["sexo"] : "";
$escolaridad = isset($_POST["escolaridad"]) ? $_POST["escolaridad"] : "";
$horas = isset($_POST["horas"]) ? $_POST["horas"] : array();

$error = "";

// Opciones permitidas
$sexos = array("Masculino", "Femenino");

$escolaridades = array(
    "Sin estudios",
    "Primaria",
    "Secundaria",
    "Preparatoria",
    "Licenciatura"
);

// Lista de aplicaciones que utiliza la encuesta
$nombres = array(
    "Instagram",
    "TikTok",
    "Facebook",
    "X",
    "Telegram",
    "Twitch",
    "WhatsApp",
    "Threads",
    "Snapchat",
    "LinkedIn"
);

// Comprobar que el formulario se haya enviado
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    $error = "No se recibieron datos del formulario.";
}

// Validar la edad
else if ($edad == "" || !filter_var($edad, FILTER_VALIDATE_INT) || $edad < 1 || $edad > 100) {
    $error = "La edad debe ser un número entero entre 1 y 100.";
}

// Validar el sexo
else if (!in_array($sexo, $sexos)) {
    $error = "Selecciona un sexo válido.";
}

// Validar la escolaridad
else if (!in_array($escolaridad, $escolaridades)) {
    $error = "Selecciona una escolaridad válida.";
}

// Obtener las aplicaciones de la base de datos
if ($error == "") {

    $sql = "SELECT id_aplicacion, nombre FROM aplicaciones
            WHERE nombre IN (
                'Instagram', 'TikTok', 'Facebook', 'X', 'Telegram',
                'Twitch', 'WhatsApp', 'Threads', 'Snapchat', 'LinkedIn'
            )";

    $resultado = $conexion->query($sql);

    $lista_aplicaciones = array();

    while ($fila = $resultado->fetch_assoc()) {
        $lista_aplicaciones[] = $fila;
    }
    if (count($lista_aplicaciones) != 10) {
        $error = "Faltan aplicaciones registradas en la base de datos.";
    }
}

// Validar las horas de uso
if ($error == "") {

    foreach ($lista_aplicaciones as $aplicacion) {

        $id = $aplicacion["id_aplicacion"];

        if (!isset($horas[$id]) || $horas[$id] == "") {
            $error = "Debes ingresar las horas de todas las aplicaciones.";
            break;
        }

        if (!is_numeric($horas[$id]) ||
            $horas[$id] < 0 || $horas[$id] > 24) {

            $error = "Las horas deben estar entre 0 y 24.";
            break;
        }
    }
}

// Guardar los datos si no existen errores
if ($error == "") {

    try {

        // Iniciar una transacción
        $conexion->begin_transaction();

        // Guardar los datos personales
        $consulta = $conexion->prepare(
            "INSERT INTO encuestas (edad, sexo, escolaridad)
            VALUES (?, ?, ?)"
        );

        $consulta->bind_param("iss", $edad, $sexo, $escolaridad);
        $consulta->execute();

        // Obtener el ID de la encuesta
        $id_encuesta = $conexion->insert_id;

        // Preparar el registro de las horas
        $detalle = $conexion->prepare(
            "INSERT INTO detalle_encuesta
            (id_encuesta, id_aplicacion, horas_uso)
            VALUES (?, ?, ?)"
        );

        // Guardar las horas de cada aplicación
        foreach ($lista_aplicaciones as $aplicacion) {

            $id_aplicacion = $aplicacion["id_aplicacion"];
            $horas_uso = $horas[$id_aplicacion];

            $detalle->bind_param(
                "iid",
                $id_encuesta,
                $id_aplicacion,
                $horas_uso
            );

            $detalle->execute();
        }

        // Confirmar los registros
        $conexion->commit();

        echo "<h2>¡Encuesta guardada correctamente!</h2>";
        echo "<p>Gracias por participar.</p>";
        echo '<a href="encuesta.php">Responder otra encuesta</a>';

        $consulta->close();
        $detalle->close();

    } catch (Throwable $e) {

        // Cancelar los cambios si ocurre algún error, por si acaso
        $conexion->rollback();

        echo "<h2>Error al guardar la encuesta</h2>";
        echo "<p>No fue posible guardar tus respuestas.</p>";
        echo '<a href="encuesta.php">Intentar nuevamente</a>';
    }

} else {

    // Mostrar el mensaje de error si esta mal en allgo
    echo "<h2>Error en la encuesta</h2>";
    echo "<p>" . htmlspecialchars($error) . "</p>";
    echo '<a href="encuesta.php">Regresar</a>';
}

$conexion->close();
?>
