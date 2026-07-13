<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Taller MecaVerse - Formulario de Contacto</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <div class="container">
    <header>
      <div class="logo-container">
        <span class="logo-icon">✉️</span>
        <h1>MecaVerse</h1>
      </div>
      <p>Ejercicio 3: Formulario de Contacto para Soporte y Cotizaciones</p>
    </header>

    <div class="card">
      <h2>Enviar Mensaje al Taller</h2>
      <!-- Action apunta a la carpeta app externa a public -->
      <form action="../../app/ejercicio3/insertar.php" method="POST">
        
        <div class="form-group">
          <label for="nombre">Nombre Completo:</label>
          <input type="text" id="nombre" name="nombre" placeholder="Ej. Carlos Mendoza" required maxlength="100">
        </div>

        <div class="form-group">
          <label for="correo">Correo Electrónico:</label>
          <input type="email" id="correo" name="correo" placeholder="Ej. carlos@example.com" required maxlength="100">
        </div>

        <div class="form-group">
          <label for="asunto">Asunto del Mensaje:</label>
          <input type="text" id="asunto" name="asunto" placeholder="Ej. Solicitud de Cita de Mantenimiento, Cotización de Repuestos" required maxlength="150">
        </div>

        <div class="form-group">
          <label for="mensaje">Mensaje / Detalle de la Solicitud:</label>
          <textarea id="mensaje" name="mensaje" placeholder="Escriba aquí los detalles de su consulta, modelo de vehículo, año..." required></textarea>
        </div>

        <div class="btn-group">
          <a href="../index.php" class="btn btn-secondary">← Menú Principal</a>
          <button type="submit" class="btn btn-primary">Enviar Mensaje 🚀</button>
        </div>
      </form>
    </div>
  </div>

  <footer>
    &copy; 2026 Taller MecaVerse - Panel Administrativo
  </footer>
</body>
</html>
