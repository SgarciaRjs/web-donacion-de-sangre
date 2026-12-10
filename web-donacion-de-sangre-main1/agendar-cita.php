<?php
require_once "backend/proteger.php";
protegerPagina("donante");

$campanas = $conexion->query(
    "SELECT id_campana, nombre, lugar, fecha, hora_inicio, hora_fin
     FROM campanas
     WHERE estado = 'activa' AND fecha >= CURDATE()
     ORDER BY fecha ASC"
)->fetch_all(MYSQLI_ASSOC);

$mensajeOk = $_GET["ok"] ?? "";
$mensajeError = $_GET["error"] ?? "";
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar cita | Donar Vida</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">

    <style>
        body {
            background: #f4eee8;
            color: #28231f;
            font-family: 'DM Sans', sans-serif;
        }

        .topbar {
            background: #faf7f4;
            border-bottom: 1px solid #ded6cf;
            padding: 18px 0;
        }

        .brand {
            color: #29231f;
            font-size: 23px;
            font-weight: 800;
            text-decoration: none;
        }

        .brand span {
            color: #ad3048;
        }

        .page-content {
            padding: 55px 0 75px;
        }

        .eyebrow {
            color: #963044;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        h1 {
            font-size: clamp(34px, 5vw, 48px);
            font-weight: 700;
            letter-spacing: -2px;
        }

        h1 span {
            color: #ad3048;
        }

        .description {
            color: #77716b;
            line-height: 1.8;
            max-width: 650px;
        }

        .form-card {
            background: #fffdfb;
            border: 1px solid #ded6cf;
            border-radius: 4px;
            padding: 30px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .form-control,
        .form-select {
            border: 1px solid #ded6cf;
            border-radius: 3px;
            padding: 12px;
            font-size: 14px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #ad3048;
            box-shadow: 0 0 0 3px rgba(173, 48, 72, .10);
        }

        .btn-primary-custom {
            background: #ad3048;
            color: white;
            border: 1px solid #ad3048;
            padding: 13px 24px;
            font-size: 13px;
            font-weight: 700;
            width: 100%;
        }

        .btn-primary-custom:hover {
            background: #872338;
            color: white;
        }

        .btn-back {
            color: #ad3048;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .notice {
            background: #f5e7e8;
            border-left: 3px solid #ad3048;
            padding: 15px;
            font-size: 13px;
            color: #66545a;
            line-height: 1.7;
        }

        .footer {
            border-top: 1px solid #ded6cf;
            padding: 22px 0;
            color: #77716b;
            font-size: 12px;
        }
    </style>
</head>

<body>

    <header class="topbar">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="index.html" class="brand">♥ donar<span>vida</span></a>
            <a href="donante.php" class="btn-back">← Volver al panel</a>
        </div>
    </header>

    <main class="page-content">
        <div class="container">

            <div class="mb-4">
                <p class="eyebrow">ÁREA DEL DONANTE / RESERVACIONES</p>

                <h1>Agendar una <span>cita.</span></h1>

                <p class="description">
                    Selecciona un punto de donación o una campaña,
                    consulta la fecha y elige una franja horaria
                    disponible para realizar tu donación.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-lg-8">
                    <div class="form-card">

                        <h2 class="fs-4 fw-bold mb-4">Información de la cita</h2>

                        <?php if ($mensajeOk): ?>
                            <div class="alert alert-success" role="status"><?= e($mensajeOk) ?> <a href="mis-citas.html">Ver mis citas</a></div>
                        <?php elseif ($mensajeError): ?>
                            <div class="alert alert-danger" role="alert"><?= e($mensajeError) ?></div>
                        <?php endif; ?>

                        <?php if (empty($campanas)): ?>
                            <div class="notice">
                                En este momento no hay campañas activas con inscripción abierta.
                                Vuelve a revisar pronto.
                            </div>
                        <?php else: ?>
                        <form id="appointmentForm" action="backend/inscribir.php" method="POST">

                            <div class="mb-4">
                                <label for="location" class="form-label">
                                    Campaña
                                </label>

                                <select class="form-select" id="location" name="id_campana" required>
                                    <option value="">Selecciona una campaña</option>
                                    <?php foreach ($campanas as $c): ?>
                                        <option value="<?= (int) $c["id_campana"] ?>"
                                            data-inicio="<?= substr($c["hora_inicio"], 0, 5) ?>"
                                            data-fin="<?= substr($c["hora_fin"], 0, 5) ?>">
                                            <?= e($c["nombre"]) ?> · <?= e($c["lugar"]) ?> · <?= date("d/m/Y", strtotime($c["fecha"])) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="time" class="form-label">
                                    Hora de la cita
                                </label>

                                <select class="form-select" id="time" name="hora_cita" required disabled>
                                    <option value="">Primero elige una campaña</option>
                                </select>
                            </div>

                            <div class="notice my-4">
                                <strong>Importante:</strong>
                                Las horas disponibles dependen del horario de cada campaña.
                                Solo puedes tener una cita por campaña.
                            </div>

                            <button type="submit" class="btn-primary-custom">
                                Solicitar cita
                            </button>

                        </form>
                        <?php endif; ?>

                    </div>
                </div>

                <div class="col-lg-4">

                    <div class="form-card mb-3">
                        <h3 class="fs-5 fw-bold mb-3">Antes de reservar</h3>

                        <p class="description mb-2">
                            01. Verifica que el lugar trabaje con cita previa.
                        </p>

                        <p class="description mb-2">
                            02. Selecciona una fecha disponible.
                        </p>

                        <p class="description mb-2">
                            03. Escoge una franja horaria.
                        </p>

                        <p class="description mb-0">
                            04. Espera la confirmación de tu reserva.
                        </p>
                    </div>

                    <div class="form-card">
                        <h3 class="fs-5 fw-bold mb-2">¿Necesitas ayuda?</h3>

                        <p class="description mb-0">
                            Puedes regresar a tu panel para consultar
                            tus citas y la información de tu cuenta.
                        </p>

                        <a href="donante.php" class="btn-back d-inline-block mt-3">
                            Ir a mi panel →
                        </a>
                    </div>

                </div>

            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            © 2026 Donar Vida. Proyecto académico.
        </div>
    </footer>

    <script>
        const campana = document.getElementById("location");
        const hora = document.getElementById("time");

        if (campana) {
            campana.addEventListener("change", function () {
                const opcion = campana.options[campana.selectedIndex];
                hora.innerHTML = "";

                if (!campana.value) {
                    hora.add(new Option("Primero elige una campaña", ""));
                    hora.disabled = true;
                    return;
                }

                const aMinutos = (t) => Number(t.slice(0, 2)) * 60 + Number(t.slice(3, 5));
                const aTexto = (m) => String(Math.floor(m / 60)).padStart(2, "0") + ":" + String(m % 60).padStart(2, "0");

                hora.add(new Option("Selecciona una hora", ""));
                for (let m = aMinutos(opcion.dataset.inicio); m < aMinutos(opcion.dataset.fin); m += 20) {
                    hora.add(new Option(aTexto(m), aTexto(m)));
                }
                hora.disabled = false;
            });
        }
    </script>

</body>

</html>