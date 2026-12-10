<?php
require_once "proteger.php";
protegerPagina(["organizador", "administrador"]);

$esAdmin = $_SESSION["rol"] === "administrador" ? 1 : 0;

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    die("Método no permitido.");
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
    die("Completa todos los campos obligatorios.");
}
if (mb_strlen($nombre) < 5 || mb_strlen($nombre) > 80 || mb_strlen($lugar) > 120 || mb_strlen($descripcion) > 400) {
    die("Revisa la longitud de los campos.");
}
$estadosPermitidos = ["borrador", "activa", "finalizada", "cancelada"];
if (!in_array($estado, $estadosPermitidos, true)) {
    die("El estado seleccionado no es válido.");
}
if ($fin <= $inicio) {
    die("La hora de fin debe ser posterior a la hora de inicio.");
}
$fechaObj = DateTime::createFromFormat("Y-m-d", $fecha);
if (!$fechaObj || $fechaObj->format("Y-m-d") !== $fecha) {
    die("La fecha no es válida.");
}

if ($idCampana !== "") {
    if (!ctype_digit($idCampana)) {
        die("Identificador de campaña no válido.");
    }
    $idCampana = (int) $idCampana;

    $sql = "UPDATE campanas
            SET nombre = ?, descripcion = ?, lugar = ?, fecha = ?,
                hora_inicio = ?, hora_fin = ?, estado = ?
            WHERE id_campana = ? AND (id_organizador = ? OR ?)";
    $consulta = $conexion->prepare($sql);
    if (!$consulta) {
        die("No se pudo preparar la actualización.");
    }
    $consulta->bind_param(
        "sssssssiii",
        $nombre, $descripcion, $lugar, $fecha, $inicio, $fin, $estado,
        $idCampana, $idOrganizador, $esAdmin
    );
    if (!$consulta->execute()) {
        die("Error al actualizar la campaña.");
    }
    if ($consulta->affected_rows === 0) {
        $verifica = $conexion->prepare(
            "SELECT id_campana FROM campanas WHERE id_campana = ? AND (id_organizador = ? OR ?)"
        );
        $verifica->bind_param("iii", $idCampana, $idOrganizador, $esAdmin);
        $verifica->execute();
        if ($verifica->get_result()->num_rows === 0) {
            die("Campaña no encontrada o sin permisos.");
        }
    }
    $consulta->close();
} else {
    $sql = "INSERT INTO campanas
            (id_organizador, nombre, descripcion, lugar, fecha, hora_inicio, hora_fin, estado)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $consulta = $conexion->prepare($sql);
    if (!$consulta) {
        die("No se pudo preparar el registro de la campaña.");
    }
    $consulta->bind_param(
        "isssssss",
        $idOrganizador, $nombre, $descripcion, $lugar, $fecha, $inicio, $fin, $estado
    );
    if (!$consulta->execute()) {
        die("Error al crear la campaña.");
    }
    $consulta->close();
}

header("Location: ../organizador.php");
exit();
?>
