
<?php
$error = isset($_GET["error"]);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Inicio de sesión | Encuesta móvil</title>
</head>

<body>

    <main class="contenedor">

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
                <div id="imagen"></div>

        <script>
            var like = new Image();
            like.src = "images/like.jpg";
            like.width = 150;

            document.getElementById("imagen").appendChild(like);
        </script>

    </main>

    <footer>
        <p>Proyecto final | Especialidad de Programación</p>
    </footer>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>
</html>
