-- ========================================================
-- SCRIPT DE CONFIGURACIÓN DE BASE DE DATOS - TALLER MECAVERSE
-- ESTE ARCHIVO ÚNICO CREA AMBAS BASES DE DATOS Y SUS TABLAS
-- ========================================================

-- --------------------------------------------------------
-- 1. BASE DE DATOS PARA EJERCICIOS 1 Y 2 (INVENTARIO)
-- --------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `tienda_web` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `tienda_web`;

-- Crear tabla productos (repuestos y herramientas del taller)
CREATE TABLE IF NOT EXISTS `productos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `codigo` VARCHAR(50) NOT NULL UNIQUE,
  `nombre` VARCHAR(100) NOT NULL,
  `categoria` VARCHAR(50) NOT NULL,
  `precio` DECIMAL(10, 2) NOT NULL,
  `stock` INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertar registros iniciales de prueba (MecaVerse spare parts)
INSERT INTO `productos` (`codigo`, `nombre`, `categoria`, `precio`, `stock`) VALUES
('REP-101', 'Pastillas de Freno Cerámicas (Brembo)', 'Repuestos', 45.99, 12),
('REP-102', 'Aceite Sintético Castrol 5W-30 (1 Galón)', 'Lubricantes', 32.50, 4), -- Stock bajo (< 5) para probar la alerta
('HER-201', 'Juego de Llaves Allen Profesionales', 'Herramientas', 18.75, 15)
ON DUPLICATE KEY UPDATE `codigo`=`codigo`;


-- --------------------------------------------------------
-- 2. BASE DE DATOS PARA EJERCICIO 3 (CONTACTO Y SOPORTE)
-- --------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `sitio_contacto` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `sitio_contacto`;

-- Crear tabla mensajes_contacto
CREATE TABLE IF NOT EXISTS `mensajes_contacto` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(100) NOT NULL,
  `correo` VARCHAR(100) NOT NULL,
  `asunto` VARCHAR(150) NOT NULL,
  `mensaje` TEXT NOT NULL,
  `fecha_registro` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertar un mensaje inicial de prueba
INSERT INTO `mensajes_contacto` (`nombre`, `correo`, `asunto`, `mensaje`) VALUES
('Juan Pérez', 'juan.perez@email.com', 'Cotización de Mantenimiento', 'Buenas tardes, quisiera cotizar el cambio de kit de embrague para un Hyundai Accent 2018. Quedo atento a su respuesta.')
ON DUPLICATE KEY UPDATE `nombre`=`nombre`;
