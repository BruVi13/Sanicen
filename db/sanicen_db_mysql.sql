-- =============================================
-- SANICEN SGI - Base de Datos MySQL
-- Compatible con phpMyAdmin (XAMPP)
-- =============================================

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS documento_pago;
DROP TABLE IF EXISTS venta;
DROP TABLE IF EXISTS evolucion_clinica;
DROP TABLE IF EXISTS historial_clinico;
DROP TABLE IF EXISTS cita;
DROP TABLE IF EXISTS horario_medico;
DROP TABLE IF EXISTS medico;
DROP TABLE IF EXISTS paciente;
DROP TABLE IF EXISTS servicio_clinico;
DROP TABLE IF EXISTS especialidad;
DROP TABLE IF EXISTS usuario;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. SEGURIDAD Y USUARIOS
CREATE TABLE usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    rol ENUM('PACIENTE', 'MEDICO', 'ADMIN') NOT NULL,
    activo BOOLEAN DEFAULT TRUE NOT NULL
);

-- 2. MAESTROS Y CATÁLOGOS
CREATE TABLE especialidad (
    id_especialidad INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) UNIQUE NOT NULL
);

CREATE TABLE servicio_clinico (
    id_servicio INT AUTO_INCREMENT PRIMARY KEY,
    nombre_servicio VARCHAR(150) NOT NULL,
    precio_base DECIMAL(10,2) NOT NULL CHECK (precio_base >= 0)
);

-- 3. PERFILES
CREATE TABLE paciente (
    id_paciente INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT UNIQUE NOT NULL,
    dni CHAR(8) UNIQUE NOT NULL,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario)
);

CREATE TABLE medico (
    id_medico INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT UNIQUE NOT NULL,
    id_especialidad INT NOT NULL,
    cmp VARCHAR(10) UNIQUE NOT NULL,
    nombres_completos VARCHAR(150) NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario),
    FOREIGN KEY (id_especialidad) REFERENCES especialidad(id_especialidad)
);

CREATE TABLE horario_medico (
    id_horario INT AUTO_INCREMENT PRIMARY KEY,
    id_medico INT NOT NULL,
    dia_semana INT NOT NULL CHECK (dia_semana BETWEEN 1 AND 7),
    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,
    FOREIGN KEY (id_medico) REFERENCES medico(id_medico),
    CONSTRAINT chk_hora CHECK (hora_fin > hora_inicio)
);

-- 4. CORE
CREATE TABLE cita (
    id_cita INT AUTO_INCREMENT PRIMARY KEY,
    id_paciente INT NOT NULL,
    id_medico INT NOT NULL,
    id_servicio INT NOT NULL,
    fecha_programada DATE NOT NULL,
    hora_programada TIME NOT NULL,
    estado_cita VARCHAR(20) DEFAULT 'PENDIENTE' NOT NULL,
    UNIQUE (id_medico, fecha_programada, hora_programada),
    FOREIGN KEY (id_paciente) REFERENCES paciente(id_paciente),
    FOREIGN KEY (id_medico) REFERENCES medico(id_medico),
    FOREIGN KEY (id_servicio) REFERENCES servicio_clinico(id_servicio)
);

CREATE TABLE historial_clinico (
    id_historial INT AUTO_INCREMENT PRIMARY KEY,
    id_paciente INT UNIQUE NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    FOREIGN KEY (id_paciente) REFERENCES paciente(id_paciente)
);

CREATE TABLE evolucion_clinica (
    id_evolucion INT AUTO_INCREMENT PRIMARY KEY,
    id_historial INT NOT NULL,
    id_medico INT NOT NULL,
    diagnostico TEXT NOT NULL,
    observaciones TEXT,
    fecha_atencion TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    FOREIGN KEY (id_historial) REFERENCES historial_clinico(id_historial),
    FOREIGN KEY (id_medico) REFERENCES medico(id_medico)
);

-- 5. FACTURACIÓN
CREATE TABLE venta (
    id_venta INT AUTO_INCREMENT PRIMARY KEY,
    id_cita INT UNIQUE NOT NULL,
    total DECIMAL(10,2) NOT NULL CHECK (total >= 0),
    fecha_emision TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    FOREIGN KEY (id_cita) REFERENCES cita(id_cita)
);

CREATE TABLE documento_pago (
    id_documento INT AUTO_INCREMENT PRIMARY KEY,
    id_venta INT UNIQUE NOT NULL,
    tipo_documento VARCHAR(20) NOT NULL,
    serie_correlativo VARCHAR(50) UNIQUE NOT NULL,
    ruc_empresa VARCHAR(11),
    FOREIGN KEY (id_venta) REFERENCES venta(id_venta)
);

-- =============================================
-- DATOS DE PRUEBA
-- =============================================

INSERT INTO usuario (username, password_hash, rol, activo) VALUES 
('74589632', 'hash123', 'PACIENTE', true),
('71234567', 'hash123', 'PACIENTE', true),
('78541236', 'hash123', 'PACIENTE', true),
('C100200',  'hash123', 'MEDICO',   true),
('C100300',  'hash123', 'MEDICO',   true),
('admin',    'admin123', 'ADMIN',   true);

INSERT INTO especialidad (nombre) VALUES 
('Medicina General'), ('Pediatría'), ('Ginecología'), ('Cardiología'), ('Odontología');

INSERT INTO servicio_clinico (nombre_servicio, precio_base) VALUES 
('Consulta General', 50.00),
('Control Pediátrico', 70.00),
('Ecografía', 120.00),
('Electrocardiograma', 150.00),
('Curación Dental', 80.00);

INSERT INTO paciente (id_usuario, dni, nombres, apellidos) VALUES 
(1, '74589632', 'Ana Maria',  'Lopez Salas'),
(2, '71234567', 'Carlos',     'Mendoza Perez'),
(3, '78541236', 'Lucia',      'Gomez Torres');

INSERT INTO medico (id_usuario, id_especialidad, cmp, nombres_completos) VALUES 
(4, 1, 'CMP12345', 'Dr. Roberto Sanchez'),
(5, 4, 'CMP98765', 'Dra. Elena Alcantara');
