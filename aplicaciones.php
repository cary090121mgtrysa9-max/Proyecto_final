// holaaa
<?php
session_start();
require_once("conexion.php");

if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] != "admin") {
    header("Location: index.php");
    exit();
}


$mensaje = $_SESSION['mensaje_exito'] ?? '';
$error   = $_SESSION['mensaje_error'] ?? '';
unset($_SESSION['mensaje_exito'], $_SESSION['mensaje_error']);

$apps = [];
$sql = "SELECT id_app, nombre_app, tipo_app, imagen_app FROM aplicaciones ORDER BY id_app DESC";

if (isset($conexion) && $conexion instanceof mysqli) {
    $stmt = $conexion->prepare($sql);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $apps[] = $row;
    }
    $stmt->close();
} elseif (isset($pdo) && $pdo instanceof PDO) {
    $stmt = $pdo->query($sql);
    $apps = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function h(string $txt): string {
    return htmlspecialchars($txt, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="style.css">
  <title>Aplicaciones</title>
</head>
<body>
  <header>
    <button type="button" id="btnMenu">Menú</button>
    <nav id="navMenu">
      <a href="dashboard.php">Dashboard</a> |
      <a href="aplicaciones.php" aria-current="page">Aplicaciones</a> |
      <a href="reportes.php">Reportes</a> |
      <a href="encuesta.php">Encuesta</a> |
      <a href="cerrar.php">Salir</a>
    </nav>
  </header>

  <main>
    <section>
      <h1>CRUD de Aplicaciones</h1>
      <a href="agregar_app.php">+ Agregar aplicación</a>

      <div id="alertas">
        <?php if ($mensaje !== ''): ?><p><?= h($mensaje) ?></p><?php endif; ?>
        <?php if ($error !== ''): ?><p><?= h($error) ?></p><?php endif; ?>
      </div>

      <div>
        <label for="filtroTipo">Filtrar:</label>
        <select id="filtroTipo">
          <option value="todas">Todas</option>
          <option value="productiva">Productivas</option>
          <option value="no productiva">No productivas</option>
        </select>
      </div>
    </section>

    <section>
      <h2>Galería</h2>
      <div id="galeria">
        <?php foreach ($apps as $app):
          $tipo = strtolower(trim($app['tipo_app'] ?? ''));
          $img  = !empty($app['imagen_app']) ? $app['imagen_app'] : 'img/default.png';
        ?>
          <article
            class="item-app tarjeta-app"
            data-tipo="<?= h($tipo) ?>"
            data-nombre="<?= h($app['nombre_app']) ?>"
            data-imagen="<?= h($img) ?>"
          >
            <img src="<?= h($img) ?>" alt="<?= h($app['nombre_app']) ?>" class="ver-foto" width="120" />
            <h3><?= h($app['nombre_app']) ?></h3>
            <p><?= h($app['tipo_app']) ?></p>
            <a href="editar_app.php?id=<?= (int)$app['id_app'] ?>">Editar</a>
            <button type="button" class="btn-borrar" data-id="<?= (int)$app['id_app'] ?>" data-nombre="<?= h($app['nombre_app']) ?>">Eliminar</button>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section>
      <h2>Tabla</h2>
      <table border="1">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Tipo</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($apps as $app):
            $tipo = strtolower(trim($app['tipo_app'] ?? ''));
          ?>
            <tr class="item-app" data-tipo="<?= h($tipo) ?>">
              <td><?= (int)$app['id_app'] ?></td>
              <td><?= h($app['nombre_app']) ?></td>
              <td><?= h($app['tipo_app']) ?></td>
              <td>
                <a href="editar_app.php?id=<?= (int)$app['id_app'] ?>">Editar</a>
                <button type="button" class="btn-borrar" data-id="<?= (int)$app['id_app'] ?>" data-nombre="<?= h($app['nombre_app']) ?>">Eliminar</button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </section>
  </main>

  <div id="modalFoto" hidden>
    <button type="button" id="cerrarFoto">Cerrar (Esc)</button>
    <h3 id="fotoTitulo"></h3>
    <img id="fotoImg" src="" alt="" width="240" />
    <div>
      <button type="button" id="btnPrev">Anterior</button>
      <span id="fotoNum"></span>
      <button type="button" id="btnNext">Siguiente</button>
    </div>
  </div>

  <div id="modalBorrar" hidden>
    <h3>Confirmar eliminación</h3>
    <p id="textoBorrar"></p>
    <form method="POST" action="eliminar_app.php">
      <input type="hidden" name="id_app" id="idBorrar" />
      <button type="submit">Sí, eliminar</button>
      <button type="button" id="cancelarBorrar">Cancelar</button>
    </form>
  </div>

  <footer>
    <p>CRUD de Aplicaciones</p>
  </footer>
  <script>
    // Menú
    document.getElementById('btnMenu').addEventListener('click', () => {
      const nav = document.getElementById('navMenu');
      nav.hidden = !nav.hidden;
    });

    // Filtro sin recargar
    const filtroTipo = document.getElementById('filtroTipo');
    const alertas = document.getElementById('alertas');

    function tarjetasVisibles() {
      return Array.from(document.querySelectorAll('#galeria .tarjeta-app:not([hidden])'));
    }

    filtroTipo.addEventListener('change', () => {
      const val = filtroTipo.value;
      document.querySelectorAll('.item-app').forEach((el) => {
        const coincide = val === 'todas' || el.dataset.tipo === val;
        el.hidden = !coincide;
      });
      alertas.innerHTML = tarjetasVisibles().length === 0
        ? `<p>No hay apps en "${val}".</p>`
        : '';
    });

    const modalFoto = document.getElementById('modalFoto');
    const fotoTitulo = document.getElementById('fotoTitulo');
    const fotoImg = document.getElementById('fotoImg');
    const fotoNum = document.getElementById('fotoNum');
    let idxActual = 0;

    function mostrarFoto(i) {
      const lista = tarjetasVisibles();
      if (!lista.length) return;
      idxActual = ((i % lista.length) + lista.length) % lista.length;
      const card = lista[idxActual];
      fotoTitulo.textContent = card.dataset.nombre;
      fotoImg.src = card.dataset.imagen;
      fotoNum.textContent = ` ${idxActual + 1} / ${lista.length} `;
    }

    document.querySelectorAll('.ver-foto').forEach((img) => {
      img.addEventListener('click', (e) => {
        const lista = tarjetasVisibles();
        const card = e.target.closest('.tarjeta-app');
        idxActual = Math.max(0, lista.indexOf(card));
        mostrarFoto(idxActual);
        modalFoto.hidden = false;
      });
    });

    document.getElementById('btnPrev').addEventListener('click', () => mostrarFoto(idxActual - 1));
    document.getElementById('btnNext').addEventListener('click', () => mostrarFoto(idxActual + 1));
    document.getElementById('cerrarFoto').addEventListener('click', () => { modalFoto.hidden = true; });

    // Confirmar para eliminar
    const modalBorrar = document.getElementById('modalBorrar');
    document.querySelectorAll('.btn-borrar').forEach((btn) => {
      btn.addEventListener('click', () => {
        document.getElementById('idBorrar').value = btn.dataset.id;
        document.getElementById('textoBorrar').textContent = `¿Eliminar "${btn.dataset.nombre}"?`;
        modalBorrar.hidden = false;
      });
    });
    document.getElementById('cancelarBorrar').addEventListener('click', () => { modalBorrar.hidden = true; });

    // Cerrar con Escape
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        modalFoto.hidden = true;
        modalBorrar.hidden = true;
      }
    });
  </script>
</body>
</html>