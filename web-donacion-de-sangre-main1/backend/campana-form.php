<?php
require_once "proteger.php";
$respuestaJson = str_contains($_SERVER["HTTP_ACCEPT"] ?? "", "application/json");
protegerPagina(["organizador", "administrador"], $respuestaJson);

function errorCampana($mensaje, $codigo = 400) {
    global $respuestaJson;

    if ($respuestaJson) {
        responderJson(false, $mensaje, $codigo);
    }

    http_response_code($codigo);
    exit($mensaje);
}

$esAdmin = $_SESSION["rol"] === "administrador" ? 1 : 0;

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    errorCampana("Método no permitido.", 405);
}
}

$idOrganizador = (int) $_SESSION["id_usuario"];
$idCampana = trim($_POST["id_campana"] ?? "");
$nombre = trim($_POST["nombre"] ?? "");
$descripcion = trim($_POST["descripcion"] ?? "");
$lugar = trim($_POST["lugar"] ?? "");
$fecha = $_POST["fecha"] ?? "";
$inicio = $_POST["inicio"] ?? "";
$fin = $_POST["fin"] ?? "";
$estado = $_POST["estado"] ?? "borrador";

if ($nombre === "" || $lugar === "" || $fecha === "" || $inicio === "" || $fin === "") {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    errorCampana("Método no permitido.", 405);
}
}
if (mb_strlen($nombre) < 5 || mb_strlen($nombre) > 80 || mb_strlen($lugar) > 120 || mb_strlen($descripcion) > 400) {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    errorCampana("Método no permitido.", 405);
}
}
$estadosPermitidos = ["borrador", "activa", "finalizada", "cancelada"];
if (!in_array($estado, $estadosPermitidos, true)) {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    errorCampana("Método no permitido.", 405);
}
}
if ($fin <= $inicio) {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    errorCampana("Método no permitido.", 405);
}
}
$fechaObj = DateTime::createFromFormat("Y-m-d", $fecha);
if (!$fechaObj || $fechaObj->format("Y-m-d") !== $fecha) {
   if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    errorCampana("Método no permitido.", 405);
}
}

if ($idCampana !== "") {
    if (!ctype_digit($idCampana)) {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    errorCampana("Método no permitido.", 405);
}
    }
    $idCampana = (int) $idCampana;

    $sql = "UPDATE campanas
            SET nombre = ?, descripcion = ?, lugar = ?, fecha = ?,
                hora_inicio = ?, hora_fin = ?, estado = ?
            WHERE id_campana = ? AND (id_organizador = ? OR ?)";
    $consulta = $conexion->prepare($sql);
    if (!$consulta) {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    errorCampana("Método no permitido.", 405);
}
    }
    $consulta->bind_param(
        "sssssssiii",
        $nombre, $descripcion, $lugar, $fecha, $inicio, $fin, $estado,
        $idCampana, $idOrganizador, $esAdmin
    );
    if (!$consulta->execute()) {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    errorCampana("Método no permitido.", 405);
}
    }
    if ($consulta->affected_rows === 0) {
        $verifica = $conexion->prepare(
            "SELECT id_campana FROM campanas WHERE id_campana = ? AND (id_organizador = ? OR ?)"
        );
        $verifica->bind_param("iii", $idCampana, $idOrganizador, $esAdmin);
        $verifica->execute();
        if ($verifica->get_result()->num_rows === 0) {
            if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    errorCampana("Método no permitido.", 405);
}
        }
    }

    $idCampana = $conexion->insert_id;
    $consulta->close();
} else {
    $sql = "INSERT INTO campanas
            (id_organizador, nombre, descripcion, lugar, fecha, hora_inicio, hora_fin, estado)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $consulta = $conexion->prepare($sql);
    if (!$consulta) {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    errorCampana("Método no permitido.", 405);
}
    }
    $consulta->bind_param(
        "isssssss",
        $idOrganizador, $nombre, $descripcion, $lugar, $fecha, $inicio, $fin, $estado
    );
    if (!$consulta->execute()) {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    errorCampana("Método no permitido.", 405);
}
    }
    $consulta->close();
}

if ($respuestaJson) {
    responderJson(true, "Campaña guardada correctamente.", 200, [
        "id_campana" => $idCampana
    ]);
}
header("Location: ../organizador.php");
exit();
?>
