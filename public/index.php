<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Taller MecaVerse - Panel de Administración</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <header>
      <div class="logo-container">
        <span class="logo-icon">⚡</span>
        <h1>Taller MecaVerse</h1>
      </div>
      <p>Sistema Integral de Gestión de Inventario y Contacto</p>
    </header>

    <div class="card">
      <h2>Módulos del Sistema</h2>
      <div class="menu-grid">
        <!-- Ejercicio 1 -->
        <a href="ejercicio1/formulario.php" class="menu-item">
          <div>
            <div class="menu-icon">📥</div>
            <div class="menu-title">Registrar Repuesto</div>
            <div class="menu-desc">Formulario de registro de repuestos, lubricantes y herramientas en el inventario.</div>
          </div>
          <span style="font-size: 0.85rem; color: var(--accent-orange); font-weight: bold; margin-top: 1rem;">Ejercicio 1 →</span>
        </a>

        <!-- Ejercicio 2 -->
        <a href="ejercicio2/consulta.php" class="menu-item">
          <div>
            <div class="menu-icon">📊</div>
            <div class="menu-title">Inventario</div>
            <div class="menu-desc">Consulta el stock disponible de repuestos, alertas de stock bajo y total de registros.</div>
          </div>
          <span style="font-size: 0.85rem; color: var(--accent-orange); font-weight: bold; margin-top: 1rem;">Ejercicio 2 →</span>
        </a>

        <!-- Ejercicio 3: Formulario de Registro -->
        <a href="ejercicio3/formulario.php" class="menu-item">
          <div>
            <div class="menu-icon">✉️</div>
            <div class="menu-title">Formulario de Contacto</div>
            <div class="menu-desc">Página de cara al cliente para soporte técnico, presupuestos e incidencias.</div>
          </div>
          <span style="font-size: 0.85rem; color: var(--accent-orange); font-weight: bold; margin-top: 1rem;">Ejercicio 3 (Form) →</span>
        </a>

        <!-- Ejercicio 3: Consulta -->
        <a href="ejercicio3/consulta.php" class="menu-item">
          <div>
            <div class="menu-icon">📥</div>
            <div class="menu-title">Bandeja de Contactos</div>
            <div class="menu-desc">Consulta los mensajes de soporte, solicitudes de cita y dudas de los clientes.</div>
          </div>
          <span style="font-size: 0.85rem; color: var(--accent-orange); font-weight: bold; margin-top: 1rem;">Ejercicio 3 (Lista) →</span>
        </a>
      </div>
    </div>
  </div>

  <footer>
    &copy; 2026 Taller MecaVerse - Todos los derechos reservados. Desarrollado para "Desarrollo de Aplicaciones Web".
  </footer>
</body>
</html>
