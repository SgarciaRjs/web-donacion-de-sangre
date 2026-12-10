CREATE DATABASE IF NOT EXISTS donar_vida
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE donar_vida;


-- TABLA 1: USUARIOS

CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    identificacion VARCHAR(30) NOT NULL UNIQUE,
    fecha_nacimiento DATE NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    rol ENUM('administrador', 'organizador', 'donante')
        DEFAULT 'donante',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- TABLA 2: DONANTES

CREATE TABLE IF NOT EXISTS donantes (
    id_donante INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL UNIQUE,
    grupo_sanguineo VARCHAR(5) DEFAULT NULL,
    disponibilidad BOOLEAN DEFAULT TRUE,

    FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- TABLA 3: CAMPANAS


CREATE TABLE IF NOT EXISTS campanas (
    id_campana INT AUTO_INCREMENT PRIMARY KEY,
    id_organizador INT NOT NULL,
    nombre VARCHAR(80) NOT NULL,
    descripcion VARCHAR(400),
    lugar VARCHAR(120) NOT NULL,
    fecha DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,
    estado ENUM('borrador', 'activa', 'finalizada', 'cancelada')
        DEFAULT 'borrador',

    FOREIGN KEY (id_organizador)
        REFERENCES usuarios(id_usuario)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- TABLA 4: ASISTENCIAS

CREATE TABLE IF NOT EXISTS asistencias (
    id_asistencia INT AUTO_INCREMENT PRIMARY KEY,
    id_donante INT NOT NULL,
    id_campana INT NOT NULL,
    hora_cita TIME NOT NULL,
    estado ENUM('asistio', 'no', 'pend')
        DEFAULT 'pend',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_donante)
        REFERENCES donantes(id_donante)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    FOREIGN KEY (id_campana)
        REFERENCES campanas(id_campana)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    UNIQUE (id_donante, id_campana)
) ENGINE=InnoDB;

-- VERIFICACION DE LAS TABLAS

SHOW TABLES;
