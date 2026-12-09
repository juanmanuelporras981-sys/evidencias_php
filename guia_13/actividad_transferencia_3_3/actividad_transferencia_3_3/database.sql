-- ==========================================================
-- Guía 13 - Sección 3.3: Actividad de Transferencia del Conocimiento
-- Reto Práctico: Módulo de Consulta Multirregistro (Listado de Productos)
-- ==========================================================

CREATE DATABASE IF NOT EXISTS `cursophp_adso` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `cursophp_adso`;

CREATE TABLE IF NOT EXISTS `productos` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `codigo` VARCHAR(30) NOT NULL UNIQUE,
    `nombre` VARCHAR(100) NOT NULL,
    `categoria` VARCHAR(60) NOT NULL,
    `precio` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    `stock` INT NOT NULL DEFAULT 0,
    `fecha_registro` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `productos` (`codigo`, `nombre`, `categoria`, `precio`, `stock`) VALUES
('PROD-001', 'Teclado Mecánico RGB', 'Periféricos', 185000.00, 15),
('PROD-002', 'Monitor IPS 24 Pulgadas', 'Pantallas', 640000.00, 8),
('PROD-003', 'Mouse Inalámbrico Ergonómico', 'Periféricos', 75000.00, 25),
('PROD-004', 'Disco SSD NVMe 1TB', 'Almacenamiento', 320000.00, 12);
