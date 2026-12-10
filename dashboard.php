<?php

session_start();

// Verificar si el inicio
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

// Obtener los datos del usuario
$nombre = isset($_SESSION["nombre"]) ? $_SESSION["nombre"] : $_SESSION["usuario"];
$rol = isset($_SESSION["rol"]) ? $_SESSION["rol"] : "usuario";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Dashboard - Encuesta Móvil</title>
</head>
<body>

    <!--Encabezado principal-->
    <header>
        <h1>Encuesta sobre el uso de dispositivos móviles</h1>

        <!--Botón agregado para mostrar u ocultar el menú-->
        <button type="button" id="menuBoton">Menú ☰</button>

        <!--Menú de navegación-->
        <nav id="menu">
            <ul>
                <li><a href="dashboard.php">Inicio</a></li>

                <?php if ($rol == "admin") { ?>

                    <!--Estas opciones solamente aparecen para el admin-->
                    <li><a href="aplicaciones.php">Aplicaciones</a></li>
                    <li><a href="reportes.php">Reportes</a></li>
                    <li><a href="usuarios.php">Usuarios</a></li>

                <?php } else { ?>

                    <!--El usuario solo puede realizar la encuesta-->
                    <li><a href="encuesta.php">Realizar encuesta</a></li>

                <?php } ?>

                <li><a href="logout.php">Cerrar sesión</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <!--LLegada de los usuarios-->
        <section>
            <h2>Bienvenido, <?php echo htmlspecialchars($nombre); ?></h2>

            <p>
                Este es el panel principal del sistema de encuesta
                sobre el uso de dispositivos móviles.
            </p>

            <p>
                Tipo de usuario:
                <?php echo htmlspecialchars($rol); ?>
            </p>
        </section>
        <section>
            <h2>Sistema</h2>

            <article>
                <h3>Aplicaciones</h3>
                <p>
                    Consulta las aplicaciones registradas en el sistema.
                </p>

                <?php if ($rol == "admin") { ?>
                    <a href="aplicaciones.php">Administrar aplicaciones</a>
                <?php } ?>
            </article>

            <article>
                <h3>Reportes</h3>
                <p>
                    Consulta información sobre el tiempo de uso
                    de los dispositivos móviles.
                </p>

                <?php if ($rol == "admin") { ?>
                    <a href="reportes.php">Ver reportes</a>
                <?php } ?>
            </article>

            <article>
                <h3>Encuesta</h3>
                <p>
                    Registra información sobre el tiempo que utilizas
                    tus aplicaciones.
                </p>

                <a href="encuesta.php">Ir a la encuesta</a>
            </article>

        </section>

        <!-- Información general del proyecto -->
        <section>
            <h2>Acerca del sistema</h2>

            <p>
                Este sistema tiene como objetivo recopilar información
                sobre el uso de dispositivos móviles, identificar las
                aplicaciones más utilizadas y conocer el tiempo que
                las personas dedican a ellas.
            </p>
            <div id="imagen"></div>
            <script>
                var presentacion = new Image();
                presentacion.src = "images/presentacion.jpeg";
                presentacion.width = 180;

                document.getElementById("imagen").appendChild(presentacion);
            </script>
        </section>

    </main>

    <footer>
        <p>Proyecto final - Especialidad de Programación</p>
        <p>Quinto semestre</p>
    </footer>
    <!--Codigo para pie de pagina arriba-->
    <script>
        // Se agregó una función para abrir y cerrar el menú.
        const menuBoton = document.getElementById("menuBoton");
        const menu = document.getElementById("menu");

        menuBoton.addEventListener("click", function() {

            // Se revisa si el menú está visible.
            if (menu.hidden == true) {
                menu.hidden = false;
            } else {
                menu.hidden = true;
            }

        });

        // Resaltar el enlace
        const enlaces = document.querySelectorAll("nav a");

        enlaces.forEach(function(enlace) {

            if (enlace.href == window.location.href) {
                enlace.setAttribute("aria-current", "page");
            }

        });
    </script>

</body>
</html>