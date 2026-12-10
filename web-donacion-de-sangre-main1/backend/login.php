<?php

session_start();

require_once "conexion.php";

// Verificar que el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acceso no permitido.");
}

// Recibir los datos
$correo = trim($_POST["correo"] ?? "");
$contrasena = $_POST["contrasena"] ?? "";

// Validar campos
if (empty($correo) || empty($contrasena)) {
    die("Completa todos los campos.");
}

// Buscar usuario por correo
$sql = "SELECT id_usuario, nombre, correo, contrasena, rol, activo
        FROM usuarios
        WHERE correo = ?";

$consulta = $conexion->prepare($sql);
$consulta->bind_param("s", $correo);
$consulta->execute();

$resultado = $consulta->get_result();

// Comprobar si existe el usuario
if ($resultado->num_rows === 1) {

    $usuario = $resultado->fetch_assoc();

    // Verificar contraseña
    if (password_verify($contrasena, $usuario["contrasena"])) {

        if (!$usuario["activo"]) {
            die("Tu cuenta está desactivada. Comunícate con un administrador.");
        }

        // Guardar datos en la sesión
        session_regenerate_id(true);

        $_SESSION["id_usuario"] = $usuario["id_usuario"];
        $_SESSION["nombre"] = $usuario["nombre"];
        $_SESSION["correo"] = $usuario["correo"];
        $_SESSION["rol"] = $usuario["rol"];

        // Redirigir según el rol
        switch ($usuario["rol"]) {

            case "administrador":
                header("Location: ../admin.php");
                break;

            case "organizador":
                header("Location: ../organizador.php");
                break;

            case "donante":
              header("Location: ../donante.php");
                break;

            default:
                die("Rol de usuario no válido.");
        }

        exit();

    } else {
        die("Correo o contraseña incorrectos.");
    }

} else {
    die("Correo o contraseña incorrectos.");
}

$consulta->close();
$conexion->close();

?>
