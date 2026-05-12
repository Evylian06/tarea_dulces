CREATE DATABASE IF NOT EXISTS dulces_artesanales;
USE dulces_artesanales;

-- Tabla de usuarios para el sistema de login
CREATE TABLE IF NOT EXISTS usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre_usuario VARCHAR(50) NOT NULL UNIQUE,
    correo VARCHAR(100) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'usuario') DEFAULT 'usuario',
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de clientes
CREATE TABLE IF NOT EXISTS cliente (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellido VARCHAR(50) NOT NULL,
    dni VARCHAR(20) NOT NULL UNIQUE,
    telefono VARCHAR(20),
    direccion TEXT,
    correo VARCHAR(100) UNIQUE,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de productos regionales
CREATE TABLE IF NOT EXISTS producto_regional (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    nombre_producto VARCHAR(100) NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    region_origen VARCHAR(50) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    descripcion TEXT,
    imagen VARCHAR(255),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de pedidos
CREATE TABLE IF NOT EXISTS pedido (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT,
    id_producto INT,
    fecha_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    cantidad INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    estado_pedido ENUM('pendiente', 'procesando', 'enviado', 'entregado', 'cancelado') DEFAULT 'pendiente',
    FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente),
    FOREIGN KEY (id_producto) REFERENCES producto_regional(id_producto)
);

-- Insertar usuario administrador por defecto
INSERT INTO usuario (nombre_usuario, correo, contrasena, rol) 
VALUES ('admin', 'admin@dulces.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')
ON DUPLICATE KEY UPDATE nombre_usuario=nombre_usuario;

-- Insertar algunos productos de ejemplo
INSERT INTO producto_regional (nombre_producto, categoria, region_origen, precio, stock, descripcion) VALUES
('Alfajor de Maicena', 'Postres', 'Buenos Aires', 150.00, 50, 'Clásico alfajor argentino relleno con dulce de leche'),
('Budín de Pan', 'Panadería', 'Córdoba', 200.00, 30, 'Tradicional budín con pasas y nueces'),
('Facturas Criollas', 'Panadería', 'Santa Fe', 120.00, 100, 'Variedad de facturas argentinas'),
('Chocotorta', 'Postres', 'Capital Federal', 250.00, 25, 'Popular postre con galletitas chocolinas y queso crema'),
('Torta Rogel', 'Postres', 'Buenos Aires', 300.00, 15, 'Torta de múltiples capas con dulce de leche y merengue')
ON DUPLICATE KEY UPDATE nombre_producto=nombre_producto;
