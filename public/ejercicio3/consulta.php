<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Taller MecaVerse - Mensajes de Clientes</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <div class="container">
    <header>
      <div class="logo-container">
        <span class="logo-icon">📥</span>
        <h1>MecaVerse</h1>
      </div>
      <p>Ejercicio 3: Bandeja de Entrada de Contactos Recibidos</p>
    </header>

    <div class="card">
      <h2>Mensajes de Clientes y Solicitudes</h2>

      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Cliente</th>
              <th>Contacto</th>
              <th>Asunto</th>
              <th>Mensaje</th>
              <th>Fecha y Hora</th>
            </tr>
          </thead>
          <tbody>
            <?php
            // Importar conexión a base de datos de la carpeta config
            require_once '../../config/conexion_ej3.php';

            // Realizar consulta de mensajes ordenados por fecha más reciente
            $sql = "SELECT id, nombre, correo, asunto, mensaje, fecha_registro FROM mensajes_contacto ORDER BY id DESC";
            $result = $conn->query($sql);

            $total_mensajes = 0;

            if ($result && $result->num_rows > 0) {
                $total_mensajes = $result->num_rows;
                
                while ($row = $result->fetch_assoc()) {
                    $id = intval($row['id']);
                    $nombre = htmlspecialchars($row['nombre']);
                    $correo = htmlspecialchars($row['correo']);
                    $asunto = htmlspecialchars($row['asunto']);
                    $mensaje = nl2br(htmlspecialchars($row['mensaje']));
                    
                    // Formatear la fecha
                    $fecha = date("d/m/Y H:i:s", strtotime($row['fecha_registro']));

                    echo "<tr>";
                    echo "<td><strong>#{$id}</strong></td>";
                    echo "<td>{$nombre}</td>";
                    echo "<td><a href='mailto:{$correo}' style='color: var(--accent-orange); text-decoration: none;'>{$correo}</a></td>";
                    echo "<td>{$asunto}</td>";
                    echo "<td style='max-width: 250px; font-size: 0.9rem; line-height: 1.4; color: var(--text-primary);'>{$mensaje}</td>";
                    echo "<td style='white-space: nowrap; font-size: 0.85rem;'>{$fecha}</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='text-align: center; color: var(--text-muted);'>No se han recibido mensajes de contacto todavía.</td></tr>";
            }

            $conn->close();
            ?>
          </tbody>
        </table>
      </div>

      <!-- Resumen de mensajes recibidos -->
      <div class="table-summary">
        <span>Total de mensajes de clientes recibidos:</span>
        <span class="number"><?php echo $total_mensajes; ?> mensajes</span>
      </div>

      <div class="btn-group">
        <a href="../index.php" class="btn btn-secondary">← Menú Principal</a>
        <a href="formulario.php" class="btn btn-primary">Enviar Nuevo Mensaje ✉️</a>
      </div>
    </div>
  </div>

  <footer>
    &copy; 2026 Taller MecaVerse - Panel Administrativo
  </footer>
</body>
</html>
