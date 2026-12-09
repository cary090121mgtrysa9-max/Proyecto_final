
<?php
session_start();
require_once("conexion.php");

if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] != "admin") {
    header("Location: index.php");
    exit();
}

// Reporte 1: horas por aplicación
$sql1 = "SELECT a.nombre_app, SUM(d.horas_uso) AS total
         FROM aplicaciones a
         INNER JOIN detalle_encuesta d ON a.id_app = d.id_app
         GROUP BY a.id_app, a.nombre_app
         ORDER BY total DESC";

$resultado1 = $conexion->query($sql1);
$general = array();

while ($fila = $resultado1->fetch_assoc()) {
    $general[] = $fila;
}

// Reporte 2: aplicaciones productivas
$sql2 = "SELECT a.nombre_app, SUM(d.horas_uso) AS total
         FROM aplicaciones a
         INNER JOIN detalle_encuesta d ON a.id_app = d.id_app
         WHERE a.tipo_app = 'productiva'
         GROUP BY a.id_app, a.nombre_app";

$resultado2 = $conexion->query($sql2);
$productivas = array();

while ($fila = $resultado2->fetch_assoc()) {
    $productivas[] = $fila;
}

// Reporte 3: aplicaciones no productivas
$sql3 = "SELECT a.nombre_app, SUM(d.horas_uso) AS total
         FROM aplicaciones a
         INNER JOIN detalle_encuesta d ON a.id_app = d.id_app
         WHERE a.tipo_app = 'no productiva'
         GROUP BY a.id_app, a.nombre_app";

$resultado3 = $conexion->query($sql3);
$noProductivas = array();

while ($fila = $resultado3->fetch_assoc()) {
    $noProductivas[] = $fila;
}

// Reporte 4: horas por grupo de edades
$sql4 = "SELECT
         CASE
             WHEN e.edad BETWEEN 1 AND 17 THEN '1-17 años'
             WHEN e.edad BETWEEN 18 AND 25 THEN '18-25 años'
             WHEN e.edad BETWEEN 26 AND 35 THEN '26-35 años'
             WHEN e.edad BETWEEN 36 AND 50 THEN '36-50 años'
             ELSE '51 años o más'
         END AS grupo,
         SUM(d.horas_uso) AS total
         FROM encuestas e
         INNER JOIN detalle_encuesta d
         ON e.id_encuesta = d.id_encuesta
         GROUP BY grupo
         ORDER BY MIN(e.edad)";

$resultado4 = $conexion->query($sql4);
$edades = array();

while ($fila = $resultado4->fetch_assoc()) {
    $edades[] = $fila;
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes</title>
</head>
<body>

<header>
    <h1>Reportes del uso del celular</h1>

    <nav>
        <a href="dashboard.php">Inicio</a>
        <a href="aplicaciones.php">Aplicaciones</a>
        <a href="reportes.php">Reportes</a>
        <a href="cerrar.php">Cerrar sesión</a>
    </nav>
</header>

<main>
    <h2>Estadísticas generales</h2>

    <h3>1. Horas de uso por aplicación</h3>
    <canvas id="graficaGeneral"></canvas>

    <h3>2. Aplicaciones productivas</h3>
    <canvas id="graficaProductivas"></canvas>

    <h3>3. Aplicaciones no productivas</h3>
    <canvas id="graficaNoProductivas"></canvas>

    <h3>4. Horas de uso por grupo de edades</h3>
    <canvas id="graficaEdades"></canvas>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const general = <?php echo json_encode($general); ?>;
const productivas = <?php echo json_encode($productivas); ?>;
const noProductivas = <?php echo json_encode($noProductivas); ?>;
const edades = <?php echo json_encode($edades); ?>;
</script>

<script src="reportes.js"></script>

</body>
</html>
