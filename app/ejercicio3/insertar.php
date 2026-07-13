<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Taller MecaVerse - Mensaje Enviado</title>
  <link class="stylesheet" rel="stylesheet" href="../../public/style.css">
</head>
<body>
  <div class="container">
    <header>
      <div class="logo-container">
        <span class="logo-icon">⚡</span>
        <h1>MecaVerse</h1>
      </div>
      <p>Procesamiento de Formulario de Contacto</p>
    </header>

    <div class="card">
      <?php
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
          // Importar la conexión desde la carpeta config
          require_once '../../config/conexion_ej3.php';

          // Recuperar y sanitizar los datos
          $nombre = trim($_POST['nombre']);
          $correo = trim($_POST['correo']);
          $asunto = trim($_POST['asunto']);
          $mensaje = trim($_POST['mensaje']);

          // Validar campos vacíos y formato de correo
          if (empty($nombre) || empty($correo) || empty($asunto) || empty($mensaje)) {
              echo '
              <div class="alert-box alert-box-error">
                <div class="alert-icon">❌</div>
                <div class="alert-title">Datos Incompletos</div>
                <div class="alert-msg">Por favor, rellene todos los campos obligatorios del formulario.</div>
              </div>';
          } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
              echo '
              <div class="alert-box alert-box-error">
                <div class="alert-icon">⚠️</div>
                <div class="alert-title">Correo Inválido</div>
                <div class="alert-msg">La dirección de correo electrónico no tiene un formato válido.</div>
              </div>';
          } else {
              // Preparar la consulta SQL (fecha_registro se crea automáticamente con CURRENT_TIMESTAMP)
              $sql = "INSERT INTO mensajes_contacto (nombre, correo, asunto, mensaje) VALUES (?, ?, ?, ?)";
              $stmt = $conn->prepare($sql);

              if ($stmt) {
                  $stmt->bind_param("ssss", $nombre, $correo, $asunto, $mensaje);

                  if ($stmt->execute()) {
                      echo '
                      <div class="alert-box alert-box-success">
                        <div class="alert-icon">🚀</div>
                        <div class="alert-title">¡Mensaje Enviado Con Éxito!</div>
                        <div class="alert-msg">Gracias <strong>' . htmlspecialchars($nombre) . '</strong>, tu mensaje con asunto "<em>' . htmlspecialchars($asunto) . '</em>" ha sido registrado. Nos pondremos en contacto contigo pronto.</div>
                      </div>';
                  } else {
                      echo '
                      <div class="alert-box alert-box-error">
                        <div class="alert-icon">❌</div>
                        <div class="alert-title">Error de Base de Datos</div>
                        <div class="alert-msg">Ocurrió un error al registrar el mensaje: ' . $conn->error . '</div>
                      </div>';
                  }
                  $stmt->close();
              } else {
                  echo '
                  <div class="alert-box alert-box-error">
                    <div class="alert-icon">❌</div>
                    <div class="alert-title">Error de Consulta</div>
                    <div class="alert-msg">No se pudo preparar la consulta en el servidor.</div>
                  </div>';
              }
          }
          $conn->close();
      } else {
          echo '
          <div class="alert-box alert-box-error">
            <div class="alert-icon">🚫</div>
            <div class="alert-title">Acceso Denegado</div>
            <div class="alert-msg">No se puede acceder directamente a este archivo. Debe enviar el formulario.</div>
          </div>';
      }
      ?>

      <div class="btn-group">
        <a href="../../public/ejercicio3/formulario.php" class="btn btn-secondary">Enviar Otro Mensaje</a>
        <a href="../../public/ejercicio3/consulta.php" class="btn btn-primary">Ver Bandeja de Mensajes 📥</a>
      </div>
    </div>
  </div>

  <footer>
    &copy; 2026 Taller MecaVerse - Panel Administrativo
  </footer>
</body>
</html>
