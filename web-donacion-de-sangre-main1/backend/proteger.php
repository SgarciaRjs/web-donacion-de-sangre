<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/conexion.php";

date_default_timezone_set("America/Costa_Rica");

function protegerPagina($rolesPermitidos, $respuestaJson = false) {

    global $conexion;

    $roles = (array) $rolesPermitidos;

    $acceso = basename(dirname($_SERVER["SCRIPT_FILENAME"])) === "backend"
        ? "../acceso.html"
        : "acceso.html";

    if (!isset($_SESSION["id_usuario"])) {
        negarAcceso($respuestaJson, 401, "Tu sesión expiró. Vuelve a iniciar sesión.", $acceso);
    }

    $consulta = $conexion->prepare(
        "SELECT nombre, rol, activo FROM usuarios WHERE id_usuario = ?"
    );
    $consulta->bind_param("i", $_SESSION["id_usuario"]);
    $consulta->execute();
    $usuario = $consulta->get_result()->fetch_assoc();
    $consulta->close();

    if (!$usuario || !$usuario["activo"]) {
        $_SESSION = [];
        session_destroy();
        negarAcceso($respuestaJson, 401, "Tu cuenta no está activa.", $acceso . "?error=inactivo");
    }

    $_SESSION["nombre"] = $usuario["nombre"];
    $_SESSION["rol"] = $usuario["rol"];

    if (!in_array($usuario["rol"], $roles, true)) {
        negarAcceso($respuestaJson, 403, "No tienes permisos para acceder a esta página.", null);
    }
}

function negarAcceso($respuestaJson, $codigo, $mensaje, $redirigirA) {

    if ($respuestaJson) {
        responderJson(false, $mensaje, $codigo);
    }

    if ($redirigirA !== null) {
        header("Location: " . $redirigirA);
        exit();
    }

    http_response_code($codigo);
    die($mensaje);
}

function responderJson($ok, $mensaje, $codigo = 200, $datos = []) {
    http_response_code($codigo);
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode(array_merge(["ok" => $ok, "mensaje" => $mensaje], $datos), JSON_UNESCAPED_UNICODE);
    exit();
}

function e($texto) {
    return htmlspecialchars((string) $texto, ENT_QUOTES, "UTF-8");
}

?>
