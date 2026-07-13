<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Taller MecaVerse - Registrar Repuesto</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <div class="container">
    <header>
      <div class="logo-container">
        <span class="logo-icon">🔧</span>
        <h1>MecaVerse</h1>
      </div>
      <p>Ejercicio 1: Registro de Productos (Repuestos y Herramientas)</p>
    </header>

    <div class="card">
      <h2>Ingresar Nuevo Repuesto/Herramienta</h2>
      <!-- Action apunta a la carpeta app externa a public -->
      <form action="../../app/ejercicio1/insertar.php" method="POST">
        
        <div class="form-group">
          <label for="codigo">Código del Producto / Repuesto:</label>
          <input type="text" id="codigo" name="codigo" placeholder="Ej. REP-104, HER-302" required maxlength="50">
        </div>

        <div class="form-group">
          <label for="nombre">Nombre del Artículo:</label>
          <input type="text" id="nombre" name="nombre" placeholder="Ej. Pastillas de freno, Filtro de Aire" required maxlength="100">
        </div>

        <div class="form-group">
          <label for="categoria">Categoría:</label>
          <select id="categoria" name="categoria" required>
            <option value="" disabled selected>Seleccione una categoría...</option>
            <option value="Repuestos">Repuestos</option>
            <option value="Lubricantes">Lubricantes</option>
            <option value="Herramientas">Herramientas</option>
            <option value="Accesorios">Accesorios</option>
          </select>
        </div>

        <div class="form-group">
          <label for="precio">Precio Unitario ($):</label>
          <input type="number" id="precio" name="precio" placeholder="Ej. 14.50" step="0.01" min="0" required>
        </div>

        <div class="form-group">
          <label for="stock">Cantidad en Stock (Inventario Inicial):</label>
          <input type="number" id="stock" name="stock" placeholder="Ej. 10" step="1" min="0" required>
        </div>

        <div class="btn-group">
          <a href="../index.php" class="btn btn-secondary">← Menú Principal</a>
          <button type="submit" class="btn btn-primary">Guardar Repuesto 💾</button>
        </div>
      </form>
    </div>
  </div>

  <footer>
    &copy; 2026 Taller MecaVerse - Panel Administrativo
  </footer>
</body>
</html>
