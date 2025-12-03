-- schema.sql
CREATE DATABASE IF NOT EXISTS quejas_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE quejas_db;

-- Usuarios (clientes y administradores)
CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(150) NOT NULL,
  correo VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  rol TINYINT NOT NULL DEFAULT 1, -- 1 = cliente, 0 = administrador
  creado_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Categorías (opcional)
CREATE TABLE IF NOT EXISTS categorias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL
);

-- Estados de una queja
CREATE TABLE IF NOT EXISTS estados (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL
);

-- Quejas / sugerencias (reportes)
CREATE TABLE IF NOT EXISTS quejas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT, -- puede ser null si el admin crea manualmente alguna
  titulo VARCHAR(200) NOT NULL,
  descripcion TEXT NOT NULL,
  categoria_id INT DEFAULT NULL,
  estado_id INT DEFAULT 1, -- 1 Pendiente por defecto
  imagen VARCHAR(255) DEFAULT NULL,
  creado_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  actualizado_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
  FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL,
  FOREIGN KEY (estado_id) REFERENCES estados(id) ON DELETE SET NULL
);

-- Comentarios / respuestas a la queja
CREATE TABLE IF NOT EXISTS comentarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  queja_id INT NOT NULL,
  usuario_id INT DEFAULT NULL, -- quien comenta (admin o el mismo cliente)
  texto TEXT NOT NULL,
  creado_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (queja_id) REFERENCES quejas(id) ON DELETE CASCADE,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Notificaciones (registro histórico, opcional)
CREATE TABLE IF NOT EXISTS notificaciones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  queja_id INT NOT NULL,
  tipo VARCHAR(50), -- 'recibida','procesada','resuelta'
  mensaje TEXT,
  creado_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (queja_id) REFERENCES quejas(id) ON DELETE CASCADE
);

-- Datos iniciales: estados y algunas categorías
INSERT INTO estados (nombre) VALUES ('Pendiente'),('En proceso'),('Resuelto');
INSERT INTO categorias (nombre) VALUES ('Servicio'), ('Infraestructura'), ('Personal'), ('Otro');

-- Usuario administrador de ejemplo (cambia password si quieres)
INSERT INTO usuarios (nombre, correo, password_hash, rol) VALUES 
('Admin Principal', 'admin@local.test', 
  -- contraseña: admin123
  CONCAT('$2y$10$', SUBSTRING(MD5(RAND()),1,22), 'placeholder') , 0);

-- Nota: la inserción de contraseña anterior es solo marcador; reemplaza con el hash real.
