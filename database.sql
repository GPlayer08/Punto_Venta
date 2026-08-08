-- Base de datos para el Sistema de Reservaciones (Hoteles / Restaurantes)
-- Importar en phpMyAdmin o con: mysql -u root -p < database.sql

CREATE DATABASE IF NOT EXISTS reservaciones_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE reservaciones_db;

-- ------------------------------------------------------
-- Tabla de usuarios
-- ------------------------------------------------------
CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  apellido VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  telefono VARCHAR(20) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------
-- Tipos de habitación (los 3 tipos requeridos)
-- ------------------------------------------------------
CREATE TABLE tipos_habitacion (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL,
  descripcion VARCHAR(255) DEFAULT NULL,
  precio_noche DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB;

INSERT INTO tipos_habitacion (nombre, descripcion, precio_noche) VALUES
  ('Individual', 'Habitación sencilla, ideal para una persona', 450.00),
  ('Doble',      'Habitación con dos camas o cama matrimonial', 750.00),
  ('Suite',      'Habitación amplia con sala y amenidades premium', 1450.00);

-- ------------------------------------------------------
-- Habitaciones físicas (cada una pertenece a un tipo)
-- ------------------------------------------------------
CREATE TABLE habitaciones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  numero_habitacion VARCHAR(10) NOT NULL UNIQUE,
  tipo_id INT NOT NULL,
  estado ENUM('disponible','ocupada','mantenimiento') NOT NULL DEFAULT 'disponible',
  FOREIGN KEY (tipo_id) REFERENCES tipos_habitacion(id)
) ENGINE=InnoDB;

-- Datos de ejemplo: varias habitaciones por cada tipo
INSERT INTO habitaciones (numero_habitacion, tipo_id, estado) VALUES
  ('101', 1, 'disponible'),
  ('102', 1, 'disponible'),
  ('103', 1, 'ocupada'),
  ('201', 2, 'disponible'),
  ('202', 2, 'disponible'),
  ('203', 2, 'mantenimiento'),
  ('301', 3, 'disponible'),
  ('302', 3, 'ocupada');

-- ------------------------------------------------------
-- Reservaciones hechas por los usuarios
-- ------------------------------------------------------
CREATE TABLE reservaciones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  habitacion_id INT NOT NULL,
  fecha_entrada DATE NOT NULL,
  fecha_salida DATE DEFAULT NULL,
  fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
  FOREIGN KEY (habitacion_id) REFERENCES habitaciones(id)
) ENGINE=InnoDB;
