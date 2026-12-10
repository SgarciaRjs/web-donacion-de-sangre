<?php

require_once "proteger.php";
protegerPagina("administrador", true);

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    responderJson(false, "Método no permitido.", 405);
}

$idUsuario = filter_input(INPUT_POST, "id_usuario", FILTER_VALIDATE_INT);
$accion = $_POST["accion"] ?? "";
$valor = $_POST["valor"] ?? "";

if (!$idUsuario) {
    responderJson(false, "Usuario no válido.", 400);
}

if ($idUsuario === (int) $_SESSION["id_usuario"]) {
    responderJson(false, "No puedes cambiar tu propio rol ni desactivar tu cuenta.", 400);
}

$consulta = $conexion->prepare("SELECT nombre FROM usuarios WHERE id_usuario = ?");
$consulta->bind_param("i", $idUsuario);
$consulta->execute();
$usuario = $consulta->get_result()->fetch_assoc();
$consulta->close();

if (!$usuario) {
    responderJson(false, "El usuario no existe.", 404);
}

if ($accion === "rol") {

    $roles = ["donante", "organizador", "administrador"];
    if (!in_array($valor, $roles, true)) {
        responderJson(false, "Rol no válido.", 400);
    }

    $conexion->begin_transaction();
    try {
        $consulta = $conexion->prepare("UPDATE usuarios SET rol = ? WHERE id_usuario = ?");
        $consulta->bind_param("si", $valor, $idUsuario);
        $consulta->execute();

        if ($valor === "donante") {
            $consulta = $conexion->prepare("INSERT IGNORE INTO donantes (id_usuario) VALUES (?)");
            $consulta->bind_param("i", $idUsuario);
            $consulta->execute();
        }

        $conexion->commit();
    } catch (mysqli_sql_exception $error) {
        $conexion->rollback();
        responderJson(false, "No se pudo cambiar el rol.", 500);
    }

    responderJson(true, "Rol de " . $usuario["nombre"] . " cambiado a " . $valor . ".");
}

if ($accion === "estado") {

    $activo = $valor === "1" ? 1 : 0;

    $consulta = $conexion->prepare("UPDATE usuarios SET activo = ? WHERE id_usuario = ?");
    $consulta->bind_param("ii", $activo, $idUsuario);

    if (!$consulta->execute()) {
        responderJson(false, "No se pudo cambiar el estado.", 500);
    }

    responderJson(true, $usuario["nombre"] . ($activo ? " fue activado." : " fue desactivado."));
}

responderJson(false, "Acción no válida.", 400);

?>
