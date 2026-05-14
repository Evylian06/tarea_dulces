create database gimnasioEvy;
use gimnasioEvy;

CREATE TABLE IF NOT EXISTS usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre_usuario VARCHAR(50) NOT NULL UNIQUE,
    correo VARCHAR(100) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'recepcion', 'usuario') DEFAULT 'admin',
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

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

CREATE TABLE IF NOT EXISTS entrenador (
    id_entrenador INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    especialidad VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    correo VARCHAR(100),
    horario VARCHAR(120),
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS plan (
    id_plan INT AUTO_INCREMENT PRIMARY KEY,
    nombre_plan VARCHAR(100) NOT NULL,
    tipo ENUM('mensual', 'trimestral', 'anual', 'personalizado', 'clase grupal') NOT NULL,
    descripcion TEXT,
    beneficios TEXT,
    precio DECIMAL(10,2) NOT NULL,
    duracion_dias INT NOT NULL,
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS membresia (
    id_membresia INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_plan INT NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    costo DECIMAL(10,2) NOT NULL,
    estado ENUM('pendiente', 'activa', 'vencida', 'cancelada') DEFAULT 'pendiente',
    observaciones TEXT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente),
    FOREIGN KEY (id_plan) REFERENCES plan(id_plan)
);

CREATE TABLE IF NOT EXISTS pago (
    id_pago INT AUTO_INCREMENT PRIMARY KEY,
    id_membresia INT NOT NULL,
    metodo_pago ENUM('efectivo', 'tarjeta', 'yape', 'plin', 'transferencia') NOT NULL,
    monto DECIMAL(10,2) NOT NULL,
    fecha_pago DATE NOT NULL,
    estado ENUM('pendiente', 'pagado', 'anulado') DEFAULT 'pagado',
    FOREIGN KEY (id_membresia) REFERENCES membresia(id_membresia)
);

CREATE TABLE IF NOT EXISTS asistencia (
    id_asistencia INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    fecha DATE NOT NULL,
    hora_entrada TIME NOT NULL,
    observacion VARCHAR(255),
    FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente)
);

CREATE TABLE IF NOT EXISTS solicitud_inscripcion (
    id_solicitud INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    dni VARCHAR(20),
    telefono VARCHAR(20),
    correo VARCHAR(100),
    id_plan INT,
    fecha_inicio DATE,
    observaciones TEXT,
    estado ENUM('pendiente', 'atendida', 'rechazada') DEFAULT 'pendiente',
    fecha_solicitud TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_plan) REFERENCES plan(id_plan)
);

INSERT INTO usuario (nombre_usuario, correo, contrasena, rol)
VALUES ('admin', 'admin@gym.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')
ON DUPLICATE KEY UPDATE nombre_usuario = nombre_usuario;

INSERT INTO entrenador (nombre, especialidad, telefono, correo, horario) VALUES
('Carlos Medina', 'Musculacion y fuerza', '999111222', 'carlos@gym.com', 'Lunes a viernes 07:00 - 13:00'),
('Lucia Torres', 'Funcional y clases grupales', '999333444', 'lucia@gym.com', 'Lunes a sabado 16:00 - 21:00')
ON DUPLICATE KEY UPDATE nombre = nombre;

INSERT INTO plan (nombre_plan, tipo, descripcion, beneficios, precio, duracion_dias) VALUES
('Plan Mensual', 'mensual', 'Acceso completo al gimnasio durante 30 dias.', 'Maquinas, cardio, duchas y seguimiento basico.', 90.00, 30),
('Plan Trimestral', 'trimestral', 'Membresia de 3 meses para entrenar con continuidad.', 'Incluye evaluacion fisica inicial y rutinas mensuales.', 240.00, 90),
('Plan Anual', 'anual', 'Acceso por 12 meses con precio preferencial.', 'Incluye evaluaciones, clases grupales y prioridad en horarios.', 850.00, 365),
('Entrenamiento Personalizado', 'personalizado', 'Sesiones con entrenador segun objetivo del cliente.', 'Rutina personalizada, control de avances y citas programadas.', 180.00, 30),
('Clases Grupales', 'clase grupal', 'Acceso a funcional, baile fitness y circuitos.', 'Horarios grupales, instructor y seguimiento de asistencia.', 70.00, 30)
ON DUPLICATE KEY UPDATE nombre_plan = nombre_plan;
