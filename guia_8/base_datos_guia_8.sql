-- ============================================================================
-- SCRIPT SQL UNIFICADO - GUIA DE APRENDIZAJE 08 (MVC Y POO EN PHP 8.X)
-- Importar este archivo en phpMyAdmin (pestana Importar) para crear ambas BD
-- ============================================================================

-- 1. BASE DE DATOS PARA EJERCICIO 2 Y TALLER DE APLICACION GUIADO
CREATE DATABASE IF NOT EXISTS sena_adso_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sena_adso_db;

CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    rol VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

INSERT IGNORE INTO usuarios (id_usuario, nombre, email, rol) VALUES
(105, 'Juan Manuel Porras', 'juan.porras@sena.edu.co', 'Aprendiz'),
(106, 'Edgar Cruz', 'ecruz@sena.edu.co', 'Instructor'),
(107, 'Coordinacion Academica Girardot', 'coordinacion@sena.edu.co', 'Administrador');

-- 2. BASE DE DATOS PARA EL RETO DE PROGRAMACION (EMPRESAS CLIENTES GIRARDOT)
CREATE DATABASE IF NOT EXISTS girardot_empresas_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE girardot_empresas_db;

CREATE TABLE IF NOT EXISTS empresas_clientes (
    id_empresa INT AUTO_INCREMENT PRIMARY KEY,
    nit VARCHAR(20) NOT NULL UNIQUE,
    razon_social VARCHAR(150) NOT NULL,
    sector_economico VARCHAR(80) NOT NULL,
    correo VARCHAR(120) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    direccion VARCHAR(150) NOT NULL,
    municipio VARCHAR(60) NOT NULL DEFAULT 'Girardot',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT IGNORE INTO empresas_clientes (nit, razon_social, sector_economico, correo, telefono, direccion, municipio) VALUES
('900123456-1', 'Hotel Resort Girardot S.A.S.', 'Turismo y Hoteleria', 'contacto@hotelgirardot.com', '3104567890', 'Calle 16 # 12-30 Centro', 'Girardot'),
('800987654-3', 'Agroindustrial del Alto Magdalena S.A.', 'Agroindustria', 'info@agromagdalena.co', '3157894561', 'Km 2 Via Tocaima', 'Girardot');
