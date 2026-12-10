SET NAMES utf8mb4;

USE donar_vida;

ALTER TABLE usuarios
    ADD COLUMN IF NOT EXISTS activo BOOLEAN NOT NULL DEFAULT TRUE AFTER rol;

INSERT IGNORE INTO usuarios
    (nombre, identificacion, fecha_nacimiento, telefono, correo, contrasena, rol)
VALUES
    ('Administrador General', 'ADMIN-001', '1990-01-01', '2222-0000',
     'admin@donarvida.cr',
     '$2y$10$3Jbc3Uy7jBfXnONz5dxeVe4sdtFa3CJ.hcJA16r4dEF282Fs5mvJa',
     'administrador'),
    ('Organizador de Campañas', 'ORG-001', '1990-01-01', '2222-0001',
     'organizador@donarvida.cr',
     '$2y$10$q8fqdnUOTYU31znMoUv/RujnwusYP0So0aZQYR1A9E9CstlW/t/0S',
     'organizador');
