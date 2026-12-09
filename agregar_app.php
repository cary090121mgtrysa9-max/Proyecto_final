<?php
session_start();
require_once 'conexion.php';

// Solo permitir administrador
if (!isset($_SESSION['usuario_id']) || ($_SESSION['rol'] ?? '') !== 'administrador') {
    header('Location: index.php');
    exit;
}

$error = '';
$nombreApp = '';
$tipoApp = 'productiva';
$imagenApp = '';

function h(string $txt): string {
    return htmlspecialchars($txt, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombreApp = trim($_POST['nombre_app'] ?? '');
    $tipoApp   = strtolower(trim($_POST['tipo_app'] ?? ''));
    $imagenApp = trim($_POST['imagen_app'] ?? '');

    // Validación del lado del servidor
    if ($nombreApp === '') {
        $error = 'El nombre de la aplicación es obligatorio.';
    } elseif (mb_strlen($nombreApp) > 100) {
        $error = 'El nombre no debe superar los 100 caracteres.';
    } elseif (!in_array($tipoApp, ['productiva', 'no productiva'], true)) {
        $error = 'Selecciona un tipo de aplicación válido.';
    } else {
        $rutaImagen = $imagenApp !== '' ? $imagenApp : 'img/default.png';
        $sql = "INSERT INTO aplicaciones (nombre_app, tipo_app, imagen_app) VALUES (?, ?, ?)";

        try {
            if (isset($conexion) && $conexion instanceof mysqli) {
                $stmt = $conexion->prepare($sql);
                $stmt->bind_param('sss', $nombreApp, $tipoApp, $rutaImagen);
                $stmt->execute();
                $stmt->close();
            } elseif (isset($pdo) && $pdo instanceof PDO) {
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$nombreApp, $tipoApp, $rutaImagen]);
            }

            $_SESSION['mensaje_exito'] = 'Aplicación agregada correctamente.';
            header('Location: aplicaciones.php');
            exit;
        } catch (Throwable $e) {
            $error = 'No se pudo guardar la aplicación en la base de datos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Agregar aplicación</title>
</head>
<body>
  <header>
    <button type="button" id="btnMenu">Menú</button>
    <nav id="navMenu">
      <a href="dashboard.php">Dashboard</a> |
      <a href="aplicaciones.php">Aplicaciones</a> |
      <a href="reportes.php">Reportes</a> |
      <a href="encuesta.php">Encuesta</a> |
      <a href="cerrar.php">Salir</a>
    </nav>
  </header>

  <main>
    <section>
      <h1>Agregar aplicación</h1>
      <a href="aplicaciones.php">← Volver al listado</a>

      <div id="alertaForm">
        <?php if ($error !== ''): ?>
          <p><?= h($error) ?></p>
        <?php endif; ?>
      </div>

      <form id="formAgregarApp" method="POST" action="agregar_app.php" novalidate>
        <div>
          <label for="nombre_app">Nombre de la aplicación:</label>
          <input
            type="text"
            id="nombre_app"
            name="nombre_app"
            value="<?= h($nombreApp) ?>"
            maxlength="100"
            required
          />
        </div>

        <div>
          <label for="tipo_app">Tipo de aplicación:</label>
          <select id="tipo_app" name="tipo_app" required>
            <option value="productiva" <?= $tipoApp === 'productiva' ? 'selected' : '' ?>>Productiva</option>
            <option value="no productiva" <?= $tipoApp === 'no productiva' ? 'selected' : '' ?>>No productiva</option>
          </select>
        </div>

        <div>
          <label for="imagen_app">Ruta de imagen (opcional):</label>
          <input
            type="text"
            id="imagen_app"
            name="imagen_app"
            value="<?= h($imagenApp) ?>"
            placeholder="img/app.png"
          />
        </div>

        <button type="submit">Guardar aplicación</button>
      </form>
    </section>
  </main>

  <footer>
    <p>CRUD de Aplicaciones</p>
  </footer>
</body>
</html>
