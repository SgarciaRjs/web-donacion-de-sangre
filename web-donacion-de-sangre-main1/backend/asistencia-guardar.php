<?php

require_once "proteger.php";
protegerPagina(["organizador", "administrador"], true);

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    responderJson(false, "Método no permitido.", 405);
}

$idCampana = filter_input(INPUT_POST, "id_campana", FILTER_VALIDATE_INT);
$estados = $_POST["estado"] ?? [];

if (!$idCampana || !is_array($estados) || count($estados) === 0) {
    responderJson(false, "No hay asistencia para guardar.", 400);
}

if ($_SESSION["rol"] === "administrador") {
    $consulta = $conexion->prepare("SELECT id_campana FROM campanas WHERE id_campana = ?");
    $consulta->bind_param("i", $idCampana);
} else {
    $consulta = $conexion->prepare(
        "SELECT id_campana FROM campanas WHERE id_campana = ? AND id_organizador = ?"
    );
    $consulta->bind_param("ii", $idCampana, $_SESSION["id_usuario"]);
}
$consulta->execute();
if ($consulta->get_result()->num_rows === 0) {
    responderJson(false, "Campaña no encontrada o sin permisos.", 403);
}
$consulta->close();

$permitidos = ["asistio", "no", "pend"];

$actualizar = $conexion->prepare(
    "UPDATE asistencias SET estado = ? WHERE id_asistencia = ? AND id_campana = ?"
);

$conexion->begin_transaction();
try {
    foreach ($estados as $idAsistencia => $estado) {
        if (!ctype_digit((string) $idAsistencia) || !in_array($estado, $permitidos, true)) {
            throw new InvalidArgumentException("Datos de asistencia no válidos.");
        }
        $id = (int) $idAsistencia;
        $actualizar->bind_param("sii", $estado, $id, $idCampana);
        $actualizar->execute();
    }
    $conexion->commit();
} catch (Throwable $error) {
    $conexion->rollback();
    responderJson(false, $error instanceof InvalidArgumentException
        ? $error->getMessage()
        : "No se pudo guardar la asistencia.", 400);
}

$resumen = array_count_values(array_values($estados));

responderJson(true, sprintf(
    "Asistencia guardada: %d asistieron, %d no asistieron, %d pendientes.",
    $resumen["asistio"] ?? 0,
    $resumen["no"] ?? 0,
    $resumen["pend"] ?? 0
));

?>
