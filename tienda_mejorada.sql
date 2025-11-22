CREATE DATABASE IF NOT EXISTS tienda_mejorada;
USE tienda_mejorada;

-- Tabla usuarios (se migrará a password_hash cuando el usuario cambie la pass)
CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(50) UNIQUE,
  password VARCHAR(255) NOT NULL
);

-- Insert admin with MD5 hash (legacy) - password: admin123
INSERT INTO usuarios (usuario, password) VALUES ('admin', MD5('admin123'))
ON DUPLICATE KEY UPDATE usuario=usuario;

-- Tabla operaciones (compras y ventas)
CREATE TABLE IF NOT EXISTS operaciones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  entidad VARCHAR(50),
  monto DECIMAL(10,2),
  impuesto DECIMAL(10,2),
  fecha DATE,
  tipo VARCHAR(20)
);

-- Tabla entidades (para clientes/proveedores)
CREATE TABLE IF NOT EXISTS entidades (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100),
  tipo VARCHAR(20) -- 'PROVEEDOR' o 'CLIENTE'
);

-- Datos operaciones (12 registros)
INSERT INTO operaciones (entidad, monto, impuesto, fecha, tipo) VALUES
('Proveedor1', 350.00, 63.00, '2025-11-01', 'COMPRA'),
('Proveedor2', 900.00, 162.00, '2025-11-02', 'COMPRA'),
('Cliente1', 120.00, 21.60, '2025-11-02', 'VENTA'),
('Cliente2', 850.00, 153.00, '2025-11-03', 'VENTA'),
('Cliente3', 40.00, 7.20, '2025-11-03', 'VENTA'),
('Proveedor1', 700.00, 126.00, '2025-11-04', 'COMPRA'),
('Proveedor3', 65.00, 11.70, '2025-11-05', 'COMPRA'),
('Cliente2', 600.00, 108.00, '2025-11-06', 'VENTA'),
('Cliente1', 95.00, 17.10, '2025-11-06', 'VENTA'),
('Proveedor2', 1500.00, 270.00, '2025-11-07', 'COMPRA'),
('Cliente3', 180.00, 32.40, '2025-11-08', 'VENTA'),
('Proveedor3', 350.00, 63.00, '2025-11-08', 'COMPRA');

-- Seed entidades from known names
INSERT INTO entidades (nombre, tipo) VALUES
('Proveedor1', 'PROVEEDOR'),
('Proveedor2', 'PROVEEDOR'),
('Proveedor3', 'PROVEEDOR'),
('Cliente1', 'CLIENTE'),
('Cliente2', 'CLIENTE'),
('Cliente3', 'CLIENTE')
ON DUPLICATE KEY UPDATE nombre=nombre;
