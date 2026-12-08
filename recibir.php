<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Confirmación de Datos | Hatsune Miku 01</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="bg-stage" aria-hidden="true"></div>
  <div class="bg-grid" aria-hidden="true"></div>
  <div class="floating-notes" aria-hidden="true">
    <span class="note">♪</span>
    <span class="note">♫</span>
    <span class="note">♬</span>
    <span class="note">♩</span>
  </div>

  <main class="confirm-card">
    <div class="vocaloid-header" style="margin-bottom: 1.25rem;">
      <span class="badge-01">CV01 // RECEPTOR</span>
      <div class="equalizer" aria-hidden="true">
        <span></span><span></span><span></span><span></span><span></span>
      </div>
    </div>

    <?php
      $datosRecibidos = false;
      $error = '';
      $registro = null;

      if ($_SERVER['REQUEST_METHOD'] === 'POST') {
          $nombre = trim($_POST['nombre'] ?? '');
          $correo = trim($_POST['correo'] ?? '');
          $cancion = trim($_POST['cancion'] ?? 'No especificada');
          $mensaje = trim($_POST['mensaje'] ?? '');

          if ($nombre === '' || $correo === '' || $mensaje === '') {
              $error = 'Por favor, completa todos los campos obligatorios del formulario.';
          } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
              $error = 'El correo electrónico ingresado no tiene un formato válido.';
          } else {
              $registro = [
                  'nombre' => $nombre,
                  'correo' => $correo,
                  'cancion' => $cancion !== '' ? $cancion : 'No especificada',
                  'mensaje' => $mensaje,
                  'fecha' => date('Y-m-d H:i:s')
              ];

              $archivo = __DIR__ . DIRECTORY_SEPARATOR . 'datos_guardados.json';
              $registros = [];

              if (file_exists($archivo)) {
                  $contenido = file_get_contents($archivo);
                  $decodificado = json_decode((string) $contenido, true);
                  if (is_array($decodificado)) {
                      $registros = $decodificado;
                  }
              }

              $registros[] = $registro;
              $guardado = file_put_contents(
                  $archivo,
                  json_encode($registros, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
                  LOCK_EX
              );

              if ($guardado !== false) {
                  $datosRecibidos = true;
              } else {
                  $error = 'No se pudieron guardar los datos en el servidor.';
              }
          }
      }
    ?>

    <div class="confirm-hero">
      <div class="confirm-avatar">
        <img src="assets/miku-hero.jpg" alt="Avatar de Hatsune Miku">
      </div>

      <?php if ($datosRecibidos && $registro !== null): ?>
        <div class="success-banner" role="status">
          <h1>Los datos has sido recibido y guardados</h1>
        </div>
      <?php elseif ($error !== ''): ?>
        <div class="warning-banner" role="alert">
          <h1><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></h1>
        </div>
      <?php else: ?>
        <div class="warning-banner" role="alert">
          <h1>No se han enviado datos todavía</h1>
        </div>
      <?php endif; ?>
    </div>

    <?php if ($datosRecibidos && $registro !== null): ?>
      <section class="data-summary" aria-label="Resumen de datos guardados">
        <div class="data-summary-title">
          <span>Resumen del envío</span>
          <span><?php echo htmlspecialchars($registro['fecha'], ENT_QUOTES, 'UTF-8'); ?></span>
        </div>

        <div class="data-list">
          <div class="data-item">
            <span class="data-label">Nombre</span>
            <span class="data-value"><?php echo htmlspecialchars($registro['nombre'], ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
          <div class="data-item">
            <span class="data-label">Correo electrónico</span>
            <span class="data-value"><?php echo htmlspecialchars($registro['correo'], ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
          <div class="data-item">
            <span class="data-label">Canción favorita</span>
            <span class="data-value"><?php echo htmlspecialchars($registro['cancion'], ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
          <div class="data-item">
            <span class="data-label">Mensaje</span>
            <span class="data-value"><?php echo htmlspecialchars($registro['mensaje'], ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <div class="actions-row">
      <a href="index.html" class="btn-miku">
        <span aria-hidden="true">←</span>
        <span>Volver al formulario</span>
      </a>
    </div>
  </main>

  <footer class="page-footer">
    Hatsune Miku Theme · CV01 · Datos almacenados en datos_guardados.json
  </footer>
</body>
</html>
