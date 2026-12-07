<?php
require_once("conexion.php");

// Recibir los datos del formulario
$edad = isset($_POST["edad"]) ? $_POST["edad"] : "";
$horas_total = isset($_POST["horas_total"]) ? $_POST["horas_total"] : "";
$aplicaciones = isset($_POST["aplicaciones"]) ? $_POST["aplicaciones"] : array();
$horas = isset($_POST["horas"]) ? $_POST["horas"] : array();

$error = "";

// Validar los campos
if ($edad == "" || $horas_total == "") {
    $error = "Todos los campos generales son obligatorios.";
}
else if (!is_numeric($edad) || $edad < 1 || $edad > 100) {
    $error = "La edad debe estar entre 1 y 100 años.";
}
else if (!is_numeric($horas_total) || $horas_total < 0 || $horas_total > 24) {
    $error = "Las horas totales deben estar entre 0 y 24.";
}
else if (count($aplicaciones) == 0) {
    $error = "Debes seleccionar al menos una aplicación.";
}

// Validar las horas de cada app
if ($error == "") {
    foreach ($aplicaciones as $id) {

        if (!isset($horas[$id]) || $horas[$id] == "") {
            $error = "Debes indicar las horas de cada aplicación seleccionada.";
            break;
        }

        if (!is_numeric($horas[$id]) || $horas[$id] < 0 || $horas[$id] > 24) {
            $error = "Las horas de las aplicaciones deben estar entre 0 y 24.";
            break;
        }
    }
}
 // si no hay errores se guardan los datos
if ($error == "") {

    // Iniciar una transacción para guardar los datos relacionados
    $conexion->begin_transaction();

    try {

        // Guardar la encuesta principal
        $consulta = $conexion->prepare(
            "INSERT INTO encuestas (edad, horas_total) VALUES (?, ?)"
        );

        $consulta->bind_param("id", $edad, $horas_total);
        $consulta->execute();

        // Obtener el ID de la encuesta que se acaba de guardar
        $id_encuesta = $conexion->insert_id;

        // Guardar las horas de cada aplicación
        $consulta_detalle = $conexion->prepare(
            "INSERT INTO detalle_encuesta
            (id_encuesta, id_aplicacion, horas_uso)
            VALUES (?, ?, ?)"
        );

        foreach ($aplicaciones as $id) {

            $horas_uso = $horas[$id];

            $consulta_detalle->bind_param(
                "iid",
                $id_encuesta,
                $id,
                $horas_uso
            );

            $consulta_detalle->execute();
        }

        // Confirmar que todos los datos se guardaron
        $conexion->commit();

        echo "<h2>¡Encuesta guardada correctamente!</h2>";
        echo "<p>Gracias por participar.</p>";
        echo '<a href="encuesta.php">Volver a la encuesta</a>';

        $consulta->close();
        $consulta_detalle->close();

    } catch (Exception $e) {

        // Si ocurre un error se cancelar los cambios
        $conexion->rollback();

        echo "<h2>Error al guardar la encuesta</h2>";
        echo "<p>No fue posible guardar tus respuestas.</p>";
        echo '<a href="encuesta.php">Intentar nuevamente</a>';
    }

} else {

    // Mostrar el error encontrado
    echo "<h2>Error en la encuesta</h2>";
    echo "<p>" . htmlspecialchars($error) . "</p>";
    echo '<a href="encuesta.php">Regresar</a>';
}

$conexion->close();
?>
