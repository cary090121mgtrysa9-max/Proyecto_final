
<?php
$error = isset($_GET["error"]);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css">

    <title>Inicio de sesión | Encuesta móvil</title>
</head>

<body>

    <main class="contenedor">

        <section class="informacion">

            <h1>Uso de dispositivos móviles</h1>

            <p>
                En la actualidad, el teléfono celular ha dejado de ser una simple
                herramienta de comunicación para convertirse en una extensión
                indispensable de nuestra vida diaria. Desde el ámbito laboral y
                académico hasta el entretenimiento y las relaciones sociales,
                este dispositivo transforma constantemente la manera en que nos
                informamos, trabajamos e interactuamos con el mundo que nos rodea.
            </p>
            <br>
            <p>
                El propósito de esta encuesta es recopilar datos reales y actuales
                sobre los hábitos de consumo, el tiempo de exposición frente a la
                pantalla y el impacto tanto positivo como negativo, que el uso
                del teléfono móvil genera en tu rutina cotidiana, productividad
                y bienestar personal.
            </p>
            <br>
            <h3>Antes de comenzar, ten en cuenta lo siguiente:</h3>

            <p>
                <strong>Confidencialidad:</strong> Tus respuestas son completamente
                anónimas y se utilizarán únicamente con fines estadísticos y de investigación.
            </p>

            <p>
                <strong>Sinceridad:</strong> No existen respuestas correctas o incorrectas;
                lo más valioso es que respondas con total honestidad basándote en tu
                experiencia diaria.
            </p>

            <p>
                <strong>Duración:</strong> Completar el cuestionario te tomará
                aproximadamente entre 3 y 5 minutos.
            </p>

        </section>

        <section class="login">

            <div class="logo">
                <ion-icon name="phone-portrait-outline"></ion-icon>
            </div>

            <h1>¡Bienvenido!</h1>

            <p class="descripcion">
                Encuesta sobre el uso de dispositivos móviles
            </p>

            <h2>Iniciar sesión</h2>

            <?php if ($error) { ?>
                <p class="mensaje-error">
                    Usuario o contraseña incorrectos.
                </p>
            <?php } ?>

            <form action="validar.php" method="POST">

                <div class="campo">

                    <label for="nombreUsuario">Nombre de usuario</label>

                    <div class="input-icono">

                        <ion-icon name="person-outline"></ion-icon>

                        <input
                            type="text"
                            id="nombreUsuario"
                            name="nombreUsuario"
                            placeholder="Ingresa tu usuario"
                            required
                        >

                    </div>

                </div>

                <div class="campo">

                    <label for="clave">Contraseña</label>

                    <div class="input-icono">

                        <ion-icon name="lock-closed-outline"></ion-icon>

                        <input
                            type="password"
                            id="clave"
                            name="clave"
                            placeholder="Ingresa tu contraseña"
                            required
                        >

                    </div>

                </div>

                <button type="submit">
                    Iniciar sesión
                    <ion-icon name="arrow-forward-outline"></ion-icon>
                </button>

            </form>

            <p class="registro">
                ¿No tienes una cuenta?
                <a href="registro.php">Regístrate aquí</a>
            </p>

        </section>

        <section class="carrusel">

            <h2>El uso del celular en nuestra vida diaria</h2>
            <br>
            <div class="swiper mySwiper-1">

                <div class="swiper-wrapper">

                    <div class="swiper-slide">
                        <img src="images/zy.jpeg" alt="Uso de dispositivos móviles">
                    </div>

                    <div class="swiper-slide">
                        <img src="images/celular.jpeg" alt="Teléfono celular">
                    </div>

                    <div class="swiper-slide">
                        <img src="images/uso.jpeg" alt="Uso del celular">
                    </div>

                </div>

                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-pagination"></div>

            </div>

        </section>

    </main>

    <footer>
        <p>Proyecto final | Especialidad de Programación</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>

    <script>
        var swiper = new Swiper(".mySwiper-1", {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,

            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },

            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            }
        });
    </script>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>

</html>
