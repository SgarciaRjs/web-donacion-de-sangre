<?php
require_once __DIR__ . "/backend/proteger.php";

$esPost = $_SERVER["REQUEST_METHOD"] === "POST";
protegerPagina("donante", $esPost);

$idUsuario = (int) $_SESSION["id_usuario"];
$_SESSION["csrf_perfil"] ??= bin2hex(random_bytes(32));

if ($esPost) {
    $token = $_POST["csrf"] ?? "";

    if (!is_string($token) || !hash_equals($_SESSION["csrf_perfil"], $token)) {
        responderJson(false, "Recargá la página y volvé a intentar.", 403);
    }

    $nombre = trim(is_string($_POST["nombre"] ?? null) ? $_POST["nombre"] : "");
    $telefono = trim(is_string($_POST["telefono"] ?? null) ? $_POST["telefono"] : "");
    $correo = trim(is_string($_POST["correo"] ?? null) ? $_POST["correo"] : "");

    if (mb_strlen($nombre) < 2 || mb_strlen($nombre) > 100) {
        responderJson(false, "Ingresá un nombre de entre 2 y 100 caracteres.", 422);
    }

    if (!preg_match('/\A[0-9]{4}-?[0-9]{4}\z/', $telefono)) {
        responderJson(false, "Ingresá un teléfono de ocho dígitos, con o sin guion.", 422);
    }

    if (strlen($correo) > 100 || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        responderJson(false, "Ingresá un correo electrónico válido.", 422);
    }

    try {
        $consulta = $conexion->prepare(
            "UPDATE usuarios
             SET nombre = ?, telefono = ?, correo = ?
             WHERE id_usuario = ? AND rol = 'donante' AND activo = 1"
        );
        $consulta->bind_param("sssi", $nombre, $telefono, $correo, $idUsuario);
        $consulta->execute();
        $consulta->close();
    } catch (mysqli_sql_exception $error) {
        if ((int) $error->getCode() === 1062) {
            responderJson(false, "Ese correo ya está registrado en otra cuenta.", 409);
        }

        responderJson(false, "No se pudo guardar el perfil. Volvé a intentar.", 500);
    }

    $_SESSION["nombre"] = $nombre;

    responderJson(true, "Perfil actualizado correctamente.", 200, [
        "perfil" => [
            "nombre" => $nombre,
            "telefono" => $telefono,
            "correo" => $correo,
        ],
        "inicial" => mb_strtoupper(mb_substr($nombre, 0, 1)),
    ]);
}

$consulta = $conexion->prepare(
    "SELECT nombre, identificacion, fecha_nacimiento, telefono, correo
     FROM usuarios
     WHERE id_usuario = ?"
);
$consulta->bind_param("i", $idUsuario);
$consulta->execute();
$perfil = $consulta->get_result()->fetch_assoc();
$consulta->close();

if (!$perfil) {
    http_response_code(404);
    exit("No se encontró el perfil.");
}

$inicial = mb_strtoupper(mb_substr($perfil["nombre"], 0, 1));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mi perfil | Donar Vida</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link href="styles.css" rel="stylesheet">

    <style>
        body {
            background: #f1ece7;
            color: #28231f;
        }

        .perfil-barra {
            background: #faf7f4;
            border-bottom: 1px solid #ded6cf;
        }

        .perfil-marca {
            color: #28231f;
            font-size: 1.5rem;
            font-weight: 800;
            text-decoration: none;
        }

        .perfil-acento,
        .perfil-enlace {
            color: #a92d48;
        }

        .perfil-tarjeta {
            background: #fffdfb;
            border: 1px solid #ded6cf;
            border-radius: 4px;
            padding: clamp(1.25rem, 4vw, 2.5rem);
        }

        .perfil-avatar {
            display: grid;
            place-items: center;
            width: 64px;
            height: 64px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #f4e5e8;
            color: #a92d48;
            font-size: 1.6rem;
            font-weight: 700;
        }

        .perfil-boton {
            --bs-btn-color: #fff;
            --bs-btn-bg: #a92d48;
            --bs-btn-border-color: #a92d48;
            --bs-btn-hover-color: #fff;
            --bs-btn-hover-bg: #892238;
            --bs-btn-hover-border-color: #892238;
            --bs-btn-disabled-color: #fff;
            --bs-btn-disabled-bg: #a92d48;
            --bs-btn-disabled-border-color: #a92d48;
        }
    </style>
</head>

<body>
    <header class="perfil-barra py-3">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">
            <a href="index.html" class="perfil-marca">
                ♥ donar<span class="perfil-acento">vida</span>
            </a>
            <a href="donante.php" class="perfil-enlace">← Volver al panel</a>
        </div>
    </header>

    <main class="container py-5">
        <h1 class="display-5 fw-bold mb-4">Mi <span class="perfil-acento">perfil</span></h1>

        <section class="perfil-tarjeta mb-4" aria-labelledby="tituloPerfil">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="perfil-avatar" id="profileAvatar" aria-hidden="true">
                    <?= e($inicial) ?>
                </div>
                <div>
                    <h2 class="h4 fw-bold mb-1" id="tituloPerfil">Información personal</h2>
                    <p class="text-muted mb-0">Datos asociados a tu cuenta de donante.</p>
                </div>
            </div>

            <form id="profileForm" action="perfil-donante.php" method="post">
                <input type="hidden" name="csrf" value="<?= e($_SESSION["csrf_perfil"]) ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="fullName" class="form-label">Nombre completo</label>
                        <input type="text" class="form-control" id="fullName" name="nombre"
                               value="<?= e($perfil["nombre"]) ?>" autocomplete="name"
                               minlength="2" maxlength="100" required readonly>
                    </div>

                    <div class="col-md-6">
                        <label for="identification" class="form-label">Identificación</label>
                        <input type="text" class="form-control" id="identification"
                               value="<?= e($perfil["identificacion"]) ?>" readonly>
                    </div>

                    <div class="col-md-6">
                        <label for="birthDate" class="form-label">Fecha de nacimiento</label>
                        <input type="date" class="form-control" id="birthDate"
                               value="<?= e($perfil["fecha_nacimiento"]) ?>" readonly>
                    </div>

                    <div class="col-md-6">
                        <label for="phone" class="form-label">Número de teléfono</label>
                        <input type="tel" class="form-control" id="phone" name="telefono"
                               value="<?= e($perfil["telefono"]) ?>" autocomplete="tel-national"
                               pattern="[0-9]{4}-?[0-9]{4}" title="Ocho dígitos, con o sin guion"
                               required readonly>
                    </div>

                    <div class="col-12">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" id="email" name="correo"
                               value="<?= e($perfil["correo"]) ?>" autocomplete="email"
                               maxlength="100" required readonly>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <button type="button" class="btn perfil-boton" id="editButton">
                        Editar información
                    </button>
                    <button type="submit" class="btn perfil-boton d-none" id="saveButton">
                        Guardar cambios
                    </button>
                    <button type="button" class="btn btn-outline-secondary d-none" id="cancelButton">
                        Cancelar
                    </button>
                </div>

                <div id="message" class="mt-3" aria-live="polite"></div>
            </form>
        </section>

        <section class="perfil-tarjeta" aria-labelledby="tituloSeguridad">
            <h2 class="h4 fw-bold" id="tituloSeguridad">Seguridad de la cuenta</h2>
            <a href="recuperar.html" class="perfil-enlace">Recuperar contraseña →</a>
        </section>
    </main>

    <script>
        const form = document.getElementById("profileForm");
        const editButton = document.getElementById("editButton");
        const saveButton = document.getElementById("saveButton");
        const cancelButton = document.getElementById("cancelButton");
        const avatar = document.getElementById("profileAvatar");
        const message = document.getElementById("message");
        const editableFields = [
            document.getElementById("fullName"),
            document.getElementById("phone"),
            document.getElementById("email")
        ];

        let originalValues = [];
        let editing = false;

        function setEditMode(enabled) {
            editing = enabled;

            editableFields.forEach(field => {
                field.readOnly = !enabled;
            });

            editButton.classList.toggle("d-none", enabled);
            saveButton.classList.toggle("d-none", !enabled);
            cancelButton.classList.toggle("d-none", !enabled);
        }

        function showMessage(text, type) {
            message.textContent = text;
            message.className = type ? "mt-3 alert alert-" + type : "mt-3";
        }

        editButton.addEventListener("click", function () {
            originalValues = editableFields.map(field => field.value);
            setEditMode(true);
            showMessage("");
            editableFields[0].focus();
        });

        cancelButton.addEventListener("click", function () {
            editableFields.forEach((field, index) => {
                field.value = originalValues[index];
            });

            setEditMode(false);
            showMessage("No se guardaron cambios.", "secondary");
            editButton.focus();
        });

        form.addEventListener("submit", async function (event) {
            event.preventDefault();

            if (!editing || saveButton.disabled || !form.reportValidity()) {
                return;
            }

            const datos = new FormData(form);
            saveButton.disabled = true;
            cancelButton.disabled = true;
            editableFields.forEach(field => { field.readOnly = true; });
            showMessage("");

            try {
                const respuesta = await fetch(form.action, {
                    method: "POST",
                    headers: { "Accept": "application/json" },
                    body: datos
                });

                const resultado = await respuesta.json().catch(function () {
                    throw new Error("El servidor no pudo guardar los cambios.");
                });

                if (!respuesta.ok || !resultado.ok) {
                    throw new Error(resultado.mensaje || "No se pudo guardar el perfil.");
                }

                editableFields.forEach(field => {
                    field.value = resultado.perfil[field.name];
                });

                avatar.textContent = resultado.inicial;
                setEditMode(false);
                showMessage(resultado.mensaje, "success");
                editButton.focus();
            } catch (error) {
                setEditMode(true);
                showMessage(error.message, "danger");
            } finally {
                saveButton.disabled = false;
                cancelButton.disabled = false;
            }
        });
    </script>
</body>
</html>