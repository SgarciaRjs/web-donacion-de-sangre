<?php
$idUsuario = (int) $_SESSION["id_usuario"];

$consulta = $conexion->prepare(
    "SELECT c.nombre, c.lugar, c.fecha, a.hora_cita
     FROM asistencias a
     INNER JOIN donantes d ON d.id_donante = a.id_donante
     INNER JOIN campanas c ON c.id_campana = a.id_campana
     WHERE d.id_usuario = ?
       AND a.estado = 'pend'
       AND c.estado = 'activa'
       AND TIMESTAMP(c.fecha, a.hora_cita) >= NOW()
     ORDER BY c.fecha, a.hora_cita"
);
$consulta->bind_param("i", $idUsuario);
$consulta->execute();
$proximasCitas = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
$consulta->close();