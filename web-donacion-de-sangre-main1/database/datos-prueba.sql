SET NAMES utf8mb4;

USE donar_vida;

INSERT IGNORE INTO usuarios
    (nombre, identificacion, fecha_nacimiento, telefono, correo, contrasena, rol, activo)
VALUES
    ('Ana Rodríguez Mora',   '1-1111-1111', '1995-03-12', '8888-0001', 'ana.rodriguez@ejemplo.com',  '$2y$10$Y..CiHBWvo26lNb5GrSsPuWPVmhQXvijTPCbsPCWfh0SZI3LYmbyO', 'donante', TRUE),
    ('Luis Fernández Solís', '1-2222-2222', '1988-07-02', '8888-0002', 'luis.fernandez@ejemplo.com', '$2y$10$Y..CiHBWvo26lNb5GrSsPuWPVmhQXvijTPCbsPCWfh0SZI3LYmbyO', 'donante', TRUE),
    ('María Jiménez Castro', '1-3333-3333', '2000-11-21', '8888-0003', 'maria.jimenez@ejemplo.com',  '$2y$10$Y..CiHBWvo26lNb5GrSsPuWPVmhQXvijTPCbsPCWfh0SZI3LYmbyO', 'donante', TRUE),
    ('Diego Chaves Núñez',   '1-4444-4444', '1993-05-30', '8888-0004', 'diego.chaves@ejemplo.com',   '$2y$10$Y..CiHBWvo26lNb5GrSsPuWPVmhQXvijTPCbsPCWfh0SZI3LYmbyO', 'donante', TRUE),
    ('Valeria Campos Rojas', '1-5555-5555', '1998-01-17', '8888-0005', 'valeria.campos@ejemplo.com', '$2y$10$Y..CiHBWvo26lNb5GrSsPuWPVmhQXvijTPCbsPCWfh0SZI3LYmbyO', 'donante', FALSE);

INSERT IGNORE INTO donantes (id_usuario, grupo_sanguineo)
SELECT id_usuario, 'O+' FROM usuarios
WHERE correo IN ('ana.rodriguez@ejemplo.com', 'luis.fernandez@ejemplo.com',
                 'maria.jimenez@ejemplo.com', 'diego.chaves@ejemplo.com',
                 'valeria.campos@ejemplo.com');

SET @org = (SELECT id_usuario FROM usuarios WHERE correo = 'organizador@donarvida.cr');

INSERT INTO campanas (id_organizador, nombre, descripcion, lugar, fecha, hora_inicio, hora_fin, estado)
SELECT @org, 'Jornada Heredia Centro', 'Jornada abierta a la comunidad.', 'Salón comunal, Heredia centro',
       DATE_ADD(CURDATE(), INTERVAL 7 DAY), '08:00', '14:00', 'activa'
WHERE NOT EXISTS (SELECT 1 FROM campanas WHERE nombre = 'Jornada Heredia Centro');

INSERT INTO campanas (id_organizador, nombre, descripcion, lugar, fecha, hora_inicio, hora_fin, estado)
SELECT @org, 'Jornada Escolar Solidaria', 'Campaña en centros educativos.', 'Liceo de Heredia',
       DATE_SUB(CURDATE(), INTERVAL 10 DAY), '08:00', '12:00', 'finalizada'
WHERE NOT EXISTS (SELECT 1 FROM campanas WHERE nombre = 'Jornada Escolar Solidaria');

INSERT INTO campanas (id_organizador, nombre, descripcion, lugar, fecha, hora_inicio, hora_fin, estado)
SELECT @org, 'Donación en Parque Central', '', 'Parque Central de Heredia',
       DATE_ADD(CURDATE(), INTERVAL 30 DAY), '09:00', '13:00', 'borrador'
WHERE NOT EXISTS (SELECT 1 FROM campanas WHERE nombre = 'Donación en Parque Central');

SET @activa     = (SELECT id_campana FROM campanas WHERE nombre = 'Jornada Heredia Centro');
SET @finalizada = (SELECT id_campana FROM campanas WHERE nombre = 'Jornada Escolar Solidaria');

INSERT IGNORE INTO asistencias (id_donante, id_campana, hora_cita, estado)
SELECT d.id_donante, @finalizada, t.hora, t.estado
FROM donantes d
JOIN usuarios u ON u.id_usuario = d.id_usuario
JOIN (
    SELECT 'ana.rodriguez@ejemplo.com'  AS correo, '08:00' AS hora, 'asistio' AS estado UNION ALL
    SELECT 'luis.fernandez@ejemplo.com',          '08:20',         'asistio' UNION ALL
    SELECT 'maria.jimenez@ejemplo.com',           '08:40',         'no'      UNION ALL
    SELECT 'diego.chaves@ejemplo.com',            '09:00',         'asistio'
) t ON t.correo = u.correo;

INSERT IGNORE INTO asistencias (id_donante, id_campana, hora_cita, estado)
SELECT d.id_donante, @activa, t.hora, 'pend'
FROM donantes d
JOIN usuarios u ON u.id_usuario = d.id_usuario
JOIN (
    SELECT 'ana.rodriguez@ejemplo.com' AS correo, '09:00' AS hora UNION ALL
    SELECT 'maria.jimenez@ejemplo.com',          '10:00'
) t ON t.correo = u.correo;
