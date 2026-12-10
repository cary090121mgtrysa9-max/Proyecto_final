
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gracias</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <div class="contenedor">
        <div id="imagen"></div>

        <h1>¡Gracias por contestar, bro!</h1>
        <p>Tu participación es importante para nosotros.</p>

        <a href="cerrar.php">Finalizar</a>
    </div>
    <div id="imagen"></div>

    <h1>¡Gracias por contestar, bro!</h1>
    <p>Tu participación es importante para nosotros.</p>

    <script>
        var gracias = new Image();
        gracias.src = "images/gracias.jpg";
        gracias.width = 180;

        document.getElementById("imagen").appendChild(gracias);
    </script>

</body>
</html>
