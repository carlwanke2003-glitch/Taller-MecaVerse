<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Taller MecaVerse - Estado de Inserción</title>
  <link rel="stylesheet" href="../../public/style.css">
</head>
<body>
  <div class="container">
    <header>
      <div class="logo-container">
        <span class="logo-icon">⚡</span>
        <h1>MecaVerse</h1>
      </div>
      <p>Procesamiento de Registro de Repuesto</p>
    </header>

    <div class="card">
      <?php
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
          // Importar la conexión desde la carpeta config
          require_once '../../config/conexion_ej1.php';

          // Recuperar y sanitizar los datos
          $codigo = trim($_POST['codigo']);
          $nombre = trim($_POST['nombre']);
          $categoria = trim($_POST['categoria']);
          $precio = floatval($_POST['precio']);
          $stock = intval($_POST['stock']);

          // Validar que no estén vacíos
          if (empty($codigo) || empty($nombre) || empty($categoria) || $precio < 0 || $stock < 0) {
              echo '
              <div class="alert-box alert-box-error">
                <div class="alert-icon">❌</div>
                <div class="alert-title">Datos Inválidos</div>
                <div class="alert-msg">Por favor, rellene todos los campos con valores válidos.</div>
              </div>';
          } else {
              // Preparar la consulta SQL para evitar Inyección SQL
              $sql = "INSERT INTO productos (codigo, nombre, categoria, precio, stock) VALUES (?, ?, ?, ?, ?)";
              $stmt = $conn->prepare($sql);

              if ($stmt) {
                  $stmt->bind_param("sssdi", $codigo, $nombre, $categoria, $precio, $stock);

                  if ($stmt->execute()) {
                      echo '
                      <div class="alert-box alert-box-success">
                        <div class="alert-icon">✅</div>
                        <div class="alert-title">¡Repuesto Registrado!</div>
                        <div class="alert-msg">El artículo <strong>' . htmlspecialchars($nombre) . ' (' . htmlspecialchars($codigo) . ')</strong> se guardó correctamente en el inventario del taller.</div>
                      </div>';
                  } else {
                      // Comprobar si el código está duplicado
                      if ($conn->errno == 1062) {
                          echo '
                          <div class="alert-box alert-box-error">
                            <div class="alert-icon">⚠️</div>
                            <div class="alert-title">Código Duplicado</div>
                            <div class="alert-msg">El código <strong>' . htmlspecialchars($codigo) . '</strong> ya está registrado para otro repuesto. Use uno diferente.</div>
                          </div>';
                      } else {
                          echo '
                          <div class="alert-box alert-box-error">
                            <div class="alert-icon">❌</div>
                            <div class="alert-title">Error de Base de Datos</div>
                            <div class="alert-msg">Ocurrió un error al registrar el repuesto: ' . $conn->error . '</div>
                          </div>';
                      }
                  }
                  $stmt->close();
              } else {
                  echo '
                  <div class="alert-box alert-box-error">
                    <div class="alert-icon">❌</div>
                    <div class="alert-title">Error de Consulta</div>
                    <div class="alert-msg">No se pudo preparar la consulta en la base de datos.</div>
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
        <a href="../../public/ejercicio1/formulario.php" class="btn btn-secondary">Registrar Otro</a>
        <a href="../../public/ejercicio2/consulta.php" class="btn btn-primary">Ver Inventario 📊</a>
      </div>
    </div>
  </div>

  <footer>
    &copy; 2026 Taller MecaVerse - Panel Administrativo
  </footer>
</body>
</html>
