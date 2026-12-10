<?php

require_once "proteger.php";
protegerPagina("donante");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    die("Método no permitido.");
}

function volver($tipo, $mensaje) {
    header("Location: ../agendar-cita.php?" . http_build_query([$tipo => $mensaje]));
    exit();
}

$idCampana = filter_input(INPUT_POST, "id_campana", FILTER_VALIDATE_INT);
$horaCita = $_POST["hora_cita"] ?? "";

if (!$idCampana || !preg_match('/^\d{2}:\d{2}$/', $horaCita)) {
    volver("error", "Selecciona una campaña y una hora.");
}

$consulta = $conexion->prepare(
    "SELECT nombre, hora_inicio, hora_fin FROM campanas
     WHERE id_campana = ? AND estado = 'activa' AND fecha >= CURDATE()"
);
$consulta->bind_param("i", $idCampana);
$consulta->execute();
$campana = $consulta->get_result()->fetch_assoc();
$consulta->close();

if (!$campana) {
    volver("error", "La campaña no está disponible para inscripciones.");
}

$hora = $horaCita . ":00";
if ($hora < $campana["hora_inicio"] || $hora >= $campana["hora_fin"]) {
    volver("error", "La hora debe estar dentro del horario de la campaña.");
}

$consulta = $conexion->prepare("SELECT id_donante FROM donantes WHERE id_usuario = ?");
$consulta->bind_param("i", $_SESSION["id_usuario"]);
$consulta->execute();
$donante = $consulta->get_result()->fetch_assoc();
$consulta->close();

if (!$donante) {
    volver("error", "Tu cuenta no tiene perfil de donante.");
}

try {
    $consulta = $conexion->prepare(
        "INSERT INTO asistencias (id_donante, id_campana, hora_cita) VALUES (?, ?, ?)"
    );
    $consulta->bind_param("iis", $donante["id_donante"], $idCampana, $hora);
    $consulta->execute();
} catch (mysqli_sql_exception $error) {
    if ($error->getCode() == 1062) {
        volver("error", "Ya tienes una cita en esta campaña.");
    }
    volver("error", "No se pudo registrar la cita.");
}

volver("ok", "Cita registrada en " . $campana["nombre"] . " a las " . $horaCita . ".");

?>
