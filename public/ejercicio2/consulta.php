<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Taller MecaVerse - Inventario de Repuestos</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <div class="container">
    <header>
      <div class="logo-container">
        <span class="logo-icon">📊</span>
        <h1>MecaVerse</h1>
      </div>
      <p>Ejercicio 2: Consulta y Visualización de Inventario</p>
    </header>

    <div class="card">
      <h2>Inventario de Repuestos y Accesorios</h2>

      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>Código</th>
              <th>Nombre del Repuesto</th>
              <th>Categoría</th>
              <th>Precio Unitario</th>
              <th>Stock Actual</th>
              <th>Estado</th>
            </tr>
          </thead>
          <tbody>
            <?php
            // Importar conexión a base de datos de la carpeta config
            require_once '../../config/conexion_ej2.php';

            // Realizar consulta de productos
            $sql = "SELECT codigo, nombre, categoria, precio, stock FROM productos ORDER BY id DESC";
            $result = $conn->query($sql);

            $total_productos = 0;

            if ($result && $result->num_rows > 0) {
                $total_productos = $result->num_rows;
                
                while ($row = $result->fetch_assoc()) {
                    $codigo = htmlspecialchars($row['codigo']);
                    $nombre = htmlspecialchars($row['nombre']);
                    $categoria = htmlspecialchars($row['categoria']);
                    $precio = number_format($row['precio'], 2, '.', ',');
                    $stock = intval($row['stock']);

                    // Evaluar la alerta de stock bajo (< 5)
                    if ($stock < 5) {
                        $stock_badge = '<span class="badge badge-low-stock">⚠️ Stock bajo</span>';
                    } else {
                        $stock_badge = '<span class="badge badge-normal-stock">✅ Normal</span>';
                    }

                    echo "<tr>";
                    echo "<td><strong>{$codigo}</strong></td>";
                    echo "<td>{$nombre}</td>";
                    echo "<td>{$categoria}</td>";
                    echo "<td>\${$precio}</td>";
                    echo "<td>{$stock} unidades</td>";
                    echo "<td>{$stock_badge}</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='text-align: center; color: var(--text-muted);'>No hay repuestos registrados en el inventario.</td></tr>";
            }

            $conn->close();
            ?>
          </tbody>
        </table>
      </div>

      <!-- Fila de Resumen para el total calculado -->
      <div class="table-summary">
        <span>Total de repuestos registrados en base de datos:</span>
        <span class="number"><?php echo $total_productos; ?> artículos</span>
      </div>

      <div class="btn-group">
        <a href="../index.php" class="btn btn-secondary">← Menú Principal</a>
        <a href="../ejercicio1/formulario.php" class="btn btn-primary">Registrar Nuevo Repuesto 📥</a>
      </div>
    </div>
  </div>

  <footer>
    &copy; 2026 Taller MecaVerse - Panel Administrativo
  </footer>
</body>
</html>
