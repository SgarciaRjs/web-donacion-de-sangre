<?php

require_once "conexion.php";

// Verificar que el formulario se haya enviado
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acceso no permitido.");
}

// Recibir los datos del formulario
$nombre = trim($_POST["nombre"] ?? "");
$identificacion = trim($_POST["identificacion"] ?? "");
$fechaNacimiento = $_POST["fechaNacimiento"] ?? "";
$telefono = trim($_POST["telefono"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$contrasena = $_POST["contrasena"] ?? "";
$confirmar = $_POST["confirmarContrasena"] ?? "";

// Validar campos
if (
    empty($nombre) ||
    empty($identificacion) ||
    empty($fechaNacimiento) ||
    empty($telefono) ||
    empty($correo) ||
    empty($contrasena)
) {
    die("Todos los campos son obligatorios.");
}

// Validar correo
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    die("El correo electrónico no es válido.");
}

// Validar contraseñas
if ($contrasena !== $confirmar) {
    die("Las contraseñas no coinciden.");
}

if (strlen($contrasena) < 8) {
    die("La contraseña debe tener al menos 8 caracteres.");
}

// Proteger la contraseña
$claveEncriptada = password_hash($contrasena, PASSWORD_DEFAULT);

// Guardar usuario y donante
try {

    $conexion->begin_transaction();

    // Insertar usuario
    $sql = "INSERT INTO usuarios
            (nombre, identificacion, fecha_nacimiento, telefono, correo, contrasena)
            VALUES (?, ?, ?, ?, ?, ?)";

    $consulta = $conexion->prepare($sql);

    $consulta->bind_param(
        "ssssss",
        $nombre,
        $identificacion,
        $fechaNacimiento,
        $telefono,
        $correo,
        $claveEncriptada
    );

    $consulta->execute();

    // Obtener el ID del usuario creado
    $idUsuario = $conexion->insert_id;

    // Registrar también como donante
    $sqlDonante = "INSERT INTO donantes (id_usuario) VALUES (?)";

    $consultaDonante = $conexion->prepare($sqlDonante);

    $consultaDonante->bind_param("i", $idUsuario);

    $consultaDonante->execute();

    // Confirmar ambas operaciones
    $conexion->commit();

    header("Location: ../acceso.html?registro=exitoso");
    exit;

} catch (mysqli_sql_exception $error) {

    $conexion->rollback();

    if ($error->getCode() == 1062) {
        die("El correo o la identificación ya están registrados.");
    }

    die("Ocurrió un error al registrar el usuario.");

}

?>
