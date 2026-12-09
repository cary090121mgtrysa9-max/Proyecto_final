<?php
require_once("conexion.php");

// Obtener los datos del formulario
$edad = $_POST['edad'];
$sexo = $_POST['sexo'];
$escolaridad = $_POST['escolaridad'];

// Validar los datos principales
if (empty($edad) || empty($sexo) || empty($escolaridad)) {
    die("Error: Todos los campos son obligatorios.");
}

// Preparar el registro de la encuesta
$sql = "INSERT INTO encuestas (edad, sexo, escolaridad)
        VALUES (?, ?, ?)";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("iss", $edad, $sexo, $escolaridad);

if ($stmt->execute()) {

    // Obtener el ID de la encuesta recién registrada
    $id_encuesta = $conexion->insert_id;

    // Obtener las aplicaciones registradas
    $sql_apps = "SELECT id_app, nombre_app FROM aplicaciones";
    $resultado = $conexion->query($sql_apps);

    // Preparar el registro de los detalles
    $sql_detalle = "INSERT INTO detalle_encuesta
                    (id_encuesta, id_app, horas_uso)
                    VALUES (?, ?, ?)";

    $stmt_detalle = $conexion->prepare($sql_detalle);

    while ($app = $resultado->fetch_assoc()) {

        $id_app = $app['id_app'];

        // Obtener las horas de uso de cada aplicación
        $nombre_campo = "app_" . $id_app;

        if (isset($_POST[$nombre_campo])) {

            $horas = $_POST[$nombre_campo];

            if ($horas >= 0) {

                $stmt_detalle->bind_param(
                    "iid",
                    $id_encuesta,
                    $id_app,
                    $horas
                );

                $stmt_detalle->execute();
            }
        }
    }

    echo "<script>
        alert('Encuesta guardada correctamente');
        window.location.href='encuesta.php';
    </script>";

} else {
    echo "Error al guardar la encuesta: " . $stmt->error;
}
?>
