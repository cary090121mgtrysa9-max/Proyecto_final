
<?php

session_start();
require_once("conexion.php");

// Verificar que el usuario haya iniciado sesión
if (!isset($_SESSION["id_usuario"])) {
    header("Location: index.php");
    exit();
}

// Obtener los datos del usuario
$nombre = $_SESSION["nombre"];
$usuario = $_SESSION["usuario"];
$rol = $_SESSION["rol"];

// Consultar información general
$totalUsuarios = $conexion->query(
    "SELECT COUNT(*) AS total FROM usuarios"
)->fetch_assoc()["total"];

$totalApps = $conexion->query(
    "SELECT COUNT(*) AS total FROM aplicaciones"
)->fetch_assoc()["total"];

$totalEncuestas = $conexion->query(
    "SELECT COUNT(*) AS total FROM encuestas"
)->fetch_assoc()["total"];

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<<<<<<< HEAD
    <title>Panel principal</title>
    <link rel="stylesheet" href="dashboard.css">
=======
    <link rel="stylesheet" href="style.css">
    <title>Dashboard - Encuesta Móvil</title>
>>>>>>> origin/main
</head>
<body>

    <header>
        <h1>Panel principal</h1>

        <p>
            Bienvenido,
            <?php echo htmlspecialchars($nombre); ?>
        </p>

        <p>
            Usuario: <?php echo htmlspecialchars($usuario); ?>
        </p>

        <p>
            Tipo de usuario: <?php echo htmlspecialchars($rol); ?>
        </p>
    </header>

    <nav>

        <a href="dashboard.php">Inicio</a>

        <?php if ($rol == "admin") { ?>

            <a href="aplicaciones.php">Aplicaciones</a>
            <a href="reportes.php">Reportes</a>

        <?php } else { ?>

            <a href="encuesta.php">Realizar encuesta</a>

        <?php } ?>

        <a href="cerrar.php">Cerrar sesión</a>

    </nav>

    <main>

        <h2>Información general del sistema</h2>

        <p>
            Este sistema permite registrar y consultar información
            sobre el uso de aplicaciones en los teléfonos celulares.
        </p>

        <?php if ($rol == "admin") { ?>

            <section class="estadisticas">

                <div class="tarjeta">
                    <h3>Usuarios registrados</h3>
                    <p><?php echo $totalUsuarios; ?></p>
                </div>

                <div class="tarjeta">
                    <h3>Aplicaciones registradas</h3>
                    <p><?php echo $totalApps; ?></p>
                </div>

                <div class="tarjeta">
                    <h3>Encuestas realizadas</h3>
                    <p><?php echo $totalEncuestas; ?></p>
                </div>

            </section>

            <h2>Administración</h2>

            <p>
                Desde este panel puedes administrar las aplicaciones
                y consultar los reportes del sistema.
            </p>

            <a href="aplicaciones.php">Administrar aplicaciones</a>

            <br><br>

            <a href="reportes.php">Consultar reportes</a>

        <?php } else { ?>

            <h2>Encuesta sobre el uso del celular</h2>

            <p>
                Participa respondiendo la encuesta para conocer
                cuánto tiempo se utiliza cada aplicación.
            </p>

            <a href="encuesta.php">Contestar encuesta</a>

        <?php } ?>

    </main>

    <footer>
        <p>Sistema de encuesta sobre el uso del celular</p>
    </footer>

</body>
</html>
